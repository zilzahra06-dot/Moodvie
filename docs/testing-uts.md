# Catatan Pengujian UTS — Moodvie

**Tanggal pengujian:** 17 Desember 2026
**Lingkungan:** Windows, PHP 8.3.33 (CLI + built-in server `php -S 127.0.0.1:8000`),
Chrome headless (1440 px desktop, 390 px mobile via iframe), Node.js (`node --check`).
**Data uji:** `data/movies.json` berisi 36 film; seluruh data asli dipulihkan
setelah pengujian.

Antarmuka aplikasi berbahasa Inggris (sesuai ketentuan UTS); dokumentasi ini
berbahasa Indonesia. Seluruh hasil di bawah berasal dari eksekusi nyata, bukan
nilai yang dikarang.

## 1. Ringkasan

| Pengujian | Hasil |
| --- | --- |
| Assertion fungsi PHP (mood lama + validasi durasi + filter + Surprise Me) | **56 lulus, 0 gagal** |
| Enam kasus BVA (mood Romantic / Hopeless Romantic, action Find My Movie) | **6/6 lulus** (diuji melalui antarmuka) |
| Enam mood menampilkan rekomendasi | masing-masing 6 kartu, 0 error |
| Filter durasi opsional (kosong) | 6 kartu, filter tidak aktif |
| Filter durasi valid (120 menit, Relaxed) | 6 film, semuanya ≤ 120 menit |
| Input tidak valid (desimal, teks, negatif, `+20`, mood kosong) | ditolak dengan pesan yang benar |
| Surprise Me (6 kandidat, 5 percobaan) | selalu memilih dari daftar yang memenuhi mood + durasi; pilihan bervariasi |
| Surprise Me (1 kandidat: Relaxed ≤ 86 menit) | memilih *My Neighbor Totoro* (86 menit) |
| Surprise Me (0 kandidat: Relaxed ≤ 10 menit) | pesan empty state + “nothing to pick for Surprise Me yet”, tanpa kartu |
| PHP lint & JS check | lulus; log server tanpa warning/notice/fatal |

## 2. Rancangan dan Hasil Boundary Value Analysis (BVA)

**Fitur yang diuji:** Movie Duration Filter.
**Aturan:** bila diisi, durasi maksimal harus bilangan bulat 10–180 menit
(termasuk batas). Nilai di luar itu ditolak.

**Kondisi yang dipertahankan sama di semua kasus:**

- Mood: **Romantic** (kartu mood berlabel **Hopeless Romantic**)
- Aksi: **Find My Movie**
- Filter lain: tidak ada; field lain tidak diubah.
- URL/permintaan: `POST /index.php` dengan `mood=romantic`, `action=find`,
  `max_duration=<nilai>`.

Pengujian dilakukan melalui antarmuka oleh pengguna dengan mood **Hopeless
Romantic**; seluruh enam kasus dinyatakan **PASS**. Hasil di bawah dicocokkan
dengan respons server dan tangkapan layar untuk mood Romantic.

Hasil yang diharapkan ditetapkan sebelum pengujian dijalankan, lalu hasil aktual
dicatat dari respons server dan tangkapan layar browser.

| ID | Masukan (menit) | Hasil yang diharapkan | Hasil aktual | Status | Bukti |
| --- | --- | --- | --- | --- | --- |
| BVA-01 | 9 | Ditolak; pesan validasi; tidak ada rekomendasi | Ditolak. Pesan: “Please enter a whole number between 10 and 180 minutes.”; 0 kartu; mood Romantic (Hopeless Romantic) dan nilai 9 tetap tampil | LULUS | `docs/screenshots/uts/bva-01.png` |
| BVA-02 | 10 | Diterima; boleh 0 film karena tidak ada film Romantic berdurasi ≤ 10 menit | Diterima (tidak ada pesan validasi); 0 kartu; empty state “No movies match your mood and selected duration.” dengan keterangan “No films tagged for Hopeless Romantic run for 10 minutes or less.”; input 10 dan mood tetap tampil | LULUS | `docs/screenshots/uts/bva-02.png` |
| BVA-03 | 11 | Diterima; boleh 0 film karena tidak ada film Romantic berdurasi ≤ 11 menit | Diterima; 0 kartu; empty state yang sama dengan keterangan durasi 11 menit; input 11 dan mood tetap tampil | LULUS | `docs/screenshots/uts/bva-03.png` |
| BVA-04 | 179 | Diterima; film sesuai Romantic dan ≤ 179 menit | Diterima; 6 kartu (semua film Romantic berdurasi 98–129 menit, jadi ≤ 179); baris hasil: “6 films found for Hopeless Romantic · Maximum duration: 179 minutes” | LULUS | `docs/screenshots/uts/bva-04.png` |
| BVA-05 | 180 | Diterima; film sesuai Romantic dan ≤ 180 menit | Diterima; 6 kartu; baris hasil: “6 films found for Hopeless Romantic · Maximum duration: 180 minutes” | LULUS | `docs/screenshots/uts/bva-05.png` |
| BVA-06 | 181 | Ditolak; pesan validasi; tidak ada rekomendasi | Ditolak. Pesan: “Please enter a whole number between 10 and 180 minutes.”; 0 kartu; input 181 dan mood tetap tampil | LULUS | `docs/screenshots/uts/bva-06.png` |

Catatan bukti: screenshot diambil dengan merender respons HTML asli dari server
untuk mood Romantic di Chrome headless (1440 px), lalu memotong bagian formulir
dan hasil. Nilai mood (kartu Hopeless Romantic terpilih), nilai durasi, pesan
validasi/empty state, dan jumlah film terlihat jelas. Auto-scroll setelah submit
dinonaktifkan pada salinan pratinjau agar formulir tidak terlewat dari tangkapan
layar; logika aplikasi tidak diubah.

Verifikasi teknis pendukung per kasus (dari respons HTTP):

| Nilai | `error` (pesan validasi) | `cards` | `no_match` (empty state durasi) |
| --- | --- | --- | --- |
| 9 | 1 | 0 | 0 |
| 10 | 0 | 0 | 1 |
| 11 | 0 | 0 | 1 |
| 179 | 0 | 6 | 0 |
| 180 | 0 | 6 | 0 |
| 181 | 1 | 0 | 0 |

## 3. Pengujian fungsi (PHP CLI)

Skrip assertion sementara dijalankan dari root proyek dan memuat
`includes/functions.php`. Hasil: **56 lulus, 0 gagal**.

Cakupan pengujian fungsi:

**Fitur lama tetap berjalan**

- Dataset dimuat: 36 film; seluruh poster ada.
- Setiap mood (`happy`, `sad`, `relaxed`, `romantic`, `excited`, `stressed`)
  mengembalikan 6 film; semuanya memiliki mood yang diminta dan `match_reason`.
- Mood tidak valid (`angry`) → `InvalidArgumentException`.
- `normalize_mood([])` → string kosong; `format_runtime(103)` → `1h 43m`;
  `format_runtime(120)` → `2h`; `movie_poster()` → placeholder untuk poster hilang.

**`validate_duration()`**

| Input | Hasil |
| --- | --- |
| `null`, `''`, `'   '` | valid, filter tidak aktif (`applied=false`, `value=null`) |
| `'9'`, `'181'`, `'0'` | tidak valid, pesan `Please enter a whole number between 10 and 180 minutes.` |
| `'12.5'`, `'abc'`, `'-5'`, `'+20'`, `'1e2'`, `'120abc'`, array | tidak valid |
| `'10'`, `'11'`, `'179'`, `'180'`, `'120'`, `' 120 '` | valid, `applied=true`, nilai sesuai |

**`filter_by_duration()`**

- `null` → semua 36 film.
- 12 film Relaxed difilter ≤ 86 → 1 film (*My Neighbor Totoro*).
- ≤ 120 → hanya film ≤ 120 menit; *Spirited Away* (125) tidak ikut.
- ≤ 179 → 12 film Relaxed; ≤ 10 → 0 film.

**`recommend_movies()`**

- Relaxed + maks 120 → 6 film; semuanya Relaxed dan ≤ 120 menit; *Chef* (114)
  masuk, *Spirited Away* (125) tidak.
- Sad + maks 20 → daftar kosong.
- Relaxed + maks 86 → 1 film.
- Batas `limit=3` → 3 film.
- Mode tanpa filter durasi tetap mengembalikan 6 film seperti sebelumnya.

**`pick_random_movie()`**

- Daftar kosong → `null`.
- Satu film → film itu sendiri.
- 80 pemilihan dari 6 kandidat: semuanya berasal dari daftar rekomendasi dan
  menghasilkan lebih dari satu judul (acak, bukan selalu indeks pertama).

## 4. Pengujian HTTP fungsional

Server dijalankan dengan `php -S 127.0.0.1:8000 -t .`.

### Alur utama

| Kasus | Permintaan | Hasil aktual |
| --- | --- | --- |
| Halaman awal | `GET /index.php` | HTTP 200; form memuat input Maximum Movie Duration, tombol Find My Movie, tombol Surprise Me |
| Mood Relaxed + durasi 120 | `mood=relaxed&action=find&max_duration=120` | 6 kartu: The Grand Budapest Hotel, Aftersun, Lost in Translation, Chef, Paterson, Kiki’s Delivery Service; “6 films found for Just Chilling”; “Maximum duration: 120 minutes” |
| Tanpa durasi | `mood=relaxed&action=find&max_duration=` | 6 kartu; filter tidak aktif; input tetap tampil |
| Durasi diisi spasi | `max_duration= 120 ` | Dianggap 120; 6 kartu |
| Desimal | `max_duration=12.5` | Ditolak; pesan validasi; 0 kartu; nilai `12.5` dan mood tetap tampil |
| Teks | `max_duration=abc` | Ditolak; pesan validasi; 0 kartu |
| Negatif | `max_duration=-5` | Ditolak; pesan validasi |
| Tanda plus | `max_duration=+20` | Ditolak; pesan validasi |
| Mood kosong | `mood=&action=find&max_duration=120` | “Pick a mood first — it is the only thing we need from you.” |
| Mood tidak valid | `mood=angry` | “That is not one of our six moods. Choose Happy, Sad, Relaxed, Romantic, Excited or Stressed.” |
| Input array | `mood[]=happy` | Ditolak seperti input kosong |
| XSS di mood | `mood=<script>alert(1)</script>` | 0 refleksi `<script>alert(1)</script>` di HTML |
| JSON hilang | file dipindahkan sementara | “The movie library is unavailable right now: Movie data file is missing or unreadable.” dan submit gagal menampilkan pesan yang sesuai |
| JSON rusak | file diisi JSON tidak valid | pesan “corrupted (invalid JSON structure)” |
| Data asli dipulihkan | — | 36 film, 6 kartu untuk mood Relaxed |

### Surprise Me

| Kasus | Permintaan | Hasil aktual |
| --- | --- | --- |
| Beberapa hasil | `mood=relaxed&action=surprise&max_duration=120` (5 kali) | Setiap respons memuat “Tonight’s Pick”; pilihan: The Grand Budapest Hotel, Aftersun, Paterson, Kiki’s Delivery Service, Aftersun. Semua berasal dari 6 rekomendasi Relaxed ≤ 120 menit |
| Satu hasil | `mood=relaxed&action=surprise&max_duration=86` | “Tonight’s Pick” berisi *My Neighbor Totoro* (satu-satunya film Relaxed ≤ 86 menit) |
| Tidak ada hasil | `mood=relaxed&action=surprise&max_duration=10` | Tidak ada kartu; “No movies match your mood and selected duration.” + “There is nothing to pick for Surprise Me yet.” |
| Durasi tidak valid | `mood=relaxed&action=surprise&max_duration=abc` | Pesan validasi; tidak ada Tonight’s Pick |
| Mood kosong | `mood=&action=surprise&max_duration=120` | Pesan “Pick a mood first…” |

Kartu Tonight’s Pick menampilkan poster, judul, tahun, genre, durasi, sinopsis,
alasan rekomendasi, dan tombol **Full details** ke modal film yang sama.

## 5. Pemeriksaan teknis dan tampilan

- `php -l` untuk `index.php`, `includes/functions.php`, `includes/header.php`,
  `includes/footer.php`: tidak ada error sintaks.
- `node --check assets/js/script.js`: lulus.
- Log server PHP: tidak ada warning, notice, fatal error, atau deprecated.
- Aset (CSS, JS, placeholder, favicon, poster JPEG) merespons HTTP 200.
- Navigasi `#home`, `#discover`, `#mood`, `#about` tetap ada; tombol hero
  “Find My Movie” menuju `#mood`.
- Tampilan desktop 1440 px dan mobile 390 px diperiksa lewat screenshot:
  `home-desktop.png`, `home-full.png`, `home-mobile.png`, `results-desktop.png`,
  `results-mobile.png`, `modal-desktop.png`, `surprise-pick.png`,
  `error-state.png`, serta enam bukti BVA di `docs/screenshots/uts/`.
- Form mobile ditampilkan dalam iframe 390 px; pada screenshot `results-mobile.png`
  terlihat input durasi, tombol, baris hasil, dan kartu film tersusun satu kolom
  tanpa terpotong.

## 6. Keterbatasan pengujian

- Modal film pilihan Surprise Me belum diuji klik fisik; modal memakai mekanisme
  `dialog` yang sama dengan kartu rekomendasi (yang diuji lewat `showModal()`
  otomatis pada screenshot).
- Surprise Me bersifat acak; 5 percobaan menunjukkan variasi pilihan, tetapi
  tidak membuktikan distribusi seragam untuk semua kemungkinan.
- Pengujian perangkat fisik (Android/iOS), Safari, Firefox, dan hosting
  InfinityFree belum dilakukan.
- Pengujian difokuskan pada tahap UTS; laporan White Box Testing UAS belum dibuat.
