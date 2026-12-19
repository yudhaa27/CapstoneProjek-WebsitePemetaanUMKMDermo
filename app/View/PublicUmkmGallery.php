<?php

namespace App\View;

use App\Models\Umkm;
use App\Models\UmkmPhoto;

final class PublicUmkmGallery
{
    public static function slides(Umkm $umkm): array
    {
        $uploads = $umkm->photos->map(fn (UmkmPhoto $photo) => [
            'src' => UmkmPhoto::publicUrl($photo->path),
            'source' => 'upload',
            'primary' => $photo->is_primary,
            'tag' => $photo->is_primary ? 'FOTO UTAMA' : 'FOTO USAHA',
        ])->filter(fn (array $photo) => $photo['src'] !== null)->values();

        if ($uploads->isNotEmpty()) {
            return $uploads->all();
        }

        if ($url = UmkmPhoto::publicUrl($umkm->photo_path)) {
            return [['src' => $url, 'source' => 'upload', 'primary' => true, 'tag' => 'FOTO UTAMA']];
        }

        $category = strtolower($umkm->category?->name ?? '');
        $name = strtolower($umkm->name);
        if (str_contains($category, 'batik') || str_contains($name, 'batik')) {
            $images = ['batik-product-1.png', 'village-canting.jpg', 'batik-product-5.png'];
        } elseif (str_contains($category, 'kuliner') || preg_match('/tahu|pecel|kopi|sambal|cenil/', $name)) {
            $images = ['village-tour.jpg', 'village-elders.jpg', 'village-culture.jpg'];
        } else {
            $images = ['batik-product-2.png', 'village-tour.jpg', 'village-elders.jpg'];
        }

        return array_map(fn (string $image) => [
            'src' => asset('images/' . $image),
            'source' => 'context',
            'primary' => false,
            'tag' => 'FOTO KONTEKSTUAL',
        ], $images);
    }
}
