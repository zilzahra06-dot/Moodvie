# Moodvie

> **Sistem Rekomendasi Film Berdasarkan Suasana Hati Pengguna Berbasis Web**
> *Less Scrolling. More Watching.*

Moodvie adalah aplikasi web publik tanpa login yang membantu pengguna memilih
film berdasarkan suasana hati. Pengguna memilih satu dari enam mood, dapat
mengisi durasi maksimal film, lalu menekan **Find My Movie** atau **Surprise Me**.
PHP memvalidasi seluruh masukan di server dan menampilkan rekomendasi dari arsip
JSON. Setiap film dilengkapi poster asli, tahun, genre, durasi, sinopsis, dan
alasan mengapa film itu cocok dengan mood pengguna.

Tahap **UTS** menambahkan dua fitur baru di atas fitur Tugas sebelumnya, sehingga
kini ada **tiga fitur utama** yang berfungsi. Antarmuka aplikasi berbahasa
Inggris sesuai ketentuan; dokumentasi ditulis dalam Bahasa Indonesia.

## Daftar Isi

- [Tiga Fitur Utama](#tiga-fitur-utama)
- [Teknologi](#teknologi)
- [Struktur Folder](#struktur-folder)
- [Instalasi dan Cara Menjalankan](#instalasi-dan-cara-menjalankan)
- [Cara Menggunakan](#cara-menggunakan)
- [Algoritma dan Fungsi](#algoritma-dan-fungsi)
- [Aturan Validasi Durasi](#aturan-validasi-durasi)
- [Data Film, Poster, dan Sumber](#data-film-poster-dan-sumber)
- [Desain](#desain)
- [Keamanan dan Validasi](#keamanan-dan-validasi)
- [Rancangan Pengujian BVA](#rancangan-pengujian-bva)
- [Hasil Pengujian](#hasil-pengujian)
- [Cara Menguji Manual dan Mengambil Screenshot](#cara-menguji-manual-dan-mengambil-screenshot)
- [Rencana UAS](#rencana-uas)
- [Keterangan Penggunaan LLM](#keterangan-penggunaan-llm)
- [Repositori GitHub](#repositori-github)

## Tiga Fitur Utama

1. **Mood-Based Movie Recommendation** (Tugas, dipertahankan)
   - Enam mood: Happy (*Feeling Good*), Sad (*Need a Cry*), Relaxed (*Just
     Chilling*), Romantic (*Hopeless Romantic*), Excited (*Need a Thrill*),
     Stressed (*Need a Break*).
   - Memilih mood dengan card radio; mood terpilih berubah menjadi biru royal
     dengan tanda centang.
   - Rekomendasi maksimal 6 film dengan poster 2:3, judul, tahun, genre, durasi,
     sinopsis, dan alasan rekomendasi.
   - Tombol **Full details** membuka modal informasi film.
   - Empty state sebelum memilih mood, empty state hasil kosong, dan pesan
     kesalahan bila JSON hilang/rusak.
2. **Movie Duration Filter** (UTS)
   - Input **Maximum Movie Duration** (opsional) berupa bilangan bulat 10–180
     menit.
   - PHP memvalidasi durasi di server; hanya film dengan mood cocok **dan**
     `runtime_minutes <= durasi maksimal` yang ditampilkan.
   - Jika dikosongkan, rekomendasi berdasarkan mood tetap berjalan seperti
     sebelumnya.
   - Pesan validasi: “Please enter a whole number between 10 and 180 minutes.”
   - Jika valid tetapi tidak ada film: “No movies match your mood and selected
     duration.”
   - Mood, nilai durasi, dan pilihan tetap tampil setelah formulir dikirim.
   - Informasi jumlah film ditampilkan: “6 films found for Just Chilling” dan
     “Selected mood: Relaxed · Maximum duration: 120 minutes”.
3. **Surprise Me** (UTS)
   - Tombol **Surprise Me** memilih satu film acak dari daftar rekomendasi yang
     sudah memenuhi mood dan batas durasi pengguna.
   - Hasil tampil dalam kartu khusus berjudul **Tonight’s Pick** berisi poster,
     judul, tahun, genre, durasi, sinopsis, alasan rekomendasi, dan tombol
     **Full details**.
   - Satu kandidat → film itu yang tampil; nol kandidat → pesan informatif tanpa
     kartu. Tidak pernah memilih film di luar daftar yang valid.

Navigasi Beranda / Discover / About (Home, Discover, About) tetap berfungsi, dan
tidak ada tombol untuk fitur yang belum dikerjakan.

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Bahasa utama | PHP 8 (native, tanpa framework) |
| Tampilan | HTML5, CSS3, JavaScript vanilla |
| Data film | JSON (`data/movies.json`, 36 film) |
| Penyimpanan | File JSON, tanpa MySQL |
| Font | Google Fonts (Archivo Black, DM Serif Display, Karla) + fallback sistem |
| Server | PHP built-in server / Apache (XAMPP, Laragon, InfinityFree) |

Tidak menggunakan Laravel, database, API berbayar, autentikasi, atau machine
learning.

## Struktur Folder

```
moodvie/
├── index.php                     # Halaman utama + pemrosesan POST (find & surprise)
├── assets/
│   ├── css/style.css             # Tema Retro Movie Club + komponen UTS
│   ├── js/script.js              # Modal, fallback poster, scroll, navigasi aktif
│   └── images/
│       ├── favicon.svg
│       ├── placeholder.svg       # Fallback poster
│       └── posters/              # 36 poster film JPEG (600 px)
├── data/
│   └── movies.json               # Dataset film (36 film, 6 mood)
├── includes/
│   ├── functions.php             # Validasi, rekomendasi, filter durasi, random pick
│   ├── header.php                # <head>, navigation bar
│   └── footer.php                # Footer + script
├── docs/
│   ├── testing.md                # Pengujian tahap Tugas
│   ├── testing-uts.md            # Pengujian UTS + BVA (bukti utama)
│   └── screenshots/
│       ├── uts/bva-01.png … bva-06.png
│       └── (screenshot tampilan)
├── README.md
└── .gitignore
```

## Instalasi dan Cara Menjalankan

Persyaratan: PHP 8.0+ (diuji pada PHP 8.3.33). Tidak perlu Composer, Node.js,
atau MySQL.

```bash
cd moodvie
php -S localhost:8000
```

Buka <http://localhost:8000> di browser. Bila port bentrok di Windows, gunakan
`php -S 127.0.0.1:8000`.

**XAMPP/Laragon:** salin folder ke `htdocs`/`www`, jalankan Apache, buka
`http://localhost/moodvie/`.

**InfinityFree:** unggah isi folder ke `htdocs`; tidak perlu database.

## Cara Menggunakan

1. Buka halaman utama, lalu menuju bagian **How are you feeling today?**.
2. Pilih satu mood.
3. (Opsional) isi **Maximum Movie Duration** dengan bilangan bulat 10–180.
4. Tekan **Find My Movie** untuk melihat daftar film sesuai mood dan durasi.
5. Tekan **Surprise Me** untuk mendapat satu film acak pada kartu **Tonight’s
   Pick** di bagian atas watchlist. Daftar lengkap tetap tampil di bawahnya.
6. Tekan **Full details** untuk membuka modal film; **Change mood** untuk
   kembali memilih.
7. Kosongkan kolom durasi bila filter tidak ingin dipakai.

## Algoritma dan Fungsi

Seluruh logika ada di `includes/functions.php`, terpisah dari HTML. `index.php`
hanya menjalankan alur:

```
baca data → normalisasi input → validasi mood → validasi durasi →
recommend_movies() → (jika Surprise) pick_random_movie() → render
```

Fungsi utama:

| Fungsi | Tugas |
| --- | --- |
| `normalize_mood(mixed $raw): string` | Hanya menerima string; trim + huruf kecil. Array/nilai lain → `''`. |
| `is_valid_mood(string $mood): bool` | Whitelist enam mood dari `mood_categories()`. |
| `load_movie_data(string $path): array` | Baca JSON, validasi struktur, lempar `RuntimeException` bila hilang/rusak/kosong. |
| `find_recommendations(array $movies, string $mood, int $limit = 6): array` | Cocokkan film dengan mood (`in_array(..., true)`), sisipkan `match_reason`, batasi jumlah. |
| **`validate_duration(mixed $raw): array`** | **Validasi input durasi opsional** (lihat aturan di bawah). |
| `filter_by_duration(array $movies, ?int $maxMinutes): array` | Saring film dengan `runtime_minutes <= maxMinutes`; `null` berarti tanpa filter. |
| `recommend_movies(array $movies, string $mood, ?int $maxMinutes = null, int $limit = 6): array` | Gabungan: mood → filter durasi → ambil maksimal 6. |
| `pick_random_movie(array $movies): ?array` | Pilih satu film acak dengan `random_int()`; `null` bila kosong, film yang sama bila hanya satu. |
| `movie_poster()`, `format_runtime()`, `movie_genres()`, `esc()` | Helper tampilan dan escaping. |

**Nama dan lokasi fungsi validasi durasi:** `validate_duration()` di
`includes/functions.php` (konstanta `MOODVIE_MIN_DURATION = 10`,
`MOODVIE_MAX_DURATION = 180`, `MOODVIE_DURATION_ERROR`).

Struktur percabangan `validate_duration()` dibuat eksplisit agar siap dianalisis
dengan Control Flow Graph, kompleksitas siklomatik, dan jalur independen pada
UAS:

1. `$raw === null` → opsional, tidak aktif.
2. Bukan string → tidak valid.
3. String kosong/spasi saja → opsional, tidak aktif.
4. Tidak cocok `^\d+$` (desimal, teks, negatif, tanda plus, dsb.) → tidak valid.
5. `< 10` → tidak valid.
6. `> 180` → tidak valid.
7. Valid → `applied = true`, `value = (int) $text`.

## Aturan Validasi Durasi

| Aturan | Perilaku |
| --- | --- |
| Kosong / tidak dikirim | Filter tidak dipakai; rekomendasi mood tetap berjalan |
| Harus bilangan bulat | `120.5`, `abc`, `1e2`, `120abc` ditolak |
| Tanda/format aneh | `-5`, `+20` ditolak; spasi di awal/akhir di-trim (`" 120 "` → 120) |
| Minimal 10 menit | `0`–`9` ditolak |
| Maksimal 180 menit | `181` ke atas ditolak |
| Valid | 10–180 diterima meskipun hasil film kosong (bukan error validasi) |
| Pesan galat | “Please enter a whole number between 10 and 180 minutes.” |
| Pesan hasil kosong | “No movies match your mood and selected duration.” |

Contoh pesan galat:

```
Please enter a whole number between 10 and 180 minutes.
```

```
No movies match your mood and selected duration.
```

Semua validasi dilakukan di PHP; atribut HTML (`min`, `max`, `step`) hanya
membantu tampilan dan tidak diandalkan.

## Data Film, Poster, dan Sumber

- **36 film nyata** di `data/movies.json`; setiap entri memuat `id`, `title`,
  `year`, `genres`, `runtime_minutes`, `synopsis`, `poster`, `poster_source`,
  `moods`, `reasons`, `verified`.
- Sebaran per mood: Happy 12, Sad 11, Relaxed 12, Romantic 8, Excited 9,
  Stressed 9. Setiap mood punya minimal 6 film; halaman menampilkan maksimal 6
  film pertama yang lolos filter.
- Seluruh film berdurasi 10–180 menit (86–152 menit), sehingga cocok untuk
  pengujian filter durasi.
- **Sinopsis dan alasan rekomendasi** berbahasa Inggris agar konsisten dengan
  antarmuka. **Poster** adalah gambar promosi publik yang diunduh dari IMDb
  (endpoint saran publik, tanpa API key) dan disimpan sebagai JPEG 600 px di
  `assets/images/posters/`; tautan halaman IMDb tiap film ada di `poster_source`.
  Hak cipta poster tetap milik pemegang haknya; dipakai hanya untuk identifikasi
  film dalam proyek pembelajaran ini, bukan untuk publikasi komersial. Bila
  poster hilang/gagal dimuat, aplikasi memakai `assets/images/placeholder.svg`
  (karya orisinal Moodvie).
- Informasi film (judul, tahun, durasi) mengacu pada data publik film; durasi
  adalah versi rilis teater dan dapat berbeda pada edisi lain.
- Tidak ada tautan streaming ilegal.

## Desain

Tema **Retro Movie Club** dengan tiket bioskop, film strip, bintang retro, dan
tipografi editorial:

| Warna | Kode |
| --- | --- |
| Warm Cream | `#F5F0E6` |
| Royal Blue | `#1834A6` |
| Soft Blue | `#D7DFFF` |
| Soft Gold | `#E9CF88` |
| Dark Navy | `#0F172A` |

Komponen UTS ditambahkan tanpa mengubah tampilan lama: panel **Maximum Movie
Duration** bergaya kartu dengan border navy dan hard shadow emas, tombol
**Surprise Me** berwarna emas di samping **Find My Movie**, serta blok
**Tonight’s Pick** dengan kartu horizontal (poster di kiri, informasi di kanan)
yang menumpuk di layar kecil. Tampilan tetap responsif dan menghormati
`prefers-reduced-motion`.

Berikut screenshot terbaru:

| Halaman | Desktop | Mobile |
| --- | --- | --- |
| Home | <img src="docs/screenshots/home-desktop.png" width="520" alt="Home desktop"> | <img src="docs/screenshots/home-mobile.png" width="200" alt="Home mobile"> |
| Hasil + filter durasi | <img src="docs/screenshots/results-desktop.png" width="520" alt="Hasil filter durasi desktop"> | <img src="docs/screenshots/results-mobile.png" width="200" alt="Hasil filter durasi mobile"> |

Hasil Surprise Me:

<img src="docs/screenshots/surprise-pick.png" width="640" alt="Tonight's Pick hasil Surprise Me">

Modal film dan pesan galat:

<img src="docs/screenshots/modal-desktop.png" width="520" alt="Modal film"> <img src="docs/screenshots/error-state.png" width="520" alt="Pesan galat mood">

Bukti BVA (enam kasus) ada di `docs/screenshots/uts/`.

## Keamanan dan Validasi

- Validasi mood dan durasi dilakukan di server; input dari browser tidak
  dipercaya. Form memakai `novalidate` sehingga aturan HTML tidak bisa
  menggantikan validasi PHP.
- Mood hanya diterima bila ada di whitelist enam mood.
- Durasi hanya menerima digit (`^\d+$`) dalam rentang 10–180; array, desimal,
  teks, dan angka di luar rentang ditolak.
- Input array (`mood[]=happy`) ditolak dengan aman.
- Semua keluaran dinamis di-escape dengan `esc()` (`htmlspecialchars`,
  `ENT_QUOTES`).
- Kesalahan JSON tidak membocorkan path internal; data hanya dapat diubah lewat
  file JSON di server.
- Tidak ada kredensial, token, atau API key di repositori.

## Rancangan Pengujian BVA

Fitur: Movie Duration Filter. Aturan: jika diisi, durasi maksimal harus bilangan
bulat 10–180 menit (inklusif). Mood **Romantic** (kartu **Hopeless Romantic**)
dipakai di semua kasus melalui antarmuka; kondisi lain sama.

| ID | Masukan | Hasil yang diharapkan |
| --- | --- | --- |
| BVA-01 | 9 menit | Ditolak (pesan validasi) |
| BVA-02 | 10 menit | Diterima (boleh tanpa hasil film) |
| BVA-03 | 11 menit | Diterima (boleh tanpa hasil film) |
| BVA-04 | 179 menit | Diterima |
| BVA-05 | 180 menit | Diterima |
| BVA-06 | 181 menit | Ditolak (pesan validasi) |

Hasil aktual: **6/6 lulus** (diuji melalui antarmuka dengan mood Romantic /
Hopeless Romantic) — 9 dan 181 ditolak dengan pesan validasi; 10 dan 11 diterima
dengan empty state “No movies match your mood and selected duration.”; 179 dan
180 diterima dengan 6 kartu (film Romantic berdurasi 98–129 menit). Detail,
screenshot, dan bukti teknis ada di [`docs/testing-uts.md`](docs/testing-uts.md).

## Hasil Pengujian

Pengujian terbaru dilakukan 17 Desember 2026 dengan PHP 8.3.33 dan Chrome headless.
Rincian lengkap: [`docs/testing-uts.md`](docs/testing-uts.md).

| Pengujian | Hasil |
| --- | --- |
| Assertion fungsi PHP | **56/56 lulus** |
| BVA-01 … BVA-06 (mood Romantic / Hopeless Romantic) | **6/6 lulus** (bukti `docs/screenshots/uts/bva-01.png` … `bva-06.png`) |
| Enam mood | masing-masing 6 kartu, tanpa error |
| Durasi kosong | Filter tidak aktif; 6 kartu |
| Relaxed + 120 menit | 6 film ≤ 120 menit; *Spirited Away* (125) tersaring; *Chef* (114) masuk |
| Input tidak valid | `12.5`, `abc`, `-5`, `+20` ditolak; nilai dan mood tetap tampil |
| Surprise Me (Relaxed ≤ 120, 5 kali) | Selalu memilih dari 6 rekomendasi valid; judul bervariasi |
| Surprise Me (Relaxed ≤ 86) | Memilih *My Neighbor Totoro* (satu-satunya kandidat) |
| Surprise Me (Relaxed ≤ 10) | Pesan empty state + “nothing to pick for Surprise Me yet”; tanpa kartu |
| XSS di mood | 0 refleksi payload |
| JSON hilang/rusak | Pesan galat yang sesuai; data dipulihkan ke 36 film |
| PHP lint, JS check, log server | Lulus; tidak ada warning/notice/fatal |
| Tampilan 1440 px dan 390 px | Screenshot diperiksa; form, tombol, hasil, dan Tonight’s Pick tampil rapi |

**Keterbatasan:** modal Tonight’s Pick belum diuji klik fisik (memakai mekanisme
`dialog` yang sama); pengujian perangkat fisik/Safari/Firefox/InfinityFree belum
dilakukan; laporan White Box Testing UAS belum dibuat.

## Cara Menguji Manual dan Mengambil Screenshot

1. Jalankan `php -S 127.0.0.1:8000` dan buka `http://localhost:8000`.
2. **BVA:** pilih mood **Romantic** (**Hopeless Romantic**), isi **Maximum Movie
   Duration** dengan 9, 10, 11, 179, 180, dan 181 satu per satu, lalu tekan
   **Find My Movie**. Untuk
   setiap nilai, catat pesan/empty state/jumlah film, dan ambil screenshot
   (Windows: `Win + Shift + S`; simpan ke `docs/screenshots/uts/`).
3. **Filter opsional:** kosongkan durasi lalu kirim; pastikan 6 film muncul.
4. **Input tidak valid:** isi `12.5`, `abc`, atau `-1`; pastikan pesan
   “Please enter a whole number between 10 and 180 minutes.” tampil dan nilai
   tetap ada di kolom.
5. **Surprise Me:** pilih Relaxed + 120, tekan **Surprise Me** beberapa kali;
   pastikan film di **Tonight’s Pick** selalu termasuk daftar di bawahnya. Ulangi
   dengan 86 (satu hasil) dan 10 (tidak ada hasil).
6. **Responsif:** kecilkan lebar browser ke ±390 px atau gunakan mode perangkat
   mobile; pastikan tidak ada scroll horizontal.

## Rencana UAS

- Fungsi `validate_duration()` di `includes/functions.php` disiapkan untuk
  analisis White Box Testing: Control Flow Graph, kompleksitas siklomatik,
  jalur independen, dan pengujian jalur eksekusi.
- `recommend_movies()` dan `pick_random_movie()` juga memiliki percabangan yang
  jelas bila diperlukan.
- Laporan UAS belum dibuat pada tahap ini.

## Keterangan Penggunaan LLM

Pengembangan Moodvie dibantu oleh LLM (asisten AI) untuk menyusun kode,
dataset, gaya visual, dan dokumentasi. Semua hasil pengujian dilaporkan dari
eksekusi nyata di lingkungan lokal (lihat `docs/testing-uts.md`). Pengguna tetap
bertanggung jawab memverifikasi data film dan memenuhi ketentuan akademik terkait
penggunaan AI.

## Repositori GitHub

Repositori: <https://github.com/zilzahra06-dot/Moodvie>

Perubahan tahap UTS sudah di-commit dan di-push ke branch `main` dengan pesan
commit:

```
UTS: Add Duration Filter, Surprise Me and BVA Testing
```

Riwayat commit tahap Tugas sebelumnya tetap dipertahankan. Repositori tidak
memuat password, token akses, atau informasi rahasia lain.
