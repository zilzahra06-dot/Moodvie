# Catatan Pengujian Moodvie — Tahap Tugas (Arsip)

> Dokumen ini mencatat pengujian tahap **Tugas** (sebelum fitur UTS). Pengujian
> terbaru untuk Duration Filter, Surprise Me, dan BVA ada di
> [`testing-uts.md`](testing-uts.md).

**Tanggal pengujian:** 12 Desember 2026
**Lingkungan:** Windows, PHP 8.3.33 (CLI + built-in server), Chrome headless
(viewport 1440 px dan 390 px), Node.js untuk pemeriksaan sintaks JavaScript.
**Data uji:** `data/movies.json` berisi 36 film; seluruh kondisi gagal diuji
dengan menyalin data asli terlebih dahulu dan mengembalikannya setelah pengujian.

Perintah server yang dipakai:

```bash
php -S 127.0.0.1:8000 -t .
```

Pengujian dilakukan melalui HTTP (`curl`), PHP CLI (assertion fungsi), dan
tangkapan layar browser. Tidak ada hasil yang dikarang: semua status di bawah
berasal dari eksekusi nyata pada tanggal tersebut.

## 1. Ringkasan

| No | Pengujian | Hasil yang diharapkan | Hasil aktual | Status |
| --- | --- | --- | --- | --- |
| 1 | Halaman utama `GET /index.php` | HTTP 200, hero, enam mood, empty state | HTTP 200 (21.012 byte), hero dan "How are you feeling today?" tampil, empty state "Your watchlist is waiting" tampil | LULUS |
| 2 | Navigasi Home/Discover/About | Ketiga tautan menuju bagian yang ada | `#home`, `#discover`, `#mood`, `#about` masing-masing ditemukan satu kali; seluruh menu memakai anchor yang cocok | LULUS |
| 3 | Tombol hero "Find My Movie" | Menuju bagian pemilihan mood | `href="#mood"`; bagian `id="mood"` tersedia | LULUS |
| 4 | Mood Happy | 3–6 rekomendasi | 6 kartu, 0 alert | LULUS |
| 5 | Mood Sad | 3–6 rekomendasi | 6 kartu, 0 alert | LULUS |
| 6 | Mood Relaxed | 3–6 rekomendasi | 6 kartu, 0 alert | LULUS |
| 7 | Mood Romantic | 3–6 rekomendasi | 6 kartu, 0 alert | LULUS |
| 8 | Mood Excited | 3–6 rekomendasi | 6 kartu, 0 alert | LULUS |
| 9 | Mood Stressed | 3–6 rekomendasi | 6 kartu, 0 alert | LULUS |
| 10 | Kesesuaian rekomendasi | Semua film hasil memiliki tag mood dan alasan | 38 assertion fungsi lulus; setiap film hasil memuat mood yang diminta dan `match_reason` tidak kosong | LULUS |
| 11 | Mood kosong (`mood=`) | Pesan informatif, tanpa hasil | "Pick a mood first — it is the only thing we need from you." tampil | LULUS |
| 12 | Mood tidak valid (`mood=angry`) | Ditolak di server | "That is not one of our six moods. Choose Happy, Sad, Relaxed, Romantic, Excited or Stressed." tampil | LULUS |
| 13 | Input array (`mood[]=happy`) | Ditolak, tidak error PHP | Ditangani sebagai input kosong, pesan mood kosong tampil, tidak ada warning | LULUS |
| 14 | Rekomendasi tidak ditemukan | Empty state khusus | Dataset sementara tanpa tag `excited` → "The reel came up empty." tampil, 0 kartu | LULUS |
| 15 | Informasi film | Judul, tahun, genre, durasi, sinopsis, alasan tampil | 6 kartu Romantic memuat seluruh field; durasi diformat (`1h 43m`), modal memuat sinopsis lengkap | LULUS |
| 16 | Modal "Full details" | Modal terbuka berisi detail | Dialog tampil melalui `showModal()` dengan poster, tahun, durasi, genre, sinopsis, alasan | LULUS* |
| 17 | Poster | Semua poster termuat | 36 file poster ada; seluruh permintaan aset HTTP 200 | LULUS |
| 18 | Fallback poster | Placeholder dipakai bila poster hilang/gagal | `movie_poster()` mengembalikan `assets/images/placeholder.svg` untuk file yang tidak ada; JS menangani `error` pada gambar | LULUS** |
| 19 | JSON hilang | Pesan galat, halaman tidak rusak | "The movie library is unavailable right now: Movie data file is missing or unreadable." tampil | LULUS |
| 20 | JSON rusak | Pesan galat spesifik | "…corrupted (invalid JSON structure)." tampil | LULUS |
| 21 | Submit saat JSON gagal | Tidak ada rekomendasi, pesan jelas | "We could not build a watchlist because the movie library failed to load." tampil | LULUS |
| 22 | XSS pada input mood | Payload tidak direfleksikan | `<script>alert(1)</script>` tidak muncul di HTML respons; pesan galat standar yang tampil | LULUS |
| 23 | CSS/JS/favicon/poster | Aset dapat diakses | `style.css`, `script.js`, `placeholder.svg`, `favicon.svg`, `paddington-2.svg` semuanya HTTP 200 | LULUS |
| 24 | Sintaks PHP | Tidak ada error parse | `php -l` untuk `index.php`, `functions.php`, `header.php`, `footer.php` → "No syntax errors detected" | LULUS |
| 25 | Sintaks JavaScript | Tidak ada error parse | `node --check assets/js/script.js` selesai tanpa pesan galat | LULUS |
| 26 | Error log server | Tidak ada warning/fatal | Log PHP built-in server hanya mencatat request 200; tidak ada warning/notice | LULUS |
| 27 | Responsif desktop 1440 px | Layout rapi, tiga kolom mood | Sesuai desain; screenshot `home-desktop.png`, `results-desktop.png` | LULUS |
| 28 | Responsif ponsel 390 px | Satu kolom, tanpa overflow horizontal | `iframe` viewport 390 px: `scrollWidth = 390` (tidak overflow), screenshot `home-mobile.png`, `results-mobile.png` | LULUS |

\* Modal diuji dengan memanggil `showModal()` otomatis pada browser headless dan
diambil screenshot. Interaksi klik tombol, tombol tutup, klik backdrop, dan tombol
Escape belum diuji otomatis.

\*\* Fallback JS belum dipicu lewat kegagalan jaringan nyata; yang diverifikasi
adalah jalur server (`movie_poster()`) dan keberadaan handler `error` pada
gambar. Pengujian manual disarankan dengan menghapus sementara satu file poster
saat halaman sudah dimuat.

## 2. Pengujian fungsi (PHP CLI)

Skrip assertion sementara dijalankan dari root proyek dan memuat
`includes/functions.php`. Hasil: **38 lulus, 0 gagal**.

Cakupan:

- Dataset dapat dimuat, berisi 36 film, 36 ID unik.
- Seluruh field wajib ada (`id`, `title`, `year`, `genres`, `runtime_minutes`,
  `synopsis`, `poster`, `moods`, `reasons`, `verified`).
- Semua file poster yang dirujuk dataset benar-benar ada.
- Tidak ada tag mood asing dan tidak ada film dengan alasan kosong.
- Setiap mood memiliki minimal 6 film:

  | Mood | Total film bertag |
  | --- | --- |
  | happy | 12 |
  | sad | 11 |
  | relaxed | 12 |
  | romantic | 8 |
  | excited | 9 |
  | stressed | 9 |

- `find_recommendations()` mengembalikan maksimum 6 film dan hanya film yang
  memiliki mood tersebut.
- Daftar film kosong → hasil kosong (empty state dapat tercapai).
- Mood tidak valid → `InvalidArgumentException`.
- `normalize_mood()` memangkas spasi, mengecilkan huruf, menolak array dan `null`.
- `is_valid_mood()` menerima `happy` serta menolak string kosong dan `angry`.
- `format_runtime()`: 103 → `1h 43m`, 45 → `45m`, 120 → `2h`.
- `movie_poster()` → placeholder untuk poster yang tidak ada.
- `esc()` mengubah `<script>` menjadi entitas HTML.

## 3. Bukti pengujian HTTP

### Mood valid

```
$ for m in happy sad relaxed romantic excited stressed; do
>   curl -s -X POST -d "mood=$m" http://127.0.0.1:8000/index.php -o /tmp/$m.html
> done

happy:    cards=6 alerts=0
sad:      cards=6 alerts=0
relaxed:  cards=6 alerts=0
romantic: cards=6 alerts=0
excited:  cards=6 alerts=0
stressed: cards=6 alerts=0
```

Urutan kartu Romantic sesuai urutan dataset: *Singin' in the Rain*, *Amélie*,
*The Notebook*, *In the Mood for Love*, *La La Land*, *Before Sunrise*.

### Input kosong, tidak valid, dan array

```
$ curl -s -X POST -d "mood=" http://127.0.0.1:8000/index.php | grep -o "Pick a mood first[^<]*"
Pick a mood first — it is the only thing we need from you.

$ curl -s -X POST -d "mood=angry" http://127.0.0.1:8000/index.php | grep -o "That is not one of our six moods[^<]*"
That is not one of our six moods. Choose Happy, Sad, Relaxed, Romantic, Excited or Stressed.

$ curl -s -X POST -d "mood[]=happy" http://127.0.0.1:8000/index.php | grep -o "Pick a mood first[^<]*"
Pick a mood first — it is the only thing we need from you.
```

### XSS

```
$ curl -s -X POST --data-urlencode 'mood=<script>alert(1)</script>' \
    http://127.0.0.1:8000/index.php | grep -c '<script>alert(1)</script>'
0
```

Payload tidak muncul di respons.

### Kondisi gagal data

| Simulasi | Respons aktual |
| --- | --- |
| `data/movies.json` dipindahkan sementara | `The movie library is unavailable right now: Movie data file is missing or unreadable.` |
| Isi file diganti JSON rusak | `The movie library is unavailable right now: Movie data file is corrupted (invalid JSON structure).` |
| POST mood valid saat file hilang | `We could not build a watchlist because the movie library failed to load.` |
| Tag `excited` dihapus dari semua film (data sementara) | Empty state `The reel came up empty.` dengan 0 kartu |

Setelah setiap simulasi, dataset asli dipulihkan dan diuji ulang: 36 film dimuat
dan POST `excited` kembali menampilkan 6 kartu.

## 4. Pengujian tampilan

Screenshot tersimpan di `docs/screenshots/`:

| File | Isi |
| --- | --- |
| `home-desktop.png` | Hero, marquee, awal pemilihan mood (1440 px) |
| `home-full.png` | Halaman penuh: hero, mood, watchlist kosong, about, footer |
| `results-desktop.png` | Mood Romantic terpilih dan enam kartu rekomendasi |
| `modal-desktop.png` | Modal detail film *Singin' in the Rain* |
| `home-mobile.png` | Tampilan 390 px: hero, tombol, enam mood, awal watchlist |
| `results-mobile.png` | Tampilan 390 px: watchlist dan kartu film |
| `error-state.png` | Pesan galat untuk mood tidak valid |

Catatan teknis: Chrome headless pada Windows memiliki lebar jendela minimum
504 px. Untuk memperoleh pengukuran 390 px yang sebenarnya, halaman dirender di
dalam `iframe` berlebar 390 px; `document.documentElement.scrollWidth` terukur
**390 px**, sehingga tidak ada overflow horizontal. Screenshot mobile dipotong
menjadi 390 px dari hasil render tersebut.

Screenshot dibuat dengan Chrome headless:

```bash
chrome --headless=new --disable-gpu --hide-scrollbars \
  --screenshot=docs/screenshots/home-desktop.png \
  --window-size=1440,1250 file:///.../index.html
```

## 5. Yang belum diuji / keterbatasan

- Klik fisik pada tombol modal, tombol tutup, klik backdrop, dan tombol Escape.
- Fallback gambar akibat kegagalan jaringan nyata (baru jalur fungsi dan handler).
- Perangkat fisik Android/iOS, Safari, dan Firefox.
- Hosting InfinityFree (belum diunggah).
- Ketepatan seluruh metadata film belum diverifikasi ulang terhadap tautan
  sumber per judul pada saat pengujian; nilai durasi mengikuti data publik
  TMDb/Wikipedia versi rilis teater.

Pengujian manual yang masih diperlukan: buka aplikasi di browser, klik setiap
mood, buka/tutup modal dengan mouse dan keyboard, matikan jaringan lalu muat
ulang untuk memeriksa poster fallback, dan uji pada ponsel nyata.
