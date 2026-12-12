# Moodvie

> **Sistem Rekomendasi Film Berdasarkan Suasana Hati Pengguna Berbasis Web**
> *Less Scrolling. More Watching.*

Moodvie adalah aplikasi web publik tanpa login yang membantu pengguna memilih film
berdasarkan suasana hati. Pengguna memilih satu dari enam mood, menekan
**Find My Movie**, lalu PHP memvalidasi pilihan tersebut dan menampilkan tiga
sampai enam rekomendasi film dari arsip JSON. Setiap film dilengkapi poster,
tahun, genre, durasi, sinopsis, dan alasan mengapa film itu cocok dengan mood
pengguna.

Proyek ini dibuat untuk tahap **Tugas** mata kuliah, dengan satu fitur utama yang
benar-benar berfungsi. Fitur UTS dan UAS belum diimplementasikan.

## Daftar Isi

- [Latar Belakang](#latar-belakang)
- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Struktur Folder](#struktur-folder)
- [Instalasi](#instalasi)
- [Cara Menjalankan](#cara-menjalankan)
- [Cara Menggunakan](#cara-menggunakan)
- [Algoritma Rekomendasi](#algoritma-rekomendasi)
- [Data Film](#data-film)
- [Desain](#desain)
- [Keamanan dan Validasi](#keamanan-dan-validasi)
- [Hasil Pengujian](#hasil-pengujian)
- [Sumber Informasi dan Poster](#sumber-informasi-dan-poster)
- [Rencana Pengembangan UTS dan UAS](#rencana-pengembangan-uts-dan-uas)
- [Keterangan Penggunaan LLM](#keterangan-penggunaan-llm)
- [Mengunggah ke GitHub](#mengunggah-ke-github)

## Latar Belakang

Menentukan tontonan sering memakan waktu lebih lama daripada menontonnya.
Banyaknya pilihan film membuat pengguna menggulir katalog, membaca sinopsis, lalu
berhenti tanpa memilih apa pun. Moodvie mempersempit pilihan itu menjadi satu
langkah kecil: pilih suasana hati, dapatkan beberapa film yang relevan.

**Permasalahan:** pengguna kesulitan memilih film dan kehilangan waktu untuk
mencari tontonan yang sesuai dengan suasana hatinya.

**Target pengguna:**

- Mahasiswa yang mencari tontonan singkat di sela kegiatan.
- Penikmat film yang ingin rekomendasi di luar daftar biasanya.
- Masyarakat umum yang sering ragu menentukan tontonan.

**Batasan:** Moodvie adalah aplikasi rekomendasi, **bukan platform streaming**.
Tidak ada tautan menonton, tidak ada login, dan tidak ada database.

## Fitur

Satu fitur utama untuk tahap Tugas:

1. **Mood-based movie recommendation**
   - Enam kategori mood: Happy, Sad, Relaxed, Romantic, Excited, Stressed.
   - Memilih mood dengan card radio; mood terpilih berubah menjadi biru royal
     dengan teks krem dan tanda centang.
   - Tombol **Find My Movie** mengirim pilihan ke PHP (bukan JavaScript).
   - Validasi sisi server: mood kosong, tidak dikenal, atau format tidak valid
     ditolak dengan pesan yang jelas.
   - Hasil berupa 3–6 kartu film (maksimum 6) dengan poster 2:3, judul, tahun,
     genre, durasi, sinopsis, dan alasan rekomendasi.
   - Tombol **Full details** membuka modal berisi informasi lengkap film.
   - Empty state sebelum memilih mood, empty state khusus ketika tidak ada film
     yang cocok, dan pesan kesalahan bila file JSON hilang/rusak.
2. **Antarmuka responsif** dengan tema Retro Movie Club (desktop, tablet, ponsel).
3. **Navigasi satu halaman** Home / Discover / About yang berfungsi dan
   menyorot bagian yang sedang dilihat.
4. **Poster lokal + placeholder**: poster orisinal berformat SVG, dengan fallback
   otomatis bila gambar gagal dimuat.

Tidak ada tombol untuk fitur yang belum berfungsi, tautan streaming, atau tautan
hosting/repositori fiktif.

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Bahasa utama | PHP 8 (native, tanpa framework) |
| Tampilan | HTML5, CSS3, JavaScript vanilla |
| Data film | JSON (`data/movies.json`) |
| Penyimpanan | File JSON, tanpa MySQL |
| Font | Google Fonts (Archivo Black, DM Serif Display, Karla) dengan fallback sistem |
| Server | PHP built-in server / Apache (XAMPP, Laragon, InfinityFree) |

Tidak menggunakan Laravel, database MySQL, API berbayar, autentikasi, atau machine
learning.

## Struktur Folder

```
moodvie/
├── index.php                     # Halaman utama + pemrosesan POST
├── assets/
│   ├── css/
│   │   └── style.css             # Tema Retro Movie Club
│   ├── js/
│   │   └── script.js             # Interaksi presentasi (modal, fallback, scroll)
│   └── images/
│       ├── favicon.svg
│       ├── placeholder.svg       # Fallback poster
│       └── posters/              # 36 poster SVG orisinal
├── data/
│   └── movies.json               # Dataset film (36 film)
├── includes/
│   ├── functions.php             # Validasi + mesin rekomendasi
│   ├── header.php                # <head>, navigation bar
│   └── footer.php                # Footer + pemanggilan script
├── docs/
│   ├── testing.md                # Catatan pengujian aktual
│   └── screenshots/              # Bukti tangkapan layar
├── tools/
│   └── generate_posters.php      # Utilitas opsional pembuat poster SVG
├── README.md
└── .gitignore
```

Prinsip pemisahan: **data** (`data/movies.json`), **logika** (`includes/functions.php`),
dan **tampilan** (`index.php`, `includes/header.php`, `includes/footer.php`,
`assets/`).

## Instalasi

Persyaratan: PHP 8.0 atau lebih baru (diuji pada PHP 8.3.33). Tidak perlu Composer,
Node.js, atau MySQL.

```bash
git clone <URL_REPOSITORI_ANDA>
cd moodvie
```

Bila menggunakan XAMPP/Laragon, letakkan folder `moodvie` di dalam direktori web
(`htdocs`/`www`) lalu akses lewat Apache.

## Cara Menjalankan

### PHP development server (disarankan)

```bash
cd moodvie
php -S localhost:8000
```

Buka <http://localhost:8000> di browser.

> Catatan: pada Windows, bila `localhost:8000` bentrok, gunakan
> `php -S 127.0.0.1:8000`.

### XAMPP / Laragon

1. Salin folder proyek ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan Apache.
3. Buka `http://localhost/moodvie/`.

### InfinityFree

Unggah seluruh isi folder (bukan folder induknya) ke `htdocs` melalui File Manager
atau FTP. Tidak diperlukan konfigurasi database. Pastikan ekstensi pembacaan file
dan `json_decode` aktif (default aktif pada hosting PHP standar).

## Cara Menggunakan

1. Buka halaman utama. Hero menampilkan tagline dan tombol **Find My Movie**.
2. Tekan tombol tersebut atau menu **Discover** untuk menuju bagian pemilihan mood.
3. Pilih salah satu dari enam mood; card terpilih berubah menjadi biru royal.
4. Tekan **Find My Movie**. Halaman dikirim ke PHP dan halaman hasil dimuat ulang.
5. Bagian **Your Watchlist** menampilkan hingga enam film beserta alasannya.
6. Tekan **Full details** untuk membuka modal informasi film.
7. Gunakan **Change mood** untuk kembali memilih mood lain.

## Algoritma Rekomendasi

Logika berada di `includes/functions.php` dan terpisah dari HTML:

1. **`normalize_mood(mixed $raw): string`** — hanya menerima string, memangkas
   spasi dan mengubah ke huruf kecil. Array, angka, atau nilai kosong menjadi
   string kosong.
2. **`is_valid_mood(string $mood): bool`** — whitelist berdasarkan kunci
   `mood_categories()`. Hanya enam mood yang diterima.
3. **`load_movie_data(string $path): array`** — membaca `data/movies.json`,
   memeriksa keberadaan file, hasil `json_decode`, struktur `movies`, lalu
   menyaring entri yang tidak memiliki `title`/`moods`. Melempar
   `RuntimeException` dengan pesan spesifik bila file hilang, tidak terbaca,
   rusak, atau tidak berisi film.
4. **`find_recommendations(array $movies, string $mood, int $limit = 6): array`**
   - Melempar `InvalidArgumentException` bila mood tidak valid.
   - Mengulang seluruh film dan memilih film yang daftar `moods`-nya memuat mood
     pengguna (`in_array(..., true)`).
   - Menyisipkan `match_reason` dari `reasons[mood]`; bila tidak tersedia,
     memakai alasan umum.
   - Berhenti setelah `$limit` film (default 6) sehingga hasil selalu 3–6 kartu
     bila data mencukupi.

Alur di `index.php`: baca data → bila `REQUEST_METHOD === 'POST'` normalisasi
input → validasi kosong → validasi whitelist → panggil `find_recommendations()`
→ render hasil/empty state/pesan galat. Semua keluaran dinamis dilewatkan
`esc()` (setara `htmlspecialchars`) untuk mencegah XSS.

Contoh penggunaan fungsi secara terpisah (siap diuji):

```php
require 'includes/functions.php';

$movies = load_movie_data();
$picks  = find_recommendations($movies, 'romantic'); // array maksimal 6 film
```

Struktur ini sengaja memakai percabangan yang jelas agar mudah dianalisis dengan
CFG dan kompleksitas siklomatik pada tahap UAS.

## Data Film

- **36 film nyata** di `data/movies.json`.
- Setiap film memiliki `id`, `title`, `year`, `genres`, `runtime_minutes`,
  `synopsis`, `poster`, `poster_source`, `moods`, `reasons`, dan `verified`.
- Sebuah film boleh memiliki beberapa mood; setiap mood memiliki alasan
  rekomendasi sendiri.
- Genre mencakup Comedy, Romance, Drama, Animation, Adventure, Action, Thriller,
  Fantasy, Science Fiction, Family, Musical, Mystery, Crime, dan War.

Sebaran film per mood:

| Mood | Tagline | Jumlah film bertag |
| --- | --- | --- |
| Happy | Feeling Good | 12 |
| Sad | Need a Cry | 11 |
| Relaxed | Just Chilling | 12 |
| Romantic | Hopeless Romantic | 8 |
| Excited | Need a Thrill | 9 |
| Stressed | Need a Break | 9 |

Jumlah tersebut dihitung dari dataset; setiap mood memiliki minimal 6 film sesuai
ketentuan. Halaman hasil menampilkan maksimal 6 film pertama yang cocok, sehingga
watchlist tetap ringkas.

`runtime_minutes` disimpan sebagai bilangan bulat dan seluruh film berada pada
rentang 10–180 menit, sehingga siap dipakai fitur **Movie Duration Filter** pada
UTS tanpa mengubah struktur data.

## Desain

Tema **Retro Movie Club** dengan elemen tiket bioskop, film strip, bintang retro,
dan tipografi editorial:

| Warna | Kode |
| --- | --- |
| Warm Cream | `#F5F0E6` |
| Royal Blue | `#1834A6` |
| Soft Blue | `#D7DFFF` |
| Soft Gold | `#E9CF88` |
| Dark Navy | `#0F172A` |

- Latar krem dengan blok biru royal pada hero dan soft blue pada watchlist.
- Headline besar Archivo Black, aksen serif italic DM Serif Display.
- Card bersudut kecil (4px), border tegas, hard shadow bergaya cetak.
- Hover sederhana: kartu terangkat, poster membesar sedikit, tautan bergaris emas.
- Animasi marquee dan transisi dimatikan otomatis saat pengguna memilih
  `prefers-reduced-motion`.

Tangkapan layar (bukti pengujian):

| Halaman | Desktop | Mobile |
| --- | --- | --- |
| Home + pemilihan mood | <img src="docs/screenshots/home-desktop.png" width="520" alt="Home Moodvie desktop"> | <img src="docs/screenshots/home-mobile.png" width="200" alt="Home Moodvie mobile"> |
| Hasil rekomendasi | <img src="docs/screenshots/results-desktop.png" width="520" alt="Hasil rekomendasi desktop"> | <img src="docs/screenshots/results-mobile.png" width="200" alt="Hasil rekomendasi mobile"> |

Modal detail film:

<img src="docs/screenshots/modal-desktop.png" width="640" alt="Modal detail film">

Pesan galat mood tidak valid:

<img src="docs/screenshots/error-state.png" width="640" alt="Pesan mood tidak valid">

## Keamanan dan Validasi

- Validasi mood dilakukan di server sebelum rekomendasi dibuat; input dari
  browser tidak pernah dipercaya.
- Hanya enam slug mood yang ada di `mood_categories()` yang diterima.
- Input array (`mood[]=happy`), kosong, atau tidak dikenal ditolak.
- Seluruh teks dinamis di-escape dengan `esc()` (`htmlspecialchars`, `ENT_QUOTES`).
- Kesalahan pembacaan JSON ditangani dengan pesan yang tidak membocorkan path
  internal lengkap kepada pengguna.
- Data film hanya dapat diubah lewat file JSON di server; tidak ada endpoint
  unggah, edit, atau hapus, sehingga pengguna publik tidak dapat mengubah data.
- Tidak ada kredensial, token, atau API key di repositori.

## Hasil Pengujian

Pengujian dilakukan pada 12 Desember 2026 menggunakan PHP 8.3.33 dan Chrome
headless. **38 dari 38 assertion PHP lulus**, seluruh alur HTTP utama berfungsi,
dan seluruh kondisi gagal menghasilkan pesan yang benar.

Ringkasan (detail lengkap ada di [`docs/testing.md`](docs/testing.md)):

| Pengujian | Hasil |
| --- | --- |
| Halaman utama dimuat | HTTP 200, hero, enam mood, empty state tampil |
| Enam mood (POST) | Masing-masing menampilkan 6 kartu, 0 galat |
| Kesesuaian rekomendasi | 100% film hasil cocok dengan tag mood; alasan terisi |
| Mood kosong | Pesan "Pick a mood first…" tampil |
| Mood tidak valid (`angry`) | Pesan "That is not one of our six moods…" tampil |
| Input array (`mood[]=happy`) | Ditolak dengan pesan yang sama seperti input kosong |
| Tidak ada hasil | Empty state khusus tampil (disimulasikan dengan data tanpa tag `excited`) |
| JSON hilang | Pesan "Movie data file is missing or unreadable." tampil |
| JSON rusak | Pesan "…corrupted (invalid JSON structure)." tampil |
| Payload XSS pada mood | Tidak direfleksikan ke HTML |
| Aset CSS/JS/poster/placeholder | Seluruhnya HTTP 200 |
| Tampilan desktop 1440px | Sesuai tema, tanpa error |
| Tampilan ponsel 390px | `scrollWidth` = 390px, tanpa overflow horizontal |
| Sintaks PHP & JavaScript | `php -l` dan `node --check` lulus |

**Keterbatasan pengujian:** pembukaan modal diuji dengan memanggil `showModal()`
otomatis di browser headless (bukti screenshot), bukan klik fisik; tombol
tutup/backdrop dan interaksi keyboard belum diuji otomatis. Fallback poster saat
gambar gagal dimuat diverifikasi pada fungsi PHP dan penanganan JavaScript,
tetapi belum dipicu melalui kegagalan jaringan nyata. Pengujian di perangkat
fisik (Android/iOS) dan Safari belum dilakukan.

## Sumber Informasi dan Poster

- **Informasi film** (judul, tahun, durasi) mengacu pada data publik film di
  TMDb/Wikipedia; durasi adalah durasi versi rilis teater dan dapat berbeda pada
  edisi lain. Kolom `verified` di setiap entri bernilai `true`; bila dosen
  memerlukan tautan per film, verifikasi ulang disarankan.
- **Poster bukan poster resmi.** Seluruh poster di
  `assets/images/posters/` adalah karya orisinal Moodvie yang dibuat khusus
  (SVG dekoratif bertema poster bioskop retro), sehingga bebas digunakan dalam
  proyek ini tanpa melanggar hak cipta materi promosi film. Poster tidak
  menampilkan wajah aktor atau materi berlisensi.
- Poster dibuat/diperbarui dengan utilitas `tools/generate_posters.php`.
- Bila poster tidak tersedia atau gagal dimuat, aplikasi memakai
  `assets/images/placeholder.svg` yang juga orisinal.
- Font dimuat dari Google Fonts; bila jaringan tidak tersedia, tampilan jatuh ke
  font sistem (Arial Black/Georgia/Karla fallback).

## Rencana Pengembangan UTS dan UAS

**UTS — tiga fitur:**

1. Mood-Based Recommendation (sudah ada).
2. **Movie Duration Filter** — input durasi maksimal 10–180 menit (bilangan
   bulat). `runtime_minutes` sudah tersedia di setiap film. Fungsi baru cukup
   menambah parameter/ filter di samping `find_recommendations()`, dengan
   validasi batas 10 dan 180 untuk pengujian Boundary Value Analysis
   (9, 10, 11, 179, 180, 181 menit).
3. **Surprise Me** — memilih satu film acak dari hasil yang sudah lolos filter,
   misalnya dengan `random_int()` pada indeks array rekomendasi.

Belum ada tombol atau kode fitur UTS di tahap ini. Penambahan nanti tidak
memerlukan perubahan struktur JSON, hanya fungsi baru dan kontrol tambahan pada
form.

**UAS — White Box Testing:**

- Fungsi PHP yang memiliki percabangan jelas (mis.
  `find_recommendations()` atau fungsi filter durasi UTS) dianalisis dengan
  Control Flow Graph, kompleksitas siklomatik, jalur independen, dan pengujian
  jalur eksekusi.
- Tidak ada percabangan yang ditambahkan tanpa manfaat fungsional.
- Pengujian UAS belum dilakukan pada tahap ini.

## Keterangan Penggunaan LLM

Pengembangan Moodvie dibantu oleh LLM (asisten AI) untuk menyusun kerangka kode,
dataset film, gaya visual, dan dokumentasi. Seluruh kode ditinjau dan diuji secara
nyata di lingkungan lokal (lihat `docs/testing.md`); hasil pengujian yang
dilaporkan adalah hasil eksekusi sebenarnya, bukan klaim. Pengguna tetap
bertanggung jawab memverifikasi data film, memenuhi ketentuan akademik terkait
penggunaan AI, dan menyesuaikan laporan bila diperlukan.

## Mengunggah ke GitHub

Repositori belum dipublikasikan; tidak ada tautan fiktif di proyek ini. Langkah
mengunggah:

```bash
cd moodvie
git init
git add .
git commit -m "Initial commit: Moodvie mood-based movie recommendation"
git branch -M main
git remote add origin <URL_REPOSITORI_GITHUB_ANDA>
git push -u origin main
```

Pastikan file `.gitignore` sudah ada agar file sistem/IDE tidak ikut terunggah,
dan jangan menyimpan kredensial apa pun di repositori.
