<?php

namespace App\Services;

use App\Models\ClusterAssignment;
use App\Models\ClusterRun;
use App\Models\Umkm;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

class KModesService
{
    public const PROFILE_THRESHOLD = 0.6;

    private const ATTRIBUTE_PRIORITY = [
        'market_reach',
        'business_legality',
        'service_type',
        'ownership_status',
        'product_type',
    ];

    /**
     * Bentuk label klaster yang mudah dibaca dari profil klaster hasil Python.
     */
    public function buildClusterLabel(int $index, array $profile): string
    {
        $clusterNumber = $index + 1;
        $attributes = $profile['attributes'] ?? [];

        $candidates = [];
        foreach (self::ATTRIBUTE_PRIORITY as $priority => $column) {
            if (!isset($attributes[$column]) || !is_array($attributes[$column])) {
                continue;
            }

            $share = (float) ($attributes[$column]['share'] ?? 0.0);
            $mode = (string) ($attributes[$column]['mode'] ?? '');

            if ($mode === '' || $share < self::PROFILE_THRESHOLD) {
                continue;
            }

            $candidates[] = [
                'column' => $column,
                'mode' => $mode,
                'share' => $share,
                'priority' => $priority,
            ];
        }

        if ($candidates === []) {
            return "Klaster {$clusterNumber} (tanpa ciri dominan)";
        }

        usort($candidates, static function (array $a, array $b): int {
            $shareCmp = $b['share'] <=> $a['share'];
            if ($shareCmp !== 0) {
                return $shareCmp;
            }

            return $a['priority'] <=> $b['priority'];
        });

        $topTraits = array_slice($candidates, 0, 3);
        $labels = array_map(
            fn (array $item): string => $this->formatAttributeLabel($item['column'], $item['mode']),
            $topTraits
        );

        return "Klaster {$clusterNumber} (" . implode(', ', $labels) . ')';
    }

    private function formatAttributeLabel(string $column, string $mode): string
    {
        if ($mode === 'lainnya') {
            return match ($column) {
                'product_type' => 'Produk lainnya',
                'ownership_status' => 'Kepemilikan lainnya',
                default => 'Lainnya',
            };
        }

        $map = match ($column) {
            'market_reach' => Umkm::MARKET_REACHES,
            'business_legality' => Umkm::LEGALITY_STATUSES,
            'service_type' => Umkm::SERVICE_TYPES,
            'ownership_status' => Umkm::OWNERSHIP_STATUSES,
            'product_type' => Umkm::PRODUCT_TYPES,
            default => [],
        };

        return $map[$mode] ?? ucfirst(str_replace('_', ' ', $mode));
    }

    public const INSUFFICIENT_PATTERNS = 'Jumlah pola atribut unik lebih kecil dari k.';
    public const INSUFFICIENT_RECORDS = 'Jumlah data UMKM valid lebih kecil dari k.';
    public const TRAINING_IN_PROGRESS = 'Clustering sedang berjalan. Coba kembali setelah proses selesai.';

    public function runClustering(int $k = 3, ?int $userId = null): ClusterRun
    {
        if ($k < 2 || $k > 10) {
            throw new \InvalidArgumentException('Jumlah klaster (k) harus antara 2 dan 10.');
        }

        $timeout = filter_var(config('kmodes.timeout'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => PHP_INT_MAX - 120],
        ]);
        $configuredPython = config('kmodes.python');
        $python = null;
        if (is_string($configuredPython) && trim($configuredPython) !== '' && ! str_contains($configuredPython, "\0")) {
            $python = is_file($configuredPython) && is_executable($configuredPython)
                ? realpath($configuredPython)
                : (new ExecutableFinder)->find($configuredPython);
        }
        $script = base_path('scripts/kmodes_cluster.py');

        if ($timeout === false || ! is_string($python) || ! is_file($python) || ! is_executable($python) || ! is_readable($script)) {
            throw new \RuntimeException('Konfigurasi executable atau timeout K-Modes tidak valid.');
        }

        $connection = DB::connection();
        if ($connection->getDriverName() === 'pgsql') {
            // A session lock covers both the Python process and database writes.
            $key = [174674, 1];
            $acquired = $connection->selectOne('select pg_try_advisory_lock(?, ?) as acquired', $key, false)->acquired;
            if (! $acquired) {
                throw new \RuntimeException(self::TRAINING_IN_PROGRESS);
            }

            try {
                return $this->train($k, $userId, $python, $script, $timeout);
            } finally {
                $connection->selectOne('select pg_advisory_unlock(?, ?)', $key, false);
            }
        }

        $lock = Cache::store('database')->lock('kmodes:training', $timeout + 120);
        if (! $lock->get()) {
            throw new \RuntimeException(self::TRAINING_IN_PROGRESS);
        }

        try {
            return $this->train($k, $userId, $python, $script, $timeout);
        } finally {
            $lock->release();
        }
    }

    private function train(int $k, ?int $userId, string $python, string $script, int $timeout): ClusterRun
    {
        $records = Umkm::readyForClustering()
            ->orderBy('id')
            ->get(['id', ...self::ATTRIBUTE_PRIORITY])
            ->filter(fn (Umkm $umkm) => collect(self::ATTRIBUTE_PRIORITY)->every(
                fn (string $attribute) => preg_match('/[^\s\x{001C}-\x{001F}]/u', (string) $umkm->{$attribute}) === 1
            ))
            ->map(fn (Umkm $umkm) => $umkm->only(['id', ...self::ATTRIBUTE_PRIORITY]))
            ->values()
            ->all();

        if (count($records) < $k) {
            throw new \RuntimeException(self::INSUFFICIENT_RECORDS);
        }

        $run = ClusterRun::create([
            'created_by' => $userId,
            'algorithm' => 'k-modes',
            'cluster_count' => $k,
            'data_count' => count($records),
            'status' => 'running',
            'model_version' => 'kmodes-0.12.2',
        ]);

        try {
            $env = [];
            if (PHP_OS_FAMILY === 'Windows') {
                // Symfony can omit native variables absent from the web SAPI's superglobals.
                $systemRoot = getenv('SystemRoot', local_only: true);
                if ($systemRoot !== false && $systemRoot !== '') {
                    $env['SystemRoot'] = $systemRoot;
                }
            }

            $process = new Process([$python, $script], env: $env);
            $process->setInput(json_encode(['k' => $k, 'data' => $records], JSON_THROW_ON_ERROR));
            $process->setTimeout($timeout);
            $process->mustRun();
            $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);

            if (($result['success'] ?? null) === false && ($result['error'] ?? null) === self::INSUFFICIENT_PATTERNS) {
                throw new \RuntimeException(self::INSUFFICIENT_PATTERNS);
            }

            $this->validateResult($result, $k, array_column($records, 'id'));

            $clusterLabels = [];
            foreach ($result['cluster_profiles'] as $profile) {
                $index = $profile['index'];
                $clusterLabels[$index] = $this->buildClusterLabel($index, $profile);
            }

            DB::transaction(function () use ($run, $result, $clusterLabels) {
                foreach ($result['assignments'] as $assignment) {
                    ClusterAssignment::create([
                        'cluster_run_id' => $run->id,
                        'umkm_id' => $assignment['umkm_id'],
                        'cluster_label' => $clusterLabels[$assignment['cluster_index']],
                    ]);
                }

                $run->update([
                    'status' => 'completed',
                    'cost' => $result['cost'],
                    'completed_at' => now(),
                ]);
            });
        } catch (\Throwable $error) {
            $run->update([
                'status' => 'failed',
                'error_message' => $error->getMessage() === self::INSUFFICIENT_PATTERNS
                    ? self::INSUFFICIENT_PATTERNS
                    : 'Proses K-Modes gagal.',
            ]);
            throw $error;
        }

        return $run->fresh(['assignments.umkm']);
    }

    private function validateResult(mixed $result, int $k, array $recordIds): void
    {
        $invalid = new \UnexpectedValueException('Output K-Modes tidak sesuai kontrak.');
        $cost = $result['cost'] ?? null;
        if (($result['success'] ?? null) !== true
            || ($result['algorithm'] ?? null) !== 'k-modes'
            || ($result['k'] ?? null) !== $k
            || ($result['data_count'] ?? null) !== count($recordIds)
            || ($result['skipped_count'] ?? null) !== 0
            || (! is_int($cost) && ! is_float($cost))
            || ! is_finite($cost) || $cost < 0) {
            throw $invalid;
        }

        $profiles = $result['cluster_profiles'] ?? null;
        $assignments = $result['assignments'] ?? null;
        if (! is_array($profiles) || ! array_is_list($profiles) || count($profiles) !== $k
            || ! is_array($assignments) || ! array_is_list($assignments) || count($assignments) !== count($recordIds)) {
            throw $invalid;
        }

        $remaining = array_fill_keys($recordIds, true);
        $members = array_fill(0, $k, []);
        foreach ($assignments as $assignment) {
            $id = $assignment['umkm_id'] ?? null;
            $index = $assignment['cluster_index'] ?? null;
            $features = $assignment['features'] ?? null;
            if (! is_int($id) || ! isset($remaining[$id])
                || ! is_int($index) || ! isset($members[$index])
                || ! $this->hasAttributes($features)) {
                throw $invalid;
            }

            unset($remaining[$id]);
            $members[$index][] = $features;
        }

        if (! is_array($result['centroids'] ?? null) || count($result['centroids']) !== $k
            || ! is_array($result['cluster_counts'] ?? null) || count($result['cluster_counts']) !== $k) {
            throw $invalid;
        }

        $seen = [];
        $dissimilarity = 0;
        foreach ($profiles as $profile) {
            $index = $profile['index'] ?? null;
            $attributes = $profile['attributes'] ?? null;
            if (! is_int($index) || ! isset($members[$index]) || isset($seen[$index])
                || ! $this->hasAttributes($attributes, profiles: true)) {
                throw $invalid;
            }

            $seen[$index] = true;
            $size = count($members[$index]);
            $centroid = $result['centroids'][$index] ?? null;
            if (($profile['size'] ?? null) !== $size || ($result['cluster_counts'][$index] ?? null) !== $size
                || ! $this->hasAttributes($centroid)) {
                throw $invalid;
            }

            foreach (self::ATTRIBUTE_PRIORITY as $attribute) {
                $mode = $attributes[$attribute]['mode'] ?? null;
                if (! is_string($mode) || $mode === '' || $centroid[$attribute] !== $mode) {
                    throw $invalid;
                }

                $frequencies = array_count_values(array_column($members[$index], $attribute));
                $count = $frequencies[$mode] ?? 0;
                $share = $attributes[$attribute]['share'] ?? null;
                if (($attributes[$attribute]['count'] ?? null) !== $count
                    || ($size > 0 && $count !== max($frequencies))
                    || (! is_int($share) && ! is_float($share))
                    || ! is_finite($share)
                    || abs($share - ($size > 0 ? $count / $size : 0)) > 0.000050001) {
                    throw $invalid;
                }

                $dissimilarity += $size - $count;
            }
        }

        if ((float) $cost !== (float) $dissimilarity) {
            throw $invalid;
        }
    }

    private function hasAttributes(mixed $values, bool $profiles = false): bool
    {
        return is_array($values) && count($values) === count(self::ATTRIBUTE_PRIORITY)
            && collect(self::ATTRIBUTE_PRIORITY)->every(fn (string $attribute) => isset($values[$attribute])
                && ($profiles ? is_array($values[$attribute]) : (is_string($values[$attribute]) && $values[$attribute] !== '')));
    }
}
