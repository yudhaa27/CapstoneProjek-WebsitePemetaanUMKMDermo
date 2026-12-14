<?php

namespace App\Console\Commands;

use App\Services\LegacyUmkmPhotoBackfill;
use Illuminate\Console\Command;

class AuditUmkmPhotos extends Command
{
    protected $signature = 'umkm:photos-audit';

    protected $description = 'Periksa referensi foto lama tanpa mengubah database atau file';

    public function handle(LegacyUmkmPhotoBackfill $photos): int
    {
        $this->table(['ID UMKM', 'Kondisi'], iterator_to_array($photos->audit(), false));

        return self::SUCCESS;
    }
}

