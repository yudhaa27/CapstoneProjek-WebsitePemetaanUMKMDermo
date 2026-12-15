<?php

namespace App\Support;

final class WhatsAppNumber
{
    public static function normalize(?string $phone): ?string
    {
        $number = preg_replace('/[\p{Zs}\p{Pd}\t().]+/u', '', $phone ?? '') ?? '';

        if (str_starts_with($number, '08')) {
            $number = '62'.substr($number, 1);
        } elseif (str_starts_with($number, '+')) {
            $number = substr($number, 1);
        } elseif (! str_starts_with($number, '62')) {
            return null;
        }

        $pattern = match (true) {
            str_starts_with($number, '628') => '/\A628[1-9][0-9]{7,10}\z/',
            str_starts_with($number, '62') => '/\A62[2-79][0-9]{7,12}\z/',
            default => '/\A[1-9][0-9]{6,14}\z/',
        };

        return preg_match($pattern, $number) === 1 ? $number : null;
    }
}
