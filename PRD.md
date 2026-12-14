# Product Requirements Document (PRD)
## Sistem Informasi Pemetaan UMKM Kelurahan Dermo

| Informasi | Detail |
|---|---|
| Versi | 2.0 |
| Tanggal | 9 Desember 2026 |
| Proyek | Capstone Sistem Informasi |
| Instansi | Universitas Nusantara PGRI Kediri |
| Lokasi studi kasus | Kelurahan Dermo, Kota Kediri |
| Metode pengembangan | Iterative |
| Status | Migrasi, hardening, cleanup Blade, dan penyempurnaan UI DERMORA selesai. Klaim pada hero sudah ditangani. Kesiapan merge UI menunggu konfirmasi penanganan akun demo lama. |

> Dokumen ini mencatat implementasi yang sudah diverifikasi dan kebutuhan yang masih berada di backlog. Ekspor PostgreSQL yang tersedia merupakan snapshot acuan struktur data.

## 1. Ringkasan produk

Website menyediakan pusat informasi UMKM, katalog usaha, peta persebaran lokasi, dan dashboard pengelolaan data. Modul analisis K-Modes membantu pengelola mengenali kelompok usaha berdasarkan kemiripan karakteristik kategorikal. Website tidak menjalankan transaksi jual beli.

### 1.1 Latar belakang

Hipotesis masalah yang perlu dikonfirmasi melalui wawancara: informasi usaha belum mudah ditemukan dalam satu portal; pencarian lokasi usaha belum praktis; dan pengelola memerlukan ringkasan karakteristik UMKM untuk mendukung pendataan. Jangan menyajikan hipotesis ini sebagai temuan wawancara tanpa bukti.

### 1.2 Tujuan

- Menyediakan informasi UMKM yang terpusat, mudah diperbarui, dan mudah dicari.
- Menampilkan lokasi usaha pada peta digital interaktif.
- Memudahkan admin melakukan pendataan, validasi dan pengelolaan publikasi.
- Menghasilkan pengelompokan berdasarkan lima atribut kategorikal menggunakan K-Modes.
- Menyediakan dasar evaluasi sistem melalui pengujian fungsional dan UAT.

### 1.3 Indikator keberhasilan (target usulan)

| Indikator | Target penerimaan |
|---|---|
| Fungsi inti | Seluruh skenario kritis login, CRUD, pencarian, filter dan peta lulus |
| Konsistensi data | Tidak ada assignment tanpa UMKM/run yang valid; satu assignment per UMKM per run |
| Pemetaan | Semua UMKM publik dengan koordinat valid tampil sesuai lokasi terverifikasi |
| Clustering | Semua data eligible mendapat label pada run berhasil; data yang dikecualikan dilaporkan |
| UAT | Pengelola menyetujui tugas inti; ambang penerimaan ditetapkan sebelum pengujian |

## 2. Pengguna dan hak akses

| Aktor | Kebutuhan | Hak akses |
|---|---|---|
| Pengunjung | Menemukan usaha, produk, lokasi dan kontak publik | Baca data terpublikasi, tanpa login |
| Admin/pengelola | Mengelola data dan analisis | Login, CRUD, publikasi, kategori, dashboard, clustering dan laporan |
| Pemilik UMKM | Memberikan informasi yang akurat | Sumber data/verifikasi; akun mandiri tidak termasuk MVP |
| Kelurahan/KIM | Memanfaatkan data dan membantu verifikasi | Peran operasional perlu dikonfirmasi; tidak otomatis menjadi role aplikasi terpisah |

Admin wajib diotorisasi di server, bukan hanya melalui penyembunyian tombol. Pendaftaran admin publik tidak termasuk ruang lingkup awal.

## 3. Ruang lingkup dan prioritas

| Prioritas | Fitur |
|---|---|
| P0 — fondasi | Autentikasi admin, CRUD UMKM, kategori, status publikasi, koordinat, foto, katalog, detail, pencarian, peta |
| P1 — analisis Capstone | Dashboard statistik, pelatihan K-Modes, hasil dan riwayat, serta visualisasi cluster. Prediksi individual berada di backlog. |
| P2 — pengembangan pendukung | Impor CSV/Excel, ekspor laporan, profil kelurahan, kontak, berita/agenda bila dibutuhkan |

Di luar ruang lingkup: pembayaran, keranjang, checkout, pengiriman, marketplace transaksi, aplikasi mobile native, dan akun pemilik UMKM mandiri. Fitur berita/agenda bukan kewajiban MVP; konfirmasi sebelum menambah tabel.

## 4. Arsitektur dan teknologi

| Lapisan | Teknologi | Tanggung jawab |
|---|---|---|
| Backend | Laravel (PHP) | MVC, routing, autentikasi, validasi, database, service |
| Frontend resmi | React 19 + Inertia | Halaman publik, login, dan admin |
| Template server | Blade | Tiga root HTML Inertia untuk publik, login, dan admin |
| Styling | Tailwind CSS | Desain responsif dan konsisten |
| Aset | Vite + JavaScript | Build CSS/JS, interaksi halaman |
| Database | PostgreSQL | Sumber data dan hasil analisis |
| Peta | Leaflet | Marker, popup, filter dan legenda |
| Clustering | Python + kmodes | Training ulang dataset dan assignment melalui `fit_predict` |
| Penyimpanan hasil | PostgreSQL | Riwayat run, cost, dan assignment. Artefak model aktif berada di backlog. |
| Version control | Git | Kolaborasi dan riwayat perubahan |

Laravel merutekan seluruh halaman aplikasi ke React melalui Inertia dan mengirim props dari controller. Vite membangun aset React dan Tailwind. Laravel memanggil Python lewat Symfony Process dengan JSON melalui stdin/stdout. PostgreSQL diakses melalui Laravel. Versi dependensi ditetapkan dalam lockfile proyek.

```mermaid
flowchart LR
    A[Browser / React dan Inertia] <--> B[Laravel Controller dan Service]
    B <--> C[(PostgreSQL)]
    B <--> D[Python K-Modes]
    A --> F[Leaflet]
```

Bagian 4.1–4.7 mencatat riwayat transisi. Arsitektur aktif setelah cleanup dijelaskan pada bagian 4.8.

### 4.1 Transisi frontend Dashboard Admin

**Status per 8 Desember 2026:** Tahap 0 dan 1 selesai pada branch `feature/react-migration`. `/admin/dashboard` memakai React dan Inertia secara default. Halaman lain melanjutkan Blade.

- Dashboard dipilih sebagai halaman percontohan karena operasinya membaca data. Integrasi manual mempertahankan Vite 6.4.4 dan entry Blade. Dependensi tahap ini adalah React dan React DOM 19.3.1, `@inertiajs/react` 3.11.0, `inertiajs/inertia-laravel` 3.8.0, serta `@vitejs/plugin-react` 5.1.4.
- URL, named route `admin.dashboard`, sesi web, desain, serta alur login dan logout mengikuti baseline. Controller Dashboard memberikan props yang dipilih secara eksplisit. Tautan ke halaman Blade memakai navigasi halaman penuh. PostgreSQL, Leaflet, dan layanan Python K-Modes mengikuti arsitektur pada bagian 4.

**Penyempurnaan UI Dashboard Admin:** Ringkasan UMKM menggunakan hitungan terpisah untuk publikasi dan isian koordinat, serta menyajikan nilai k proses tercatat dengan label yang sesuai. Distribusi skala memakai total UMKM dari seluruh status publikasi. Layout admin bersama menyediakan menu lipat di bawah 1024 px dan sidebar di desktop.
- Verifikasi mencakup build Vite, tiga tes Laravel pada SQLite terisolasi, serta login, logout, dan perbandingan Blade/React di Chrome pada 375, 768, 1024, dan 1440 px. Ukuran dan posisi elemen yang diukur sama. Perbedaan piksel di layar desktop berada pada tabel dan kurang dari 0,3% tangkapan layar.
- Aktivasi migrasi untuk halaman lain menunggu persetujuan terpisah.

**Tindak lanjut terpisah**

- [x] Pemeriksaan role per rute dan pengujian akun non-admin diselesaikan pada Tahap 5. Lihat bagian 4.5.

### 4.2 Transisi frontend halaman publik

**Status per 8 Desember 2026:** Tahap 2 selesai pada branch `feature/react-migration`. Beranda (`/`), katalog (`/umkm`), dan detail UMKM (`/umkm/{slug}`) memakai React dan Inertia secara default. Ketiga rute tersebut mencakup halaman publik yang tersedia untuk tahap ini. Pada Tahap 2, peta utama dan login masih memakai Blade.

- `PublicLayout` menggunakan navbar dan footer bersama. Beranda mempertahankan semua section, Bento Grid berisi lima foto dan artikel resmi, serta peta mini yang tetap mengambil marker dari `/api/peta-data`.
- Katalog tetap memakai query dan pagination Laravel, dengan parameter `search`, `category`, `cluster`, `scale`, dan `page`. Detail mempertahankan galeri, lokasi Leaflet, WhatsApp, dan rekomendasi UMKM. Blade dan React berbagi sumber data galeri.

**Penyempurnaan UI katalog:** Filter aktif dapat dihapus satu per satu. Form mempertahankan skala valid dari URL, memulai pencarian baru di halaman pertama, dan membedakan hasil kosong, katalog kosong, serta halaman di luar rentang. Kartu memakai inisial untuk foto kosong atau gagal dan hanya menampilkan atribut yang bisa disajikan secara akurat dari props yang ada. Pembedaan nilai pasar atau layanan aktual dari nilai cadangan backend tercatat sebagai backlog kualitas data.

**Penyempurnaan UI profil usaha:** Identitas usaha tampil sebelum galeri. Foto unggahan dan foto kontekstual diberi label terpisah, galeri memiliki fallback untuk gambar gagal, dan atribut kosong diberi perlakuan netral. Profil memvalidasi koordinat sebelum menampilkan mini map serta mempertahankan URL katalog asal melalui riwayat Inertia ketika profil dibuka dari kartu katalog.
- URL, named route, title, dan meta description mengikuti baseline. Title dan meta description tersedia pada HTML awal. Konten React dirender di browser dan tahap ini memakai setup tanpa layanan SSR.
- Build Vite lulus tanpa perubahan dependensi pada Tahap 2. Enam tes regresi Dashboard dan halaman publik lulus dengan 89 asersi di SQLite terisolasi. Pengujian Chrome menggunakan PostgreSQL sementara terpisah untuk pencarian `ILIKE`, filter dan pagination, galeri, mini peta, navigasi Blade ↔ Inertia, serta aset. Enam tujuan URL resmi Bento Grid memberi respons HTTP 200.
- Perbandingan 24 tangkapan layar Blade dan React pada 375, 768, 1024, serta 1440 px menunjukkan ukuran dan posisi bagian yang diukur sama, dengan selisih piksel di bawah 0,5% per pasangan.
- Input cari dan tab pada panel mini peta beranda memang bersifat statis pada baseline Blade. Tahap 2 mempertahankan perilaku asal. Fitur pencarian dan filter katalog tetap aktif.

### 4.3 Transisi peta utama UMKM

**Status per 8 Desember 2026:** Tahap 3 selesai pada branch `feature/react-migration`. `/peta` memakai React dan Inertia secara default, dengan `PublicLayout` dan Leaflet 1.9.4. Blade peta masih tersedia untuk rollback.

- Named route `public.map`, metadata, endpoint `/api/peta-data`, format JSON, dan parameter `search`, `category`, serta `cluster` tetap sama. Marker, popup, daftar lokasi, zoom, legenda, arsiran klaster, pencarian, dan reset mengikuti baseline Blade.
- Integrasi React melepas instance Leaflet, layer, event marker, `ResizeObserver`, timer, dan request aktif saat halaman dilepas. Koordinat di luar rentang atau bukan angka diabaikan di frontend. Marker dengan ID yang sama ditampilkan sekali. Kegagalan request memakai pesan dan alur coba ulang yang sama.
- Build Vite lulus tanpa dependensi tambahan. Delapan tes regresi Tahap 1–3 lulus dengan 127 asersi pada SQLite terisolasi. Pengujian Chrome memakai PostgreSQL sementara terpisah dan mencakup pencarian nama/alamat, filter, legenda, arsiran, marker, popup, zoom, resize, data kosong, data tidak valid, kegagalan request, serta navigasi Blade ↔ Inertia.
- Perbandingan Blade dan React pada 375, 768, 1024, dan 1440 px memakai data, ukuran viewport, zoom, dan cakupan peta yang sama. Posisi serta ukuran bagian yang diukur sama, dengan selisih piksel di bawah 0,01%. Perbandingan tambahan pada 1440 px memakai kondisi popup dan arsiran aktif.

**Penyempurnaan UI peta:** Panel **Arti penanda** menampilkan kode, nama, dan jumlah lokasi yang tampil per kelompok, dengan bagian terpisah untuk usaha yang belum dikelompokkan. Pencarian dan filter memperbarui daftar, penanda, dan legenda dari hasil yang sama. Arsiran memvisualisasikan sebaran penanda yang terlihat. K-Modes tetap memakai karakteristik usaha untuk menentukan kelompok. Daftar lokasi memungkinkan pemilihan usaha yang berbagi koordinat.

### 4.4 Transisi manajemen admin dan clustering

**Status per 8 Desember 2026:** Tahap 4 selesai pada branch `feature/react-migration`. Manajemen UMKM serta halaman clustering K-Modes memakai React dan Inertia secara default. Login, kebijakan otorisasi, dan halaman publik mengikuti implementasi sebelumnya.

- **4A — Kategori.** Proyek hanya mempunyai model, seeder, dan pemilihan kategori di form serta filter UMKM. Tidak ada rute, controller, halaman, atau operasi CRUD kategori yang bisa dimigrasikan. `REACT_ADMIN_CATEGORIES=false` tercatat sebagai flag tanpa efek pada versi ini.
- **4B — UMKM.** Daftar, tambah, edit, detail, dan aksi hapus memakai `AdminLayout` bersama. Pencarian, pagination, filter, lima atribut clustering, Form Request, flash, dan konfirmasi hapus dipertahankan. Edit berkas memakai multipart POST dengan `_method=PUT`. Foto tersimpan dan pratinjau pilihan ditampilkan pada form, dan penyimpanan menghapus foto lama sesuai perilaku sebelumnya. Leaflet 1.9.4 menangani klik, drag, Sharelock, dan GPS. Instance peta, listener, serta request dilepas saat keluar dari halaman.
- **4C — Clustering.** Halaman menampilkan kesiapan dataset, pengaturan `k`, hasil lima atribut, dan riwayat run. Form mencegah submit paralel dari halaman. Implementasi backend tetap memakai pelatihan ulang melalui `fit_predict` dengan random seed 42. Proyek belum memiliki endpoint prediksi mandiri atau penyimpanan berkas model. Pesan kegagalan internal untuk React memberi ringkasan, sementara detail tersedia di log.
- **Verifikasi.** Build Vite dan seluruh suite lulus dengan 20 tes dan 287 asersi. Pengujian browser memakai PostgreSQL terpisah dan penyimpanan foto sementara. Dataset yang sama menghasilkan 13 penempatan identik pada dua klaster dengan cost 0,00 untuk training Blade, training React, dan retraining React. Dataset kosong memicu pesan kegagalan. Submit ganda dari UI menghasilkan satu request.
- **Windows.** Untuk pengujian server PHP bawaan dengan konfigurasi XAMPP `variables_order=GPCS`, jalankan server dengan `-d variables_order=EGPCS` agar proses Python mewarisi `SystemRoot`. Pengaturan pengujian ini dipakai tanpa mengubah `KModesService`, skrip Python, atau konfigurasi proyek.
- **Tampilan.** Perbandingan 40 screenshot Blade dan React untuk daftar, tambah, edit, detail, serta clustering dilakukan pada 375, 768, 1024, dan 1440 px. Geometri yang diukur sama. Selisih piksel terbesar 0,012%.

### 4.5 Transisi login, otorisasi, dan finalisasi

**Status per 9 Desember 2026:** seluruh halaman yang tersedia telah dimigrasikan pada branch `feature/react-migration`. Login, beranda, katalog, detail publik, peta, Dashboard Admin, manajemen UMKM, dan clustering memakai React + Inertia secara default. Root Blade Inertia dan renderer Blade lama dipertahankan.

- **Otorisasi.** Seluruh 11 definisi rute `/admin` menggunakan autentikasi dan pemeriksaan role `admin` dari kolom `users.role`, sebelum binding data dan controller. Pemeriksaan mencakup resolver koordinat, mutasi UMKM, dan training. Akun non-admin tetap dapat membuka halaman publik. Login pengelola hanya menerima akun admin.
- **Tampilan.** Perbandingan Blade dan React mencakup semua halaman pada 375, 768, 1024, dan 1440 px. Login identik piksel pada empat lebar. Geometri bagian yang diukur pada halaman lain tetap sama.
- **Pengujian akhir.** Build Vite lulus. Seluruh suite lulus dengan **25 tes dan 386 asersi**. Integrasi memakai PostgreSQL terisolasi, penyimpanan foto sementara, dan runner Python yang sama. Training Blade, React, dan retraining memberi 13 penempatan identik, dua klaster, dan cost 0,00 dengan seed 42. Chrome juga memverifikasi login, logout, CRUD, peta, dan navigasi berulang. Keenam instance peta yang dilepas dapat dikumpulkan kembali dan request aktif dibatalkan.
- **Windows.** Konfigurasi yang lulus menggunakan PHP server dengan `variables_order=EGPCS` dan mewarisi `SystemRoot`. Catatan konfigurasi ada di README.
- **Audit rilis.** Audit lockfile menemukan dua advisori npm dan 15 advisori Composer. Seeder yang sudah ada memiliki kredensial contoh dan tidak layak membuat akun produksi. Login belum punya limiter khusus. Resolver lokasi yang sudah ada tetap admin-only dan pembatasan tujuan eksternalnya menjadi tindak lanjut keamanan. Tinjau advisori dan pengaturan akun sebelum rilis produksi.
- **Cleanup.** `REACT_ADMIN_CATEGORIES` dihapus karena tanpa konsumen dan tanpa rute kategori. Kandidat penghapusan setelah persetujuan adalah `resources/views/welcome.blade.php`, `public/preview.html`, dan `public/images/login-batik-dermo.png`. Entry `resources/js/app.js`, dependensi yang dipakai entry Blade, `resources/css/app.css`, template lama, dan tujuh flag aktif dipertahankan.
- **Backlog.** Kelola kategori melalui CRUD admin dan tambahkan prediksi UMKM individual jika disetujui. Training yang tersedia tetap memakai `fit_predict`.

### 4.6 Security hardening dan final cleanup

**Status per 9 Desember 2026.** Audit Tahap 6 memperbarui versi minimum yang kompatibel pada 2 paket npm dan 7 paket Composer. Audit ulang lockfile melaporkan **0 advisori npm** dan **0 advisori Composer**. React, Inertia, Leaflet, Python K-Modes, skema database, dan tujuh flag rollback tetap tersedia.

| Paket dan penggunaan | Versi sebelum → sesudah | Advisori sebelum patch dan area dampak |
|---|---|---|
| `vite`, langsung, dev/build | 6.4.4 → 6.4.5 | 1 moderate, pembatasan file di server dev. |
| `follow-redirects`, transitif Axios, ada di graf runtime npm | 1.16.1 → 1.16.2 | 1 high, perlindungan header sensitif pada redirect di adapter HTTP Node. |
| `laravel/framework`, langsung, produksi | 12.69.3 → 12.74.0 | 19, terdiri dari 2 high, 15 medium, dan 2 low. Area terdampak meliputi validasi, parsing request, Blade, Eloquent, URL bertanda tangan, dan proses. |
| `symfony/http-foundation`, transitif, produksi | 7.4.20 → 7.4.24 | 5 tanpa label severity dari feed. Area terdampak meliputi proxy, pemrosesan request, dan URL. Versi 7.4.24 diperlukan oleh HttpKernel. |
| `symfony/http-kernel`, transitif, produksi | 7.4.20 → 7.4.24 | 2, terdiri dari 1 low dan 1 tanpa label. Area terdampak berkaitan dengan forwarded header pada fragmen. |
| `symfony/mailer`, transitif, produksi | 7.4.19 → 7.4.24 | 2 tanpa label, integritas negosiasi STARTTLS. |
| `symfony/mime`, transitif, produksi | 7.4.19 → 7.4.22 | 1 medium, validasi nama parameter header MIME. |
| `symfony/routing`, transitif, produksi | 7.4.20 → 7.4.24 | 3, terdiri dari 1 medium dan 2 tanpa label. Area terdampak berkaitan dengan pembentukan dan pencocokan URL. |
| `symfony/yaml`, transitif via Laravel Sail, dev | 7.4.20 → 7.4.23 | 1 tanpa label, konsumsi sumber daya saat parsing YAML. |

- Seeder admin lokal bersifat opt-in dengan kedua variabel `LOCAL_SEED_ADMIN_*`. Seeder tidak membuat akun di produksi dan mempertahankan akun yang sudah ada. Akun demo lama di instalasi produksi perlu ditangani oleh pengelola.
- Login membatasi lima kegagalan per kombinasi email dan IP, serta 30 per IP dalam 60 detik. Middleware admin, sesi, dan CSRF Laravel tetap berlaku pada kedua renderer.
- Resolver lokasi memvalidasi host dan jalur Google Maps, memakai TLS dan alamat IPv4 publik yang disematkan ke koneksi cURL, serta memeriksa ulang setiap redirect. Akses jaringan dibatasi sampai tiga request. Koordinat langsung tetap bekerja tanpa cURL.
- Popup dan feedback pada Blade memakai teks data yang aman, dan detail kegagalan internal clustering tersedia di log. Props Inertia tidak memuat kata sandi atau diagnostik internal. Validasi foto menolak konten yang bukan gambar dan memakai penyimpanan pengujian terpisah.
- Cleanup menghapus `resources/views/welcome.blade.php`, `public/preview.html`, dan `public/images/login-batik-dermo.png` setelah audit referensi. Root Blade Inertia, template Blade fallback, dan entry lama untuk fallback dipertahankan.
- Build Vite dan **33 tes dengan 508 asersi** lulus. Pengujian memakai PostgreSQL terisolasi, foto sementara, dan fixture sintetis. K-Modes tidak membuat berkas model. Training Blade, training React, dan retraining memberi 13 penempatan yang sama pada dua klaster dengan cost 0,00 dan seed 42.
- Chrome memverifikasi login, katalog, CRUD, dan lifecycle peta. Delapan screenshot login Blade dan React pada 375, 768, 1024, dan 1440 px identik dengan baseline Tahap 5. Verifikasi resolver tautan pendek memakai respons redirect simulasi.

### 4.7 Final review sebelum merge

Build Vite, seluruh suite dengan PostgreSQL terisolasi, dan tujuh mekanisme rollback lulus. Audit ulang npm dan Composer melaporkan nol advisori pada lockfile. Pemeriksaan Git menunjukkan bahwa main lokal dan main di remote menunjuk ke commit yang sama. Simulasi menghasilkan fast-forward tanpa konflik.

Pemeriksaan PostgreSQL yang dikonfigurasi aplikasi dilakukan dalam transaksi read-only. Satu akun demo lama masih memiliki role admin dan hash yang cocok dengan kata sandi bawaan historis. Nilai kredensial tidak dicatat. Penanganan akun tersebut memerlukan persetujuan terpisah sebelum merge. Seeder aktual hanya membuat akun admin jika diberi konfigurasi secara eksplisit pada lingkungan lokal atau testing.

Konfigurasi PHP Windows tercantum di [README](README.md#php-dan-k-modes-pada-windows), termasuk cURL untuk tautan pendek, `variables_order=EGPCS`, dan pewarisan `SystemRoot`. Pada saat review tersebut, fallback Blade masih tersedia.

### 4.8 Full React Cleanup

- React + Inertia menjadi frontend tunggal untuk seluruh halaman aplikasi. Controller tetap meneruskan props eksplisit. URL, named routes, metadata, otorisasi, database, dan algoritma K-Modes mengikuti implementasi sebelum cleanup.
- Cleanup menghapus 13 template dan layout Blade lama, tujuh sakelar renderer, middleware fallback, serta entry dan bootstrap JavaScript lama. Tiga root Blade Inertia dan stylesheet React tetap aktif. Aset gambar, Leaflet, pengaturan PHP Windows, dan dependensi tetap tersedia.
- Checkpoint Git lokal `checkpoint/pre-full-react-cleanup` menunjuk ke `e3ab43c`. Pemulihan versi dilakukan dengan merilis ulang kode dan aset dari commit tersebut.
- Build Vite lulus. Suite lengkap lulus dengan 33 tes dan 578 asersi dengan SQLite in-memory dan PostgreSQL 16 terisolasi. Audit npm dan Composer masing-masing melaporkan nol advisori.
- Chrome memverifikasi halaman publik dan admin, login, filter, paginasi, galeri, CRUD dengan foto sementara, serta interaksi Leaflet. Enam siklus peta melepas instance dan listener resize, dan request aktif dibatalkan saat keluar dari halaman. Screenshot login pada 375, 768, 1024, dan 1440 px identik dengan baseline. Training dan retraining pada fixture 13 UMKM memberi penempatan yang sama pada dua klaster dengan cost 0,00.

### 4.9 Penyempurnaan antarmuka DERMORA

- Beranda mempertahankan urutan section, palet biru, Playfair Display, dan Plus Jakarta Sans. Kartu batik menuju katalog. Pratinjau Leaflet menampilkan marker dan mengarahkan pencarian ke peta lengkap. Ajakan utama beranda menuju katalog atau peta. Navbar dan footer memakai label yang sama pada seluruh halaman publik.
- Empat kartu statistik menggunakan jumlah UMKM berstatus publik dan props hasil K-Modes. Cost nol ditampilkan sebagai nilai sah. Jika cost kosong, jumlah klaster dan skor ditampilkan sebagai “Belum tersedia” karena props saat ini juga bisa memuat jumlah klaster bawaan.
- Bento Grid mempertahankan lima foto dan artikel resmi dengan susunan dua kartu dan tiga kartu di layar lebar. Teks kartu terbaca utuh di layar sempit. Beranda mendukung fokus keyboard dan pengurangan gerakan. Foto katalog dan Bento dimuat secara lazy. Foto hero dimuat dengan prioritas tinggi.
- QA UI mencakup 375, 768, 1024, dan 1440 px. Build dan 33 tes dengan 578 asersi lulus pada PostgreSQL terisolasi dan SQLite in-memory. Keenam tautan situs kelurahan dan artikel Bento merespons HTTP 200.
- Hero menggunakan `hero-batik-dermo.webp`, aset pengganti tanpa klaim promosi, dengan keterangan “Ilustrasi AI”. Aset hero sebelumnya masih dipakai sebagai thumbnail di pratinjau peta. Verifikasi rotasi atau penonaktifan akun demo lama pada bagian 4.7 masih menjadi syarat rilis. Pemeriksaan UI menggunakan database fixture terisolasi.
- Backlog UI mencakup verifikasi kesesuaian foto kartu batik dengan nama karya, penyelarasan metadata judul beranda, status hasil clustering yang eksplisit pada props, serta umpan balik ketika data pratinjau peta gagal dimuat atau kosong. CRUD kategori dan prediksi klaster UMKM individual tetap berada di backlog.

## 5. Sitemap dan navigasi

```text
Website UMKM Dermo
├── Publik
│   ├── Beranda
│   ├── Daftar UMKM
│   │   └── Detail UMKM
│   ├── Peta persebaran
│   ├── Tentang / Profil kelurahan
│   └── Kontak
└── Admin
    ├── Login
    ├── Dashboard
    ├── Manajemen UMKM
    │   ├── Tambah
    │   ├── Edit
    │   └── Detail
    ├── Manajemen kategori
    ├── Analisis clustering
    │   ├── Kesiapan dataset
    │   ├── Pelatihan
    │   ├── Hasil
    │   └── Riwayat
    └── Profil / Logout
```

Halaman profil, kontak dan fitur tambahan menggunakan data yang telah disetujui. Jangan mengarang statistik, identitas pengrajin, rating atau klaim ekspor.

## 6. Kebutuhan fungsional dan acceptance criteria

| ID | Prioritas | Kebutuhan | Kriteria penerimaan |
|---|---|---|---|
| FR-01 | P0 | Login/logout admin | Kredensial valid masuk dashboard; invalid ditolak; logout mengakhiri sesi |
| FR-02 | P0 | Otorisasi | Pengunjung tidak dapat mengakses route admin maupun operasi mutasi |
| FR-03 | P0 | Kategori usaha | Admin dapat menambah, mengubah dan mencari kategori; penghapusan kategori yang dipakai harus dicegah atau dikonfirmasi secara aman |
| FR-04 | P0 | Tambah UMKM | Data valid tersimpan; input tidak valid menampilkan pesan; slug unik |
| FR-05 | P0 | Edit UMKM | Data diperbarui; perubahan fitur clustering memicu prediksi ulang jika model aktif tersedia |
| FR-06 | P0 | Hapus UMKM | Konfirmasi sebelum menghapus; konsekuensi terhadap hasil historis dijelaskan |
| FR-07 | P0 | Foto UMKM | Upload gambar valid; ukuran/tipe dibatasi; tampil fallback jika tidak tersedia |
| FR-08 | P0 | Publikasi | Hanya data berstatus publik yang dapat diakses pengunjung; kontak pribadi tidak ditampilkan tanpa izin |
| FR-09 | P0 | Beranda | Menampilkan pengantar, statistik nyata, UMKM unggulan dan tautan peta/katalog |
| FR-10 | P0 | Katalog | Daftar usaha mendukung pencarian nama/produk, filter kategori, pagination dan empty state |
| FR-11 | P0 | Detail | Profil, kategori, foto, alamat, kontak publik dan lokasi tampil sesuai data |
| FR-12 | P0 | Peta | Marker dibuat dari koordinat valid; popup, zoom dan filter bekerja; data tanpa koordinat tidak dipetakan |
| FR-13 | P1 | Dashboard | Ringkasan jumlah usaha, kategori, kelengkapan data dan hasil cluster sesuai database |
| FR-14 | P1 | Kesiapan dataset | Admin melihat jumlah data layak dan alasan pengecualian |
| FR-15 | P1 | Training K-Modes | Admin dapat menjalankan training untuk k valid; hasil dan status disimpan |
| FR-16 | P1 | Hasil cluster | Jumlah anggota, label, profil mode dan cost dapat ditinjau untuk run terkait |
| FR-17 | P1 | Model aktif | Hanya run berhasil dengan artifact tersedia dapat digunakan untuk prediksi |
| FR-18 | P1 | Prediksi otomatis | UMKM baru yang eligible mendapat label dari model aktif; kegagalan tidak menghapus data usaha |
| FR-19 | P1 | Pelatihan ulang | Versi baru disimpan; model sebelumnya tetap aktif jika proses gagal |
| FR-20 | P1 | Riwayat analisis | Admin dapat melihat waktu, parameter, hasil dan status run sebelumnya |
| FR-21 | P1 | Peta cluster | Mode tampilan cluster memakai hasil run aktif dan legenda; data belum dikelompokkan dibedakan |
| FR-22 | P2 | Impor/ekspor | Validasi file, duplikasi, dan kolom; laporan tidak memuat data privat tanpa izin |
| FR-23 | P2 | Informasi kelurahan | Konten profil/kontak benar dan terverifikasi |

## 7. Desain antarmuka

- Gunakan referensi screenshot dan design system proyek yang telah dipilih. Palet warna mengikuti referensi yang disetujui; jangan menetapkan warna baru tanpa kebutuhan.
- Gaya modern, elegan, editorial budaya lokal; foto usaha nyata, tipografi jelas, kartu konsisten, tanpa ornamen berlebihan.
- Hero dua kolom pada desktop, satu kolom pada mobile. Statistik memakai angka database, bukan dummy yang terlihat resmi.
- Katalog berbentuk kartu dengan foto, nama, kategori, lokasi dan tautan detail. Peta mengutamakan keterbacaan marker dan filter.
- Admin menggunakan sidebar, ringkasan statistik, tabel, form terstandarisasi, notifikasi dan konfirmasi tindakan destruktif.
- Setiap halaman perlu loading state bila relevan, empty state, error state, fokus keyboard dan label form yang jelas.
- Target pemeriksaan viewport: 375px, 768px, 1024px dan 1440px; tidak ada horizontal overflow yang tidak disengaja.

## 8. Data dan ERD

### 8.1 Baseline aktual berdasarkan ekspor SQL

Snapshot acuan memiliki lima tabel bisnis. Migration galeri menambahkan `umkm_photos` sebagai tabel keenam. ERD bisnis di bawah menggambarkan skema setelah migration galeri dijalankan.

| Tabel | Kolom aktual |
|---|---|
| `users` | id, name, email, email_verified_at, password, role, remember_token, created_at, updated_at |
| `business_categories` | id, name, slug, description, created_at, updated_at |
| `umkms` | id, category_id, name, slug, description, address, latitude, longitude, business_scale, sales_channel, public_phone, photo_path, status, created_at, updated_at, product_type, market_reach, service_type, business_legality, ownership_status |
| `umkm_photos` | id, umkm_id, path, is_primary, sort_order, created_at, updated_at |
| `cluster_runs` | id, created_by, algorithm, cluster_count, data_count, cost, status, model_version, error_message, completed_at, created_at, updated_at |
| `cluster_assignments` | id, cluster_run_id, umkm_id, cluster_label, created_at, updated_at |

```mermaid
erDiagram
    USERS |o--o{ CLUSTER_RUNS : menjalankan
    BUSINESS_CATEGORIES ||--o{ UMKMS : memiliki
    UMKMS ||--o{ UMKM_PHOTOS : memiliki
    UMKMS ||--o{ CLUSTER_ASSIGNMENTS : dikelompokkan
    CLUSTER_RUNS ||--o{ CLUSTER_ASSIGNMENTS : menghasilkan
```

FK `created_by` boleh NULL (ON DELETE SET NULL). FK kategori dan assignment saat ini menggunakan ON DELETE CASCADE. Perhatikan: menghapus kategori dapat menghapus UMKM terkait dan menghapus UMKM dapat menghilangkan assignment historis. Usulan: lindungi penghapusan kategori yang masih dipakai; evaluasi soft delete atau arsip untuk UMKM jika histori perlu dipertahankan. Jangan menjalankan perubahan skema tanpa persetujuan dan backup.

### 8.2 Galeri foto dan backlog skema

Relasi `umkms` ke `umkm_photos` adalah satu-ke-banyak. Galeri menyimpan maksimal lima foto. Indeks parsial membatasi satu foto utama, dan kolom `umkms.photo_path` mencerminkan foto utama untuk kompatibilitas. Migrasi ke skema ini memakai path lama tanpa memindahkan file. Pemilihan foto utama memengaruhi kartu katalog, sedangkan profil menggunakan seluruh foto unggahan dan menandai fallback kontekstual secara eksplisit. Metadata kelompok usaha tetap memakai `cluster_label`.

Usulan penguatan modul analisis: constraint unik `(cluster_run_id, umkm_id)` setelah audit duplikasi; referensi model aktif yang konsisten (misalnya `is_active` dengan constraint satu run aktif atau pointer konfigurasi); metadata fitur/parameter dan snapshot dataset untuk reproduksibilitas; tipe assignment training/prediction dan waktu prediksi bila histori diperlukan. Semua merupakan perubahan yang harus dirancang dan disetujui, bukan kolom aktual. Simpan profil mode dalam metadata privat model atau struktur database yang disetujui.

## 9. Spesifikasi K-Modes

### 9.1 Dataset dan atribut

Sumber dataset: PostgreSQL `umkms`. Laravel mengambil ID dan atribut yang diperlukan; ID hanya untuk menghubungkan hasil, tidak digunakan dalam perhitungan jarak.

| Atribut penelitian | Kolom aktual | Contoh kategori (belum final) |
|---|---|---|
| Jenis Produk | product_type | Makanan, minuman, kerajinan |
| Jangkauan Pemasaran | market_reach | Lokal, regional, nasional |
| Jenis Pelayanan | service_type | Offline, online, kombinasi |
| Legalitas Usaha | business_legality | NIB, belum ada |
| Status Kepemilikan | ownership_status | Pribadi, keluarga, kelompok |

Definisi operasional dan pilihan kategori harus divalidasi dengan data lapangan. Jangan menyamakan `service_type` dengan `sales_channel` tanpa kesepakatan. Gunakan dropdown terkontrol, normalisasi spasi/kategori, dan perlakuan nilai kosong yang konsisten. Jangan masukkan nama, ID, koordinat atau nomor telepon ke fitur clustering. Kategori usaha tidak otomatis identik dengan cluster.

### 9.2 Training yang tersedia

1. Admin memilih nilai k. Laravel memilih UMKM yang memenuhi kriteria kesiapan lima atribut.
2. Laravel membuat run berstatus berjalan dan mengirim dataset ke Python sebagai JSON.
3. Skrip menjalankan KModes.fit_predict() dengan inisialisasi Huang, n_init=5, dan random_state=42.
4. Laravel menyimpan assignment secara transaksional bersama cost dan status run. Detail kegagalan internal dicatat pada log aplikasi.

**Penyajian admin.** Dataset saat ini mencakup semua status publikasi. Statistik kelengkapan mengikuti definisi scope SQL. SQL masih menerima string berisi spasi yang kemudian ditolak Python, sehingga penyelarasan validasi tercatat sebagai backlog. Form tetap default k=3 dengan pilihan 2–5, sementara Laravel menerima 2–10.

Panel proses terbaru menampilkan status, nilai k, ukuran dataset tercatat, dan waktu dari run paling baru. Ringkasan dan tabel admin memakai run selesai terbaru yang memiliki penempatan, atau run selesai terbaru bila belum ada penempatan. Run gagal tidak mengganti sumber hasil itu. Pada peta, penempatan terakhir dipilih per UMKM sehingga hasil dapat berasal dari beberapa run.

Kelompok aktual dihitung dari label unik; persentase distribusi memakai jumlah penempatan lengkap pada run hasil sebagai penyebut. Cost nol tampil sebagai nilai sah. Atribut pada tabel mengikuti data UMKM saat ini. Penyimpanan snapshot training dan panel modus lengkap tetap opsional.

### 9.3 Retraining dan backlog prediksi individual

Training berikutnya memproses ulang dataset yang tersedia. Label cluster dapat berubah antarrun. Prediksi untuk satu UMKM, model aktif, artefak model, dan mekanisme retry masih berada di backlog.

### 9.4 Evaluasi algoritma

Bandingkan beberapa nilai k yang layak dengan cost pada dataset dan preprocessing yang sama. Cost cenderung turun ketika k bertambah, sehingga tidak cukup memilih cost terkecil. Gunakan elbow sebagai indikasi, stabilitas beberapa inisialisasi, distribusi anggota dan interpretasi mode. Bila memakai silhouette, gunakan jarak ketidakcocokan kategorikal yang sesuai dan hanya saat jumlah cluster valid. Dokumentasikan data yang dikecualikan dan alasan pemilihan k; jangan mengklaim akurasi klasifikasi tanpa ground truth yang sesuai.

### 9.5 Kontrak integrasi (usulan)

Training input: `{ "k": 3, "rows": [{"id": 1, "product_type": "Makanan", "market_reach": "Lokal", "service_type": "Offline", "business_legality": "NIB", "ownership_status": "Pribadi"}] }`.

Contoh di atas hanya menunjukkan bentuk payload satu baris; tidak cukup untuk training k=3. Output: `{ "ok": true, "cost": 12, "assignments": [{"umkm_id": 1, "cluster_label": "1"}], "centroids": [], "model_version": "run-001" }` (ilustrasi format, bukan hasil aktual; output nyata wajib lengkap). Prediksi menggunakan satu record dan versi model aktif; label output harus sesuai label training. stdout khusus JSON, log diagnostik ke stderr. Gunakan argumen proses terpisah, executable terkonfigurasi, timeout, validasi output, locking untuk mencegah training bersamaan dan penanganan race saat model aktif berubah.

## 10. Alur proses bisnis (To-Be konseptual)

```mermaid
flowchart TD
    A[Admin login] --> B[Input atau edit UMKM]
    B --> C{Data valid?}
    C -- Tidak --> B
    C -- Ya --> D[Simpan PostgreSQL]
    D --> E{Model aktif dan fitur lengkap?}
    E -- Ya --> F[Prediksi Python]
    F --> G{Berhasil?}
    G -- Ya --> H[Simpan assignment sesuai versi]
    G -- Tidak --> I[Tandai belum dikelompokkan dan catat error]
    E -- Tidak --> I
    H --> J[Tampilkan data dan status]
    I --> J
```

```mermaid
flowchart TD
    A[Pengunjung membuka katalog atau peta] --> B[Masukkan pencarian atau filter]
    B --> C[Laravel mengambil data publik]
    C --> D{Hasil tersedia?}
    D -- Ya --> E[Tampilkan kartu dan marker]
    D -- Tidak --> F[Tampilkan empty state]
    E --> G[Pilih detail usaha]
    F --> B
```

Diagram di atas adalah flowchart penjelas proses, bukan BPMN formal. BPMN As-Is harus mengikuti hasil wawancara; BPMN To-Be formal dapat dibuat dengan swimlane dan notasi BPMN sesuai kebutuhan laporan.

## 11. Struktur aplikasi target

```text
dermo-umkm/
├── app/
│   ├── Models/                     # User, BusinessCategory, Umkm, ClusterRun, ClusterAssignment
│   ├── Http/
│   │   ├── Controllers/           # publik, admin, autentikasi, peta, clustering
│   │   └── Requests/              # validasi
│   ├── Policies/                  # otorisasi
│   ├── Services/                  # ClusteringService, PythonProcessService (usulan)
│   └── Jobs/                      # training/prediksi asynchronous jika diperlukan
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/                     # layouts, components, public, admin
│   ├── css/app.css
│   └── js/app.js
├── routes/web.php
├── ml-service/                    # usulan lokasi script; sesuaikan dengan proyek
│   ├── src/preprocessing.py
│   ├── src/train_model.py
│   ├── src/predict_cluster.py
│   ├── tests/
│   └── requirements.txt
├── storage/app/                   # foto publik dan artifact privat dipisahkan
├── tests/                         # Feature dan Unit
├── docs/
├── PRD.md
├── .env.example
├── composer.json
├── package.json
└── vite.config.js
```

Struktur ini bukan inventaris file yang sudah ada. Reuse controller/model/layout yang tersedia, jangan membuat duplikat nama. Class Diagram final harus diturunkan dari source code; diagram tujuh entitas yang lama tetap dapat dipakai sebagai rancangan pengembangan jika ditandai demikian.

## 12. Rancangan route (bukan route aktual)

| Method | Path usulan | Fungsi |
|---|---|---|
| GET | / | Beranda |
| GET | /umkm | Katalog |
| GET | /umkm/{slug} | Detail publik |
| GET | /peta | Peta |
| GET | /admin/login | Form login pengelola, named route `login`, metadata `noindex` |
| POST | /admin/login | Autentikasi, named route `login.post` |
| GET | /login | Redirect sementara ke form login pengelola untuk bookmark lama |
| POST | /logout | Logout |
| GET | /admin/dashboard | Ringkasan |
| GET/POST | /admin/umkms | Daftar / tambah data |
| GET | /admin/umkms/create | Form tambah |
| GET | /admin/umkms/{id}/edit | Form edit |
| PATCH/DELETE | /admin/umkms/{id} | Ubah/hapus |
| GET/POST | /admin/categories | Daftar/tambah kategori |
| PATCH/DELETE | /admin/categories/{id} | Ubah/hapus kategori |
| GET | /admin/clustering | Kesiapan dataset |
| POST | /admin/clustering/train | Training |
| GET | /admin/clustering/history | Riwayat |
| GET | /admin/clustering/{run} | Hasil run |
| POST | /admin/clustering/{run}/activate | Aktivasi model berhasil |

Route admin dilindungi auth dan otorisasi admin. Form mutasi menggunakan CSRF; PATCH/DELETE melalui method spoofing jika menggunakan form HTML. Nama dan URL mengikuti route existing bila sudah tersedia.

## 13. Kebutuhan nonfungsional

| ID | Aspek | Ketentuan / target usulan |
|---|---|---|
| NFR-01 | Keamanan | Hash password, CSRF, validasi server, otorisasi admin, rate limit login |
| NFR-02 | Privasi | Publikasikan data usaha yang disetujui; jangan expose nomor pribadi, kredensial atau artifact model |
| NFR-03 | Performa | Target awal halaman inti <= 3 detik pada lingkungan uji yang disepakati; pagination dan query efisien |
| NFR-04 | Keandalan | Training gagal tidak menghapus model aktif; transaksi hasil dan logging kegagalan |
| NFR-05 | Responsivitas | UI dapat digunakan pada desktop, tablet dan smartphone |
| NFR-06 | Aksesibilitas | Kontras cukup, label, keyboard, alt text dan fokus terlihat; legenda tidak hanya bergantung pada warna |
| NFR-07 | Maintainability | MVC + service, komponen React reusable, konfigurasi di env/config, dependency lockfile |
| NFR-08 | Reproduksibilitas | Versi model, parameter, urutan fitur dan snapshot/hash dataset tercatat |
| NFR-09 | Operasional | Backup PostgreSQL dan artifact privat; uji pemulihan; deployment mendukung PHP dan Python |
| NFR-10 | Peta | Atribusi penyedia tile sesuai ketentuan; kegagalan tile tidak menghilangkan informasi daftar usaha |

Jangan mengklaim target performa atau aksesibilitas tercapai sebelum pengujian. Gunakan database uji terpisah; jangan menjalankan migrate:fresh pada database operasional.

## 14. Rencana pengembangan Iterative

| Iterasi | Pekerjaan | Keluaran dan checkpoint |
|---|---|---|
| 0 | Audit proyek, kebutuhan, BPMN, ERD, Class Diagram dan wireframe | Baseline yang disepakati |
| 1 | Auth, kategori, CRUD, foto, publikasi | Admin dapat mengelola data valid |
| 2 | Beranda, katalog, detail, filter dan Leaflet | Pengunjung dapat mencari usaha dan lokasi |
| 3 | Dashboard, kesiapan dataset, eksperimen Python dan integrasi training | Hasil training dapat disimpan dan ditampilkan |
| 4 | Prediksi otomatis, aktivasi model, retraining, peta cluster | Versi model konsisten; error tertangani |
| 5 | Black-box, UAT, evaluasi clustering, perbaikan dan deployment | Hasil uji serta dokumentasi final |

Setiap iterasi: analisis kebutuhan kecil → desain → implementasi → pengujian → evaluasi pengguna → revisi backlog. Karena proyek sudah berjalan, audit dulu dan lewati pekerjaan yang benar-benar telah selesai. Jadwal dan pembagian anggota tim perlu disesuaikan dengan kondisi terbaru.

## 15. Rencana pengujian

| ID | Skenario | Hasil yang diharapkan |
|---|---|---|
| TC-01 | Login valid/invalid | Akses diberikan/ditolak dengan benar |
| TC-02 | Pengunjung membuka route admin | Ditolak atau dialihkan ke login |
| TC-03 | Tambah/edit UMKM valid dan invalid | Data valid tersimpan; invalid ditolak |
| TC-04 | Hapus kategori yang digunakan | Operasi dilindungi sesuai kebijakan yang disepakati |
| TC-05 | UMKM draft diakses langsung | Tidak tersedia untuk publik |
| TC-06 | Cari nama dan filter kategori | Hasil konsisten, empty state benar |
| TC-07 | Koordinat valid/invalid/null | Marker tepat; invalid ditolak atau tidak dipetakan |
| TC-08 | Upload file bukan gambar | Ditolak |
| TC-09 | Training dengan data lengkap | Run, artifact dan assignment konsisten |
| TC-10 | Training dengan k invalid atau data kosong | Ditolak tanpa mengganti model aktif |
| TC-11 | Tambah UMKM dengan model aktif | Assignment terkait run aktif |
| TC-12 | Tambah UMKM tanpa model / Python gagal | Data tetap tersimpan; status belum dikelompokkan |
| TC-13 | Retraining berhasil/gagal | Versi baru konsisten atau model lama tetap aktif |
| TC-14 | Perubahan fitur UMKM | Prediksi diperbarui atau ditandai pending |
| TC-15 | Tampilan berbagai viewport | Navigasi, form dan peta dapat digunakan |
| TC-16 | UAT pengelola dan pengunjung | Tugas nyata dapat diselesaikan; feedback dicatat |

Gunakan Laravel Feature/Unit Test dan pengujian Python untuk bagian kritis, black-box testing untuk perilaku pengguna, UAT untuk penerimaan, dan evaluasi algoritma terpisah. Simpan hasil aktual, status lulus/gagal, bukti dan tindak lanjut; tabel ini belum merupakan hasil pengujian.

## 16. Risiko dan mitigasi

| Risiko | Mitigasi |
|---|---|
| Data kategorikal tidak konsisten | Dropdown terstandarisasi, validasi dan preprocessing |
| Dataset terlalu kecil/homogen | Evaluasi kelayakan k, jangan memaksakan hasil |
| Model drift | Tinjau distribusi dan lakukan retraining terkendali |
| Python tidak tersedia di hosting | Verifikasi runtime, executable dan permission sebelum deploy |
| Proses training timeout | Job queue bila diperlukan, logging, retry terbatas |
| Perbedaan diagram dan implementasi | Audit migration/model/controller; tandai diagram rancangan |
| Kehilangan histori melalui cascade delete | Kebijakan arsip/soft delete atau snapshot, setelah disetujui |
| AI mengubah fitur yang sudah berjalan | Instruksi scope sempit, diff review dan pengujian regresi |
| Informasi UMKM tidak sah dipublikasikan | Verifikasi data dan persetujuan publikasi |

## 17. Definition of Done

- [ ] Kebutuhan dan ruang lingkup disetujui tim/pengelola.
- [ ] Fitur inti berfungsi dan skenario kritis lulus.
- [ ] Peta dan data publik sesuai data terverifikasi.
- [ ] Modul K-Modes dapat dilatih, diprediksi, dievaluasi dan menangani kegagalan.
- [ ] UI responsif dan tidak menampilkan data dummy sebagai fakta.
- [ ] Keamanan akses admin dan privasi data diuji.
- [ ] ERD dan Class Diagram final sesuai implementasi atau diberi label rancangan.
- [ ] README instalasi, konfigurasi PHP/PostgreSQL/Python, build dan backup tersedia.
- [ ] UAT, hasil pengujian dan dokumentasi Capstone selesai.

## 18. Instruksi kerja untuk Antigravity IDE

Gunakan PRD ini sebagai konteks produk, bukan perintah membangun ulang proyek. Untuk setiap tugas:

1. Baca hanya file relevan, periksa struktur existing dan versi dependensi.
2. Pertahankan Laravel, React + Inertia, Vite, Tailwind, dan PostgreSQL.
3. Pertahankan root Blade Inertia yang dipakai aplikasi. Perubahan database atau desain global memerlukan persetujuan.
4. Gunakan nama kolom aktual. Jika perlu migration baru, jelaskan alasan, dampak dan rencana rollback; jangan mengubah database operasional secara destruktif.
5. Jangan mengakses atau mencetak kredensial `.env`; jangan memasukkan data sensitif ke repo.
6. Pertahankan fitur yang sudah berfungsi. Gunakan komponen existing dan hindari kode duplikat.
7. Untuk UI, ikuti screenshot/DESIGN.md jika tersedia; jangan ubah backend untuk tugas tampilan saja.
8. Jalankan pengujian yang relevan dan laporkan file yang diubah, hasil uji, serta kendala secara ringkas. Jangan mengklaim pengujian yang tidak dijalankan.

## 19. Keputusan yang masih terbuka

- Daftar kategori dan pilihan resmi untuk lima atribut clustering.
- CRUD kategori di dashboard pengelola.
- Prediksi cluster untuk satu UMKM dan pengelolaan model aktif.
- Aturan publikasi, verifikasi dan hak akses pihak kelurahan/KIM.
- Jumlah k terbaik berdasarkan eksperimen dataset nyata.
- Mekanisme model aktif, penyimpanan metadata, retry dan preservasi histori.
- Berita/agenda, impor/ekspor, dan profil kelurahan.
- Lingkungan deployment serta target UAT dan performa yang disepakati.

PRD ini perlu diperbarui apabila keputusan atau kebutuhan berubah. Gunakan ERD lima tabel sebagai baseline snapshot, bukan mengganti database agar cocok dengan diagram rancangan lama.
