<?php

namespace App\View;

use App\Models\Umkm;

final class PublicUmkmGallery
{
    public static function slides(Umkm $umkm): array
    {
        $gallery = [];
        if ($umkm->photo_path) {
            $gallery[] = [
                'src' => asset('storage/' . $umkm->photo_path),
                'caption' => 'Foto Gerai / Dokumentasi Utama ' . $umkm->name,
                'tag' => 'FOTO UTAMA'
            ];
        }

        // Contextual secondary product & workshop gallery slides
        $catLower = strtolower($umkm->category?->name ?? '');
        $nameLower = strtolower($umkm->name);

        if (str_contains($catLower, 'batik') || str_contains($nameLower, 'batik')) {
            $gallery[] = [
                'src' => asset('images/batik-product-1.jpg'),
                'caption' => 'Koleksi Batik Tulis & Cap Motif Khas Kelurahan Dermo',
                'tag' => 'KATALOG KARYA'
            ];
            $gallery[] = [
                'src' => asset('images/village-canting.jpg'),
                'caption' => 'Presisi Kriya Canting Tulis Menggunakan Malam Tradisional',
                'tag' => 'PROSES PEMBUATAN'
            ];
            $gallery[] = [
                'src' => asset('images/village-drying.jpg'),
                'caption' => 'Pengeringan Alami Sinar Surya & Pewarnaan Alami Dedaunan',
                'tag' => 'WORKSHOP KRIYA'
            ];
        } elseif (str_contains($catLower, 'kuliner') || str_contains($nameLower, 'tahu') || str_contains($nameLower, 'pecel') || str_contains($nameLower, 'kopi') || str_contains($nameLower, 'sambal') || str_contains($nameLower, 'cenil')) {
            $gallery[] = [
                'src' => asset('images/village-tour.jpg'),
                'caption' => 'Interaksi Hangat Bersama Pembeli & Wisatawan Desa',
                'tag' => 'LAYANAN PELANGGAN'
            ];
            $gallery[] = [
                'src' => asset('images/village-elders.jpg'),
                'caption' => 'Resep Olahan Tradisional Turun-Temurun Tiga Generasi',
                'tag' => 'WARISAN RESEP'
            ];
            $gallery[] = [
                'src' => asset('images/village-culture.jpg'),
                'caption' => 'Keikutsertaan dalam Bazar & Pameran Budaya Dermo',
                'tag' => 'DOKUMENTASI USAHA'
            ];
        } else {
            $gallery[] = [
                'src' => asset('images/batik-product-2.jpg'),
                'caption' => 'Display Karya & Produk Unggulan Bernilai Estetika Tinggi',
                'tag' => 'PRODUK UNGGULAN'
            ];
            $gallery[] = [
                'src' => asset('images/village-tour.jpg'),
                'caption' => 'Aktivitas Tempat Kerja & Suasana Operasional Unit Usaha',
                'tag' => 'TEMPAT PRODUKSI'
            ];
            $gallery[] = [
                'src' => asset('images/village-elders.jpg'),
                'caption' => 'Kerukunan & Paguyuban Pelaku Usaha Kelurahan Dermo',
                'tag' => 'PAGUYUBAN DESA'
            ];
        }

        if (empty($gallery)) {
            $gallery[] = [
                'src' => asset('images/batik-product-1.jpg'),
                'caption' => 'Dokumentasi Galeri Usaha Kelurahan Dermo',
                'tag' => 'DOKUMENTASI'
            ];
        }

        return $gallery;
    }
}
