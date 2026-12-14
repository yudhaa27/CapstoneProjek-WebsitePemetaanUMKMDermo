# DERMORA — Dermo Mapping & Business Area

Aplikasi untuk mendata UMKM, menampilkan direktori dan persebaran usaha di Kelurahan Dermo, serta menjalankan segmentasi K-Modes.

Beranda publik menampilkan statistik UMKM, karya batik, pratinjau peta, dan lima kartu kegiatan yang tertaut ke sumber resmi Kelurahan Dermo. Pencarian dan filter tersedia di katalog dan peta lengkap. Portal pengelola menggunakan halaman masuk tersendiri.

Katalog menampilkan filter aktif yang bisa dihapus satu per satu, termasuk skala usaha yang dibuka melalui URL. Pagination mempertahankan kueri hasil. Kartu menampilkan profil dan kontak WhatsApp jika tersedia, dengan tampilan inisial saat foto kosong atau gagal dimuat.

Profil usaha membedakan foto unggahan dari foto kontekstual. Tautan kembali dari katalog menyimpan pencarian, filter, dan halaman asal pada riwayat Inertia. Mini map tampil jika koordinat berada dalam rentang yang valid.

Dashboard pengelola menampilkan hitungan publikasi dan kelengkapan koordinat secara terpisah. Nilai k mengacu pada proses K-Modes terakhir yang tercatat. Navigasi admin dapat dibuka dan ditutup di layar sempit.

Gambar utama beranda menggunakan `public/images/hero-batik-dermo.webp` dengan keterangan “Ilustrasi AI”. Penggantian ini menyelesaikan isu klaim promosi pada hero. Gambar lama masih dipakai sebagai thumbnail di pratinjau peta.

## Arsitektur

- Laravel 12 mengelola route, sesi, CSRF, validasi, akses admin, dan penyimpanan PostgreSQL.
- React 19 + Inertia merender seluruh halaman publik, login, dan admin. Vite 6 membangun entry `resources/js/inertia.jsx` dan stylesheet bersama `resources/css/app.css`. Root Blade Inertia untuk publik, login, dan admin memuat HTML awal, metadata, dan aset masing-masing.
- Leaflet 1.9.4 menampilkan peta utama dan peta mini. Peta utama dan beranda menggunakan `/api/peta-data`. Form admin memakai pemilih koordinat dan resolver lokasi yang sudah ada.
- Pada `/peta`, panel **Arti penanda** menghitung lokasi yang sedang tampil setelah pencarian dan filter. Usaha tanpa hasil pengelompokan ditampilkan terpisah. Arsiran mengikuti penanda yang tampil, sementara K-Modes mengelompokkan usaha berdasarkan kemiripan karakteristiknya.
- Laravel meneruskan lima atribut kategorikal ke skrip Python melalui stdin dan membaca hasil JSON. K-Modes memakai seed 42. Riwayat dan penempatan klaster disimpan di PostgreSQL. Implementasi saat ini menjalankan `fit_predict` untuk dataset pelatihan setiap kali training dijalankan.

## Menjalankan secara lokal

1. Siapkan PHP dengan ekstensi PostgreSQL, Composer, Node.js 20.x mulai 20.19 atau versi 22.12 ke atas, PostgreSQL, dan Python. Aktifkan ekstensi PHP cURL jika perlu membuka tautan pendek Google Maps dari form koordinat.
2. Jalankan `composer install` dan `npm ci`. Untuk instalasi lokal baru, salin `.env.example` ke `.env`, isi koneksi PostgreSQL, dan jalankan `php artisan key:generate` sekali. Pertahankan kunci aplikasi pada instalasi yang sudah berjalan.
3. Untuk database lokal kosong yang sudah disiapkan, jalankan `php artisan migrate`. Portal pengelolaan memakai akun dengan `users.role = admin`. Untuk membuat akun lokal melalui `php artisan db:seed`, isi `LOCAL_SEED_ADMIN_EMAIL` dan `LOCAL_SEED_ADMIN_PASSWORD` di `.env` lokal. Seeder admin hanya berjalan di lingkungan `local` dan `testing` dengan kedua nilai tersebut. Akun yang sudah ada tetap utuh.
4. Untuk upload yang baru disiapkan, jalankan `php artisan storage:link` agar foto dari disk publik dapat diakses.
5. Pastikan `python` pada PATH proses PHP memiliki paket `kmodes==0.12.2`. Periksa dengan `python -c "from kmodes.kmodes import KModes"`.
6. Jalankan `npm run build` dan `php artisan serve`. Untuk pengembangan dengan hot reload, jalankan `npm run dev` di terminal terpisah. Buka [beranda lokal](http://127.0.0.1:8000/) atau akses langsung [login pengelola](http://127.0.0.1:8000/admin/login). `GET /login` mengarahkan bookmark lama ke URL baru. Form mengirim kredensial ke `POST /admin/login`.

### PHP dan K-Modes pada Windows

Gunakan `php --ini` untuk memeriksa berkas konfigurasi. Pada `php.ini` yang dipakai server, aktifkan `extension=curl` untuk resolver tautan pendek dan set `variables_order=EGPCS` agar PHP dapat meneruskan lingkungan ke Python. Proses PHP dan Python harus mewarisi `SystemRoot` Windows. Mulai ulang server dan verifikasi cURL dengan `php --ri curl`. Untuk PHP built-in server dengan cURL yang belum aktif di konfigurasi, gunakan `php -d extension=curl -d variables_order=EGPCS -S 127.0.0.1:8000 -t public`.

## Deploy setelah cleanup

Bangun ulang aset dan segarkan cache konfigurasi, route, serta view dengan `php artisan optimize:clear` pada lingkungan yang dituju. Entri konfigurasi lama untuk memilih renderer dapat dihapus dari konfigurasi deployment. Jika perlu memulihkan versi sebelum cleanup, rilis ulang kode dan aset dari checkpoint Git `checkpoint/pre-full-react-cleanup`.

## Pengujian dan status

Jalankan `npm run build` dan `php artisan test` dengan koneksi khusus PostgreSQL pengujian dan Python yang tersedia. Siapkan schema di database uji dengan `php artisan migrate` dan isi fixture sintetis, termasuk admin, kategori, dan minimal tiga UMKM dengan lima atribut clustering lengkap. Sebagian tes memakai SQLite in-memory, sedangkan tes integrasi K-Modes memakai database uji yang dikonfigurasi. Tes upload memakai disk palsu. Untuk smoke test browser, gunakan database dan direktori foto sementara.

CRUD kategori dan prediksi UMKM individual masih berada di backlog. Lihat [PRD](PRD.md#49-penyempurnaan-antarmuka-dermora) untuk ringkasan penyempurnaan UI, validasi beranda, dan isu rilis yang masih terbuka.

## Keamanan rilis

- Login membatasi lima kegagalan per kombinasi email dan IP dan 30 kegagalan per IP dalam 60 detik. Gunakan cache bersama yang persisten jika aplikasi berjalan di lebih dari satu proses atau server.
- Resolver admin menerima koordinat dengan format yang didukung dan tautan HTTPS dari domain Google Maps yang diizinkan. Tautan pendek memerlukan cURL, akses DNS dan IPv4 publik, serta sertifikat TLS yang valid. Resolver memeriksa tujuan ulang pada setiap redirect dan membatasi tiga request. Gunakan `php --ri curl` untuk memeriksa dukungan PHP lokal.
- Pada produksi, gunakan HTTPS, `APP_DEBUG=false`, dan `SESSION_SECURE_COOKIE=true`. Periksa akun demo yang mungkin dibuat seeder lama dan rotasi atau nonaktifkan melalui prosedur pengelolaan akun.
- Periksa lockfile dengan `npm audit` dan `composer audit --locked` sebelum rilis. Hasil Tahap 6 tercatat di [PRD](PRD.md).
