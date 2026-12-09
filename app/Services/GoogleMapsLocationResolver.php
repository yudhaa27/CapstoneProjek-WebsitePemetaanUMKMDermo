<?php

namespace App\Services;

use GuzzleHttp\Handler\CurlHandler;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use Psr\Http\Message\UriInterface;

class GoogleMapsLocationResolver
{
    private const MAX_HOPS = 3;

    public function resolve(string $input): ?array
    {
        if (! preg_match('~^(?:[a-z][a-z0-9+.-]*:|//)~i', $input)) {
            return $this->coordinates($input, 'direct');
        }

        $uri = $this->allowedUri($input);
        if ($uri === null) {
            return null;
        }

        $coordinates = $this->coordinates(rawurldecode((string) $uri), 'direct');
        if ($coordinates !== null) {
            return $coordinates;
        }

        $visited = [];
        for ($hop = 0; $hop < self::MAX_HOPS; $hop++) {
            $url = (string) $uri;
            if (isset($visited[$url])) {
                return null;
            }
            $visited[$url] = true;

            $host = $uri->getHost();
            $address = $this->resolveIpv4($host);
            if (! filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_GLOBAL_RANGE)) {
                return null;
            }

            $response = $this->head($url, $host, $address);
            if ($response === null) {
                return null;
            }

            $location = $response->header('Location');
            if (! in_array($response->status(), [301, 302, 303, 307, 308], true) || ! $location) {
                return null;
            }

            try {
                $next = UriResolver::resolve($uri, new Uri($location));
            } catch (InvalidArgumentException) {
                return null;
            }
            $uri = $this->allowedUri((string) $next);
            if ($uri === null) {
                return null;
            }

            $coordinates = $this->coordinates(rawurldecode((string) $uri), 'url_resolved');
            if ($coordinates !== null) {
                return $coordinates;
            }
        }

        return null;
    }

    protected function resolveIpv4(string $host): ?string
    {
        $records = @dns_get_record($host, DNS_A);

        return $records[0]['ip'] ?? null;
    }

    protected function head(string $url, string $host, string $address): ?Response
    {
        if (! function_exists('curl_exec')) {
            return null;
        }

        try {
            // Connect to the checked IP while preserving the hostname for TLS verification.
            return Http::withoutRedirecting()->connectTimeout(2)->timeout(4)
                ->setHandler(new CurlHandler())
                ->withOptions([
                    'proxy' => '',
                    'curl' => [CURLOPT_RESOLVE => ["$host:443:$address"]],
                ])->head($url);
        } catch (ConnectionException) {
            return null;
        }
    }

    private function allowedUri(string $url): ?UriInterface
    {
        if (strlen($url) > 4096 || preg_match('~[\x00-\x20\x7f\\\\]~', $url)) {
            return null;
        }

        try {
            $uri = new Uri($url);
        } catch (InvalidArgumentException) {
            return null;
        }

        if ($uri->getScheme() !== 'https' || $uri->getUserInfo() !== '' || $uri->getPort() !== null) {
            return null;
        }

        $mapsPath = preg_match('~^/maps(?:/|$)~', $uri->getPath());
        $allowed = match ($uri->getHost()) {
            'maps.app.goo.gl' => str_starts_with($uri->getPath(), '/'),
            'maps.google.com', 'maps.google.co.id' => in_array($uri->getPath(), ['', '/'], true) || $mapsPath,
            'goo.gl', 'google.com', 'www.google.com', 'google.co.id', 'www.google.co.id' => $mapsPath,
            default => false,
        };

        return $allowed ? $uri->withFragment('') : null;
    }

    private function coordinates(string $value, string $source): ?array
    {
        if (! preg_match('~(?<![\d.-])(-?\d{1,3}\.\d{3,})[,\s]+(-?\d{1,3}\.\d{3,})(?![\d.])~', $value, $matches)) {
            return null;
        }

        $latitude = (float) $matches[1];
        $longitude = (float) $matches[2];
        if (abs($latitude) > 90 || abs($longitude) > 180) {
            return null;
        }

        return ['lat' => $latitude, 'lng' => $longitude, 'source' => $source];
    }
}
