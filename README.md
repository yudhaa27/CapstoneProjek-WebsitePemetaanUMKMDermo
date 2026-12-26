# DERMORA — Dermo Mapping & Business Area

Aplikasi untuk mendata UMKM, menampilkan direktori dan persebaran usaha di Kelurahan Dermo, serta menjalankan segmentasi K-Modes.

Beranda publik menampilkan statistik UMKM, karya batik, pratinjau peta, dan lima kartu kegiatan yang tertaut ke sumber resmi Kelurahan Dermo. Pencarian dan filter tersedia di katalog dan peta lengkap. Portal pengelola menggunakan halaman masuk tersendiri.

Katalog menampilkan filter aktif yang bisa dihapus satu per satu, termasuk skala usaha yang dibuka melalui URL. Pagination mempertahankan kueri hasil. Kartu menampilkan profil dan kontak WhatsApp jika tersedia, dengan tampilan inisial saat foto kosong atau gagal dimuat.

Profil usaha membedakan foto unggahan dari foto kontekstual. Tautan kembali dari katalog menyimpan pencarian, filter, dan halaman asal pada riwayat Inertia. Mini map tampil jika koordinat berada dalam rentang yang valid.

Pengelola dapat menyimpan sampai lima foto JPEG, PNG, atau WebP per UMKM dengan batas 2 MB untuk setiap unggahan baru. Foto utama muncul di katalog, dan galeri profil menampilkan seluruh foto unggahan. Pada form lokasi, pusat peta dapat dipindah tanpa mengisi koordinat usaha.

Dashboard pengelola menampilkan hitungan publikasi dan kelengkapan koordinat secara terpisah. Nilai k mengacu pada proses K-Modes terakhir yang tercatat. Navigasi admin dapat dibuka dan ditutup di layar sempit.

Halaman Clustering memisahkan dataset saat ini, status proses terbaru, dan hasil yang ditampilkan. Hasil admin memakai run selesai terbaru yang memiliki penempatan, dengan fallback ke run selesai terbaru jika belum ada penempatan. Setelah proses gagal, hasil sebelumnya tetap dapat dibaca. Peta memilih assignment terakhir per UMKM, sehingga penandanya dapat berasal dari beberapa run. Distribusi admin memakai jumlah penempatan pada satu run sebagai penyebut. Nilai k, ukuran dataset tercatat, jumlah penempatan, jumlah label unik, dan skor dissimilarity ditampilkan sesuai definisinya. Atribut di tabel mengikuti data UMKM saat ini.

Form Clustering memakai default k=3 dan pilihan 2–5. Server tetap menerima 2–10. Backlog analisis mencakup penyelarasan pemeriksaan spasi kosong pada SQL dan Python, serta penyimpanan modus lengkap atau snapshot atribut training jika dibutuhkan.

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
5. Pastikan `python` pada PATH proses PHP memiliki paket `kmodes==0.12.2` (lihat `scripts/requirements.txt`). Jika memakai executable Python khusus (misalnya virtualenv), atur `KMODES_PYTHON` di `.env` (default `python`) dan `KMODES_TIMEOUT` jika perlu (default `60`). Periksa dengan `python -c "from kmodes.kmodes import KModes"`.
6. Jalankan `npm run build` dan `php artisan serve`. Untuk pengembangan dengan hot reload, jalankan `npm run dev` di terminal terpisah. Buka [beranda lokal](http://127.0.0.1:8000/) atau akses langsung [login pengelola](http://127.0.0.1:8000/admin/login). `GET /login` mengarahkan bookmark lama ke URL baru. Form mengirim kredensial ke `POST /admin/login`.

### PHP dan K-Modes pada Windows

Gunakan `php --ini` untuk memeriksa berkas konfigurasi. Pada `php.ini` yang dipakai server, aktifkan `extension=curl` untuk resolver tautan pendek. Di Windows, jalankan PHP dengan `SystemRoot` tersedia pada lingkungan proses. Laravel meneruskan variabel tersebut ke Python meskipun `variables_order=GPCS`. Mulai ulang server dan verifikasi cURL dengan `php --ri curl`. Untuk PHP built-in server dengan cURL yang belum aktif di konfigurasi, gunakan `php -d extension=curl -S 127.0.0.1:8000 -t public`.

### Dependency Python untuk container Linux

Untuk development Windows, instal `scripts/requirements.txt` pada venv development. Image production memakai `scripts/requirements-linux-py311.lock` yang mengunci seluruh graph runtime untuk Linux x86_64 dan Python 3.11. Build memakai wheel saja dan menjalankan `pip check` sebelum mengeluarkan pip dari venv runtime. Setuptools juga dikeluarkan karena tidak dibutuhkan oleh runtime.

Untuk update, buat venv sementara pada Linux dengan versi Python yang sama. Instal `scripts/requirements.txt`, jalankan `pip check`, lalu tinjau versi langsung dan transitif dari `pip freeze`. Audit setiap versi melalui PyPI atau `pip-audit`, tinjau perubahan graph, dan perbarui pin di lock Linux. Jika versi langsung berubah, tinjau juga requirements Windows. Jalankan `docker build -t dermora:local-test .` dengan cache, verifikasi import dan versi dalam image, lalu jalankan ulang parity K-Modes k=3 terhadap fixture 20 UMKM di PostgreSQL testing. Lakukan update saat cost 23, partisi, dan distribusi 5/11/4 tetap sesuai referensi.

## Deploy setelah cleanup

### Smoke test dengan Docker Compose

Mulai dari image lokal `dermora:local-test`. Buat file env khusus tes di luar repositori dengan dua nilai acak. Gunakan file yang sama saat restart agar sesi dan volume PostgreSQL tetap dapat digunakan.

```powershell
$smokeEnv = Join-Path $env:USERPROFILE 'DERMORA-Smoke/compose-smoke.env'
New-Item -ItemType Directory -Path (Split-Path $smokeEnv) -Force | Out-Null
if (!(Test-Path -LiteralPath $smokeEnv)) {
    @(
        'DERMORA_SMOKE_APP_KEY=base64:' + [Convert]::ToBase64String([Security.Cryptography.RandomNumberGenerator]::GetBytes(32))
        'DERMORA_SMOKE_DB_PASSWORD=' + [Convert]::ToHexString([Security.Cryptography.RandomNumberGenerator]::GetBytes(24))
    ) | Set-Content -LiteralPath $smokeEnv
}
docker compose --env-file $smokeEnv up -d --no-build --wait
docker compose --env-file $smokeEnv exec app php artisan migrate --force
docker compose --env-file $smokeEnv exec app php artisan admin:provision
```

Buka `http://127.0.0.1:8183`. PostgreSQL 16 hanya dapat dijangkau pada jaringan Compose. Profil ini memakai HTTP loopback, disk foto lokal, dan volume bernama milik project `dermora-smoke`.

```powershell
docker compose --env-file $smokeEnv stop --timeout 35
docker compose --env-file $smokeEnv up -d --no-build --wait
docker compose --env-file $smokeEnv down
# Hapus juga database dan foto testing jika fixture sudah tidak diperlukan.
docker compose --env-file $smokeEnv down --volumes
```

### Fondasi penyimpanan foto UMKM

Periksa foto lama dengan `php artisan umkm:photos-migrate-cloudinary`. Dry-run membaca database dan memeriksa file gambar lokal. Untuk eksekusi setelah backup diverifikasi, gunakan `php artisan umkm:photos-migrate-cloudinary --execute` dengan kredensial yang dapat mengunggah dan membaca metadata aset. Gunakan satu proses, pertahankan `APP_KEY` selama retry, dan hentikan perubahan foto sampai migrasi selesai. Foto lama diproses independen. Exit code gagal berarti sebagian foto mungkin sudah berhasil dimigrasi.

Cadangkan `storage/app/private/cloudinary-photo-migration.jsonl` bersama file lokal. Jurnal mencatat niat sebelum upload dan mungkin berisi percobaan tanpa commit. Setelah timeout atau rollback transaksi, jalankan ulang command. Public ID ditentukan dari baris, path, dan hash file. Aset dengan ID yang sama hanya digunakan kembali setelah Admin API mengonfirmasi penanda kepemilikan dan URL gambar lolos verifikasi HTTPS. Jika isi file atau kunci aplikasi berubah, periksa public ID lama di jurnal. Hapus aset yatim secara terpisah hanya setelah penanda kepemilikan cocok dan database tidak lagi mereferensikannya.

Untuk rollback metadata, hentikan perubahan foto dan cocokkan setiap baris `cloudinary` dengan `photo_id`, `umkm_id`, dan `public_id` dalam jurnal. Verifikasi SHA-256 file lokal. Untuk setiap pasangan yang cocok, kunci UMKM lalu foto dalam satu transaksi. Pastikan status foto utama masih cocok atau tinjau perubahan sejak migrasi. Set `storage_provider=local`, pulihkan `path`, kosongkan `public_id` dan `secure_url`, lalu set `umkms.photo_path` ke path foto utama jika foto yang dipulihkan menjadi utama. Pertahankan `sort_order` dan foto lain. Jalankan audit dan periksa galeri sebelum memutuskan penghapusan aset cloud.

Pada Phase 2D, `UmkmPhotoManager` memakai `UMKM_PHOTO_PROVIDER` untuk unggahan baru. URL dan penghapusan memakai provider pada setiap baris. Mengganti konfigurasi ke lokal tetap memerlukan kredensial Cloudinary untuk menghapus foto cloud lama. Jika foto utama berada di Cloudinary, `umkms.photo_path` bernilai null dan URL foto utama berasal dari relasi `umkm_photos`.

- Development menggunakan `UMKM_PHOTO_PROVIDER=local`. Untuk production, tetapkan `UMKM_PHOTO_PROVIDER=cloudinary`, `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_API_KEY`, `CLOUDINARY_API_SECRET`, dan `CLOUDINARY_TIMEOUT=30` (1–120 detik). Gunakan credential Media Library User dengan role folder Manager hanya pada `dermora/umkm`. Simpan kredensial di luar Git dan variabel Vite. PHP Windows perlu bundle CA tepercaya yang dapat dibaca oleh cURL dan OpenSSL. Image production Linux perlu `ca-certificates` dan verifikasi TLS aktif.
- Untuk fallback unggahan, set `UMKM_PHOTO_PROVIDER=local` pada lingkungan runtime, bangun ulang cache konfigurasi jika dipakai, lalu mulai ulang proses PHP dan worker. Pastikan disk `public` persisten dan dapat ditulis, serta `php artisan storage:link` sudah tersedia. Foto yang tersimpan di Cloudinary tetap memakai URL Cloudinary dan kredensial folder yang sama untuk penghapusan. Peralihan ini tidak memindahkan foto atau mengubah metadata existing.
- Validasi Laravel membatasi lima foto per UMKM dan 2 MB per JPG/JPEG, PNG atau WebP. Kegagalan transaksi memicu cleanup foto baru yang terkonfirmasi. Penghapusan foto lama dijalankan setelah commit dan setelah pemeriksaan referensi. Untuk timeout upload atau kegagalan cleanup, cari `public_id` atau `path` di log, periksa status aset dan referensi database, lalu hapus hanya aset yang terbukti tidak terpakai. Pesan log menyimpan identitas aset tanpa respons SDK atau kredensial.
- Sebelum migrasi, hentikan penulisan foto, cadangkan PostgreSQL dan storage, lalu uji restore. Migrasi `2026_12_20_000000_add_umkm_photo_storage.php` memberi baris lama provider lokal dan mempertahankan path, urutan, serta foto utama.
- Untuk rollback, hentikan penulisan, pastikan seluruh foto Cloudinary sudah disalin ke storage lokal dan verifikasi hash. Dalam transaksi, pulihkan path lokal dan provider, kosongkan kedua kolom Cloudinary dan sinkronkan `umkms.photo_path` ke foto utama. Simpan pemetaan ID dan URL dalam backup. Jalankan audit foto dan periksa galeri. Jika migrasi ini paling akhir, jalankan `php artisan migrate:rollback --step=1`. Rollback diblokir selama ada metadata cloud. Pertahankan backup dan aset cloud sampai pemulihan terverifikasi.

### Environment production Railway

Atur variabel pada layanan Laravel. Simpan `APP_KEY` unik dan stabil di Railway, di luar Git. Jangan gunakan awalan `VITE_` untuk secret karena nilai dengan awalan itu dapat masuk bundel frontend.

| Variabel | Nilai |
| --- | --- |
| `APP_ENV`, `APP_DEBUG` | `production`, `false` |
| `APP_KEY` | Hasil `php artisan key:generate --show` dari terminal tepercaya |
| `APP_URL` | Origin HTTPS DERMORA untuk environment tersebut. Pakai origin HTTPS terpisah untuk staging. |
| `ASSET_URL` | Kosongkan jika aset dilayani dari origin aplikasi |
| `PORT` | Gunakan nilai yang diinjeksi Railway. Jika target port ditetapkan manual, samakan nilainya dengan port Nginx. |
| `TRUSTED_PROXIES` | IP/CIDR ingress yang sudah diverifikasi. Gunakan `*` hanya jika layanan hanya dapat diakses melalui ingress tepercaya yang menimpa `X-Forwarded-Proto`. |
| `DB_CONNECTION`, `DB_URL` | `pgsql` dan referensi `${{Postgres.DATABASE_URL}}`. Sesuaikan `Postgres` dengan nama layanan database. |
| `DB_SSLMODE` | `require` |
| `DERMORA_EXPECTED_DB_HOST`, `DERMORA_EXPECTED_DB_NAME` | Host privat `*.railway.internal` dan nama database tujuan yang sudah diverifikasi. Isi secara independen dari `DB_URL`. |
| `DERMORA_MIGRATION_APPROVED_SHA` | SHA commit yang sama dengan `RAILWAY_GIT_COMMIT_SHA`, setelah backup dan restore uji untuk rilis tersebut terverifikasi. |
| `SESSION_DRIVER`, `CACHE_STORE` | `database`. Biarkan `SESSION_DOMAIN` kosong untuk cookie host-only. |
| `LOG_LEVEL` | `warning` |
| `LOG_CHANNEL` | `stderr`, sudah menjadi default image |
| `KMODES_PYTHON`, `KMODES_TIMEOUT` | `/opt/venv/bin/python` dan `60`, sudah menjadi default image |
| `UMKM_PHOTO_PROVIDER` | `cloudinary` |
| `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_API_KEY`, `CLOUDINARY_API_SECRET`, `CLOUDINARY_TIMEOUT` | Key Media Library User dengan role folder Manager hanya pada `dermora/umkm`. Timeout awal 30 detik. |

Kelompokkan variabel Railway sebagai berikut.

- **Wajib untuk deployment Git** — `APP_ENV`, `APP_DEBUG`, `APP_URL`, `APP_KEY`, `DB_CONNECTION`, `DB_URL`, `DB_SSLMODE`, `DERMORA_EXPECTED_DB_HOST`, `DERMORA_EXPECTED_DB_NAME`, dan `DERMORA_MIGRATION_APPROVED_SHA`. Isi `TRUSTED_PROXIES` hanya dengan ingress yang telah diverifikasi saat pengujian HTTPS.
- **Rahasia** — `APP_KEY`, URL database yang sudah di-resolve, dan kredensial Cloudinary. Simpan melalui Railway. Aktifkan `UMKM_PHOTO_PROVIDER=cloudinary` dan isi ketiga variabel Cloudinary saat pengujian Cloudinary berizin. Untuk smoke privat awal gunakan provider lokal dan fixture.
- **Referensi layanan dan platform** — `DB_URL` mengambil referensi database privat pada environment yang sama. `RAILWAY_GIT_COMMIT_SHA` dan `PORT` berasal dari Railway. Cocokkan SHA sebelum mengizinkan migration dan cocokkan target port dengan listener Nginx. Deployment image langsung tidak dijadikan jalur migrasi karena guard memerlukan SHA sumber Git.
- **Opsional atau memiliki default** — `ASSET_URL`, `SESSION_DOMAIN`, `SESSION_DRIVER`, `CACHE_STORE`, `LOG_CHANNEL`, `LOG_LEVEL`, `KMODES_PYTHON`, `KMODES_TIMEOUT`, dan `CLOUDINARY_TIMEOUT`. Pertahankan path interpreter yang dibangun image dan biarkan `SESSION_DOMAIN` kosong untuk cookie host-only.

Laravel membaca `DB_URL` melalui konfigurasi PostgreSQL. Gunakan referensi database privat. Cookie sesi production memakai Secure, HttpOnly, SameSite=Lax, dan payload sesi terenkripsi. Hanya header skema dari proxy tepercaya yang dipakai. Header host dan alamat klien dari proxy tidak dipercaya. Sampai IP klien diverifikasi di staging, beberapa pengunjung dapat berbagi kuota login per IP ingress.

Setelah tabel pengguna tersedia, jalankan `php artisan admin:provision` dari terminal interaktif yang terhubung ke layanan. Kata sandi diminta secara tersembunyi dan akun yang sudah ada tidak ditimpa. Jangan gunakan seeder lokal di production.

### Deployment dan pemulihan Railway

1. Buat layanan aplikasi dan PostgreSQL 16 terpisah dalam project dan environment yang sama. Pakai template PostgreSQL yang mendukung TLS, biarkan akses database tetap privat, lalu periksa bahwa `DB_URL` mengarah ke host privat. `DB_SSLMODE=require` mewajibkan enkripsi. Gunakan `verify-full` jika sertifikat server, CA, dan nama host sudah dapat diverifikasi. Aktifkan domain HTTPS hanya pada layanan aplikasi.
2. Untuk layanan legacy yang sudah memakai Config as Code, [railway.toml](railway.toml) menetapkan Dockerfile, health check `/up`, batas tunggu kesiapan startup 300 detik, dan restart On Failure maksimal tiga kali. Menurut [dokumentasi Railway](https://docs.railway.com/config-as-code), dukungan legacy berakhir 1 Januari 2027 dan layanan baru tidak dapat mengaktifkannya. Untuk layanan baru, salin pengaturan tersebut ke Dashboard, termasuk perintah dalam `preDeployCommand`. Railway dapat mendeteksi Dockerfile di root. Biarkan Start Command bawaan agar entrypoint image tetap dipakai. Validasi sumber pengaturan pada detail deployment.
3. Jeda deploy otomatis dan penulisan selama pengambilan backup jika dibutuhkan. Gunakan koneksi privat atau tunnel SSH terotorisasi, lalu buat dump PostgreSQL custom dengan `pg_dump --format=custom --file=<backup.dump>` memakai konfigurasi koneksi privat. Simpan di luar repositori bersama manifest SHA-256, file foto lokal, jurnal migrasi foto, dan daftar aset Cloudinary yang direferensikan. Verifikasi dengan `pg_restore --exit-on-error --single-transaction --dbname=<database-uji> <backup.dump>` pada database terpisah, lalu cocokkan jumlah data, referensi foto, dan hasil `php artisan migrate:status`. Uji migration di salinan tersebut. Cadangkan file lokal di luar container. Volume PostgreSQL Free bisa memakai satu-satunya slot volume, sehingga fallback unggahan lokal memerlukan storage persisten yang tersedia terlebih dahulu.
4. Verifikasi host dan nama database target, kemudian set SHA persetujuan untuk rilis yang ditinjau. Pre-deploy memeriksa SHA, koneksi PostgreSQL privat, nama database, dan mode SSL sebelum menjalankan `php artisan migrate --force`. Tahap ini berjalan dalam jaringan privat dan gagal tertutup jika pemeriksaan gagal. Jalankan deploy dari sumber Git yang menyediakan `RAILWAY_GIT_COMMIT_SHA`. Ulangi verifikasi backup sebelum redeploy, termasuk untuk SHA yang sama. Entrypoint Docker dan Compose lokal tidak menjalankan migration otomatis.
5. Setelah `/up` lulus, periksa aplikasi di domain HTTPS, cookie sesi, pengalihan URL, akses PostgreSQL, dan foto existing. `/up` mengukur kesiapan boot aplikasi. Lakukan pemeriksaan database dan Cloudinary secara terpisah. Gunakan terminal interaktif layanan untuk provisioning yang dijelaskan di atas.
6. Untuk rollback aplikasi, pilih deployment sehat sebelumnya melalui Railway setelah memastikan image lama kompatibel dengan schema dan metadata foto saat ini. Pertahankan `APP_KEY` dan kredensial storage. Jika schema tidak kompatibel, hentikan penulisan dan uji pemulihan backup pada database terpisah sebelum memindahkan koneksi. Rollback aplikasi tidak memulihkan PostgreSQL atau aset Cloudinary secara otomatis. Jangan jalankan rollback schema foto dengan metadata Cloudinary yang masih aktif.
7. Pantau RAM puncak, CPU, restart/OOM, status health check, log PHP/Nginx, egress, dan volume PostgreSQL. Peak lokal sekitar 153 MiB pada fixture K-Modes 20 UMKM belum mewakili beban production. Free saat ini menyediakan satu project, hingga tiga layanan dengan batas 1 vCPU dan 0,5 GB RAM per layanan, satu volume 0,5 GB, dan kredit pemakaian US$5/bulan. Layanan dapat sleep saat idle. Pantau pemakaian dan cold start di staging. [Railway Free](https://docs.railway.com/pricing/free-plan)

## Pengujian dan status

### Kandidat dan gate rilis

- Kandidat sumber Phase 5C adalah `246c0a4`. Perubahan setelah commit runtime `73938fe` hingga kandidat tersebut hanya dokumentasi. Image uji `dermora:phase4c5-candidate` memiliki digest lokal `sha256:88a5e5d11084dd836b73071846654aaa842a0e2a29c74c1e2fe57093bd94477c`. Cocokkan ulang SHA sumber dan digest hasil build Railway sebelum promosi karena tag base image dapat berubah.
- Mulai dengan environment privat baru, PostgreSQL terpisah, data sintetis, dan tanpa domain publik atau TCP proxy database. Nginx mendengarkan IPv4 pada `PORT`; pastikan jaringan privat mendukung IPv4 atau gunakan terminal layanan dan loopback untuk pemeriksaan awal. Uji `/up`, akses database, aset Vite, login, CSRF, katalog, profil, peta, dan parity. Gunakan akses HTTPS terbatas untuk memeriksa proxy dan cookie. Jalankan transfer data setelah mendapat otorisasi terpisah. [Railway private domains](https://docs.railway.com/networking/domains/working-with-domains)
- Batasi Laravel ke 512 MiB dan dua worker PHP-FPM. Pantau penggunaan aplikasi serta PostgreSQL, OOM/restart, cold start, ruang volume, egress, dan kredit. Periksa kuota aktual sebelum staging dan pertahankan opsi rollback ke deployment sehat yang kompatibel.
- Sebelum rilis publik, verifikasi jalur XML tak tepercaya pada libxml2/Expat, jalur konversi karakter glibc, serta opsi aktual SDK HTTP terkait proxy, redirect, header Host, cookie, dan reuse autentikasi. Periksa metode autentikasi PostgreSQL dan konfirmasi TLS yang dinegosiasikan melalui `pg_stat_ssl`, selain mode SSL di konfigurasi. Verifikasi Cloudinary TLS dengan kredensial staging terbatas dan cek akses foto yang akan dipublikasikan saat diizinkan. Catat keputusan pemilik untuk risiko residual, penanggung jawab, tenggat, dan pemicu peninjauan ulang.
- Backlog QA mencakup notebook referensi asli yang belum tersedia, portabilitas suite PostgreSQL karena konfigurasi dan trigger fixture khusus SQLite, serta dua ERROR Phase 4B pada skenario 100 dan 1.000 UMKM yang penyebabnya belum terverifikasi. Phase 5A lulus 81 tes dan 961 assertion memakai adaptasi fixture pada salinan sementara. Hasil paritas membandingkan partisi dengan fixture repository.

### Pemindahan data ke PostgreSQL Railway

1. Sebelum cutover, jeda penulisan UMKM, unggahan, dan clustering. Pastikan antrean sudah ditangani. Verifikasi identitas PostgreSQL lokal, lalu ambil backup format custom dengan `pg_dump --format=custom`. Salin disk `storage/app/public` pada periode yang sama. Simpan dump, salinan file, dan manifest SHA-256 di lokasi privat di luar repo. Verifikasi hash sebelum transfer dan uji `pg_restore --exit-on-error --single-transaction` pada PostgreSQL terisolasi.
2. Pertahankan backup asli sebagai titik pemulihan. Siapkan dump transfer dari salinan terverifikasi. Kecualikan isi tabel sesi, cache, dan lock cache dengan `--exclude-table-data` sambil mempertahankan skemanya. Tinjau antrean, akun demo, dan record pengujian sebelum mengecualikan atau menghapus data apa pun. Periksa relasi pengguna dengan riwayat clustering sebelum menonaktifkan akun.
3. Setelah cutover disetujui, pastikan target Railway kosong, versinya kompatibel, dan identitas databasenya benar. Pindahkan dump melalui koneksi privat atau tunnel resmi dengan TLS. Pulihkan menggunakan `pg_restore --exit-on-error --single-transaction --no-owner --no-privileges`. Periksa migration status sebelum menjalankan migration pending melalui prosedur pre-deploy. Gunakan provisioning admin interaktif untuk akun pengelola yang diperlukan dengan kredensial tersendiri.
4. Cocokkan jumlah baris domain, foreign key, nilai sequence, metadata galeri, foto utama, serta run dan assignment clustering. Pindahkan foto lokal yang masih direferensikan ke storage persisten dan verifikasi URL. Untuk foto Cloudinary, pertahankan `public_id` dan `secure_url`. Uji akses HTTPS di staging sebelum membuka layanan publik. Jalankan smoke test beranda, katalog, profil, peta, dan login admin sebelum mengaktifkan penulisan.
5. Jika validasi gagal, pertahankan jeda penulisan dan alihkan kembali ke sumber yang masih utuh. Jika target sudah menerima perubahan, ambil backup target dan rekonsiliasi transaksi baru sebelum rollback. Uji pemulihan database dan storage sebagai satu pasangan serta pertahankan aset Cloudinary.

### Risiko keamanan image Bookworm

Image runtime menghapus compiler, alat paket pengembangan, dan header kernel setelah dependensi layanan terpasang. Kompilasi ekstensi PHP tetap di build stage. Library C++ dan OpenMP dipertahankan untuk wheel Python. Pemindaian Trivy 0.77.0 memakai database 26 Desember 2026 yang sama untuk kedua image. Jumlah paket Debian turun dari 194 menjadi 141, temuan Critical per paket dari 6 menjadi 3, dan High dari 241 menjadi 108. CVE unik per tingkat turun dari 6 menjadi 3 dan dari 170 menjadi 44. Penghapusan mengecilkan filesystem runtime, sedangkan layer dasar yang diwarisi masih memuat data paket asli.

- PHP-FPM memuat libxml2, libcurl, dan SQLite. Audit source aplikasi tidak menemukan jalur yang memproses XML dari pengguna. Unggahan foto memakai validasi tipe gambar yang sudah ada. K-Modes bertukar JSON dengan PHP. PostgreSQL adalah database deployment. Temuan SQLite memerlukan jalur SQLite, dan temuan zlib CVE-2023-45853 merujuk pada MiniZip yang tidak dibangun oleh paket zlib Bookworm. [Debian libxml2](https://security-tracker.debian.org/tracker/source-package/libxml2) · [Debian SQLite](https://security-tracker.debian.org/tracker/CVE-2025-7458) · [Debian MiniZip](https://security-tracker.debian.org/tracker/CVE-2023-45853)
- Resolver Google Maps memakai allowlist HTTPS, validasi alamat IP publik, pengikatan DNS ke IP yang diperiksa, dan validasi ulang setiap redirect. Permintaan pengecekan URL foto Cloudinary menggunakan HTTPS dan mematikan redirect otomatis. Kedua jalur mempertahankan verifikasi TLS. Temuan curl/libcurl berkaitan dengan kondisi seperti SFTP/SCP, STARTTLS, Host kustom, proxy, atau penggunaan kembali koneksi. Penggunaan kembali koneksi tetap perlu ditinjau sebagai risiko library, terutama pada klien SDK. [Debian curl](https://security-tracker.debian.org/tracker/source-package/curl)
- Temuan lain mencakup Kerberos/GSSAPI, LDAP, pustaka sistem, dan Expat Python. Aplikasi tidak menjalankan KDC, kadmind, atau systemd-homed. Risiko masih bergantung pada fitur yang digunakan dan konfigurasi deployment. Scanner belum mencatat versi perbaikan Bookworm untuk Critical/High yang tersisa.

Phase 5 menunggu peninjauan dan persetujuan risiko residual. Jika diterima, catat pemilik risiko, tanggal peninjauan ulang, dan pemicu rebuild setelah Debian menyediakan patch. Trixie tetap backlog karena CVE libxml2 masih ada dan perpindahan memerlukan validasi lock Python 3.13, parity K-Modes, PostgreSQL SSL, dan Cloudinary TLS.

### Benchmark K-Modes di Docker

Phase 4B memakai image terkunci, PostgreSQL testing terpisah, 512 MiB RAM, 1 vCPU, dan dua worker PHP-FPM. Fixture sintetis deterministik memilih nilai dari lima daftar kategori aplikasi melalui hash indeks baris dan nama atribut. Setiap skenario memakai container aplikasi baru agar `memory.peak` dari cgroup tidak terbawa.

| UMKM | k | Clustering (detik) | CPU cgroup (detik) | Peak RAM (MiB) | Cost | Distribusi |
| --- | --- | --- | --- | --- | --- | --- |
| 20 | 3 | 5,29 | 6,67 | 150,9 | 41 | 11/5/4 |
| 100 | 3 | 2,92 | 3,43 | 151,3 | 236 | 55/27/18 |
| 250 | 3 | 5,83 | 6,07 | 149,9 | 582 | 126/79/45 |
| 500 | 3 | 5,27 | 5,29 | 149,8 | 1.183 | 248/147/105 |
| 1.000 | 3 | 9,40 | 9,49 | 157,2 | 2.416 | 488/300/212 |
| 1.000 | 5 + HTTP | 21,19 | 22,29 | 171,6 | 2.064 | 331/236/172/148/113 |

Semua skenario menghasilkan satu assignment per UMKM, exit 0, `/up` HTTP 200, nol OOM, dan nol restart. Pada skenario bersamaan, masing-masing 12 request katalog dan API peta berhasil. Median dan p95 nearest-rank katalog adalah 0,32 dan 1,40 detik, sedangkan API peta 1,05 dan 1,70 detik. Peak tertinggi jauh di bawah ambang 450 MiB. Peta lebih lambat daripada katalog dalam beban ini. Sampel lokal ini belum menetapkan batas kapasitas production atau penyebab perbedaan latensi.

Log awal mencatat satu entri ERROR pada masing-masing skenario 100 dan 1.000 UMKM k=3. Penyebabnya belum teridentifikasi. Pengulangan terarah pada 1.000 UMKM k=3 menghasilkan cost dan distribusi yang sama, 6,19 detik, peak 157,6 MiB, serta nol entri ERROR. Database dan container benchmark dibersihkan setelah selesai.

Jalankan `npm run build` dan `php artisan test` dengan koneksi khusus PostgreSQL pengujian dan Python yang tersedia. Siapkan schema di database uji dengan `php artisan migrate` dan isi fixture sintetis, termasuk admin, kategori, dan minimal tiga UMKM dengan lima atribut clustering lengkap. Sebagian tes memakai SQLite in-memory, sedangkan tes integrasi K-Modes memakai database uji yang dikonfigurasi. Tes upload memakai disk palsu. Untuk smoke test browser, gunakan database dan direktori foto sementara.

## Deploy galeri foto UMKM

1. Cadangkan database dan disk foto publik bersama-sama. Pastikan disk `public` memakai volume persisten pada deployment, termasuk saat rilis berganti. Jalankan `php artisan storage:link` bila tautan `public/storage` belum tersedia.
2. Jalankan `php artisan umkm:photos-audit` pada salinan sebelum rilis. Periksa path kosong, file hilang, path bersama, serta lokasi di luar `umkm-images/`. Rekonsiliasi referensi bermasalah. Perintah ini hanya membaca data dan file.
3. Setelah memeriksa koneksi target, backup, dan hasil uji pada salinan data, jeda perubahan UMKM selama migration dan pergantian versi aplikasi. Jalankan `php artisan migrate`. Migration menambah `umkm_photos` dan mengisi foto utama awal dari path lama yang valid. File lama tetap di tempatnya dan `umkms.photo_path` tetap dipakai untuk kompatibilitas. PostgreSQL dan SQLite memakai partial unique index untuk satu foto utama maksimum.
4. Verifikasi konfigurasi PHP **web** dan reverse proxy. Contoh konfigurasi awal adalah `upload_max_filesize=2M`, `post_max_size=16M`, dan `max_file_uploads >= 5`. Samakan batas ukuran request di reverse proxy dengan kebutuhan multipart dan uji permintaan terlalu besar. Validasi aplikasi tetap membatasi lima foto tersimpan dan 2 MB per file baru.

Jika deployment gagal, hentikan perubahan galeri sebelum mengganti versi aplikasi. Pertahankan tabel dan foto saat investigasi. Versi lama membaca foto utama melalui `photo_path`; menjalankan rollback migration akan membuang metadata foto pendukung. Untuk memulihkan satu titik waktu, pulihkan backup database dan foto dari pasangan yang sama.

File lama dihapus setelah commit apabila kedua tabel sudah tidak mereferensikannya. Kegagalan dicatat sebagai `Unable to remove unreferenced UMKM photo.` atau `UMKM photo cleanup deferred.` Database dan filesystem tidak berbagi transaksi. Setelah crash atau kegagalan penghapusan, rekonsiliasi file yang disebut di log dengan kedua tabel sebelum mencoba ulang penghapusan.

CRUD kategori dan prediksi UMKM individual masih berada di backlog. Lihat [PRD](PRD.md#49-penyempurnaan-antarmuka-dermora) untuk ringkasan penyempurnaan UI, validasi beranda, dan isu rilis yang masih terbuka.

## Keamanan rilis

- Login membatasi lima kegagalan per kombinasi email dan IP dan 30 kegagalan per IP dalam 60 detik. Gunakan cache bersama yang persisten jika aplikasi berjalan di lebih dari satu proses atau server.
- Resolver admin menerima koordinat dengan format yang didukung dan tautan HTTPS dari domain Google Maps yang diizinkan. Tautan pendek memerlukan cURL, akses DNS dan IPv4 publik, serta sertifikat TLS yang valid. Resolver memeriksa tujuan ulang pada setiap redirect dan membatasi tiga request. Gunakan `php --ri curl` untuk memeriksa dukungan PHP lokal.
- Pada produksi, gunakan HTTPS, `APP_DEBUG=false`, dan `SESSION_SECURE_COOKIE=true`. Periksa akun demo yang mungkin dibuat seeder lama dan rotasi atau nonaktifkan melalui prosedur pengelolaan akun.
- Periksa lockfile dengan `npm audit` dan `composer audit --locked` sebelum rilis. Hasil Tahap 6 tercatat di [PRD](PRD.md).
