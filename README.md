# DISC Insight — Asesmen Gaya Perilaku DISC

Web aplikasi tes kepribadian **DISC** berbasis metode **Forced Choice (MOST / LEAST)** untuk peserta publik, dilengkapi panel administrasi untuk mengelola instrumen, bank soal, interpretasi hasil, dan data peserta.

Seluruh teks antarmuka menggunakan **Bahasa Indonesia**. Konten pernyataan (butir soal), interpretasi, dan pola profil **ditulis secara original** untuk aplikasi ini dan ditandai sebagai data **pengembangan / belum divalidasi** secara komersial.

---

## Fitur

### Halaman Publik (Peserta)
- **Beranda** editorial minimalis, **Instruksi Pengerjaan** (termasuk contoh ilustrasi pengisian), **Form Identitas** (nama wajib, email opsional sesuai konfigurasi instrumen).
- **Halaman Tes** 24 kelompok × 4 pernyataan — tiap kelompok memilih 1 pernyataan **P (MOST)** dan 1 pernyataan **K (LEAST)** yang berbeda.
- **Autosave AJAX** dengan debounce dan indikator status simpan (`Menyimpan...` / `Tersimpan (jam)` / gagal), navigasi kelompok, progres pengerjaan.
- **Review Kelengkapan** sebelum pengiriman, konfirmasi SweetAlert, lalu **Halaman Hasil** dengan grafik Chart.js (radar, bar perbandingan, bar MOST/LEAST/CHANGE), tabel skor mentah, interpretasi dimensi & pola, **cetak/PDF**.
- **Halaman Kebijakan Privasi** dan footer.

### Panel Administrasi (`/admin`)
- Login terpisah (hashing, CSRF, rate limit 5 percobaan/menit per email+IP, regenerasi sesi).
- **Dashboard**: statistik percobaan, grafik aktivitas 14 hari, distribusi profil, percobaan terbaru.
- **Instrumen & Versi Tes**: CRUD instrumen, kloning versi (draft), publikasi versi (versi lama otomatis diarsipkan), pengaturan aturan skor.
- **Bank Soal**: CRUD kelompok & item per versi. Versi yang **sudah pernah dikerjakan peserta otomatis terkunci** — perubahan hanya bisa lewat kloning versi baru.
- **Interpretasi Hasil**: kelola interpretasi DIMENSION dan PATTERN.
- **Data Peserta**: pencarian, filter status/instrumen/tanggal, detail percobaan, **ekspor CSV**.
- **Pengaturan Aplikasi**: nama situs, tagline, estimasi waktu, kontak, footer, konten privasi & disclaimer.

### Skoring (tertelusuri, tanpa norma karangan)
Layanan `App\Services\DiscScoringService` menjalankan tahapan berikut untuk setiap pengiriman tes:

1. **Validasi** — semua kelompok wajib terjawab, `MOST ≠ LEAST`, item harus berasal dari kelompok & versi yang sama.
2. **Tally MOST** — jumlah skor per dimensi dari pilihan P.
3. **Tally LEAST** — jumlah skor per dimensi dari pilihan K.
4. **CHANGE** — `MOST − LEAST` per dimensi.
5. **Konversi tabel** — hanya jika instrumen menandai `has_official_norms` **dan** tabel konversi tersedia (secara bawaan: **nonaktif**, sehingga yang tampil adalah **skor mentah**).
6. **Perankingan** dengan tie-breaker baku `D, I, S, C` + pencocokan **pola profil** (BALANCED, kombinasi dua dimensi, single dimension).
7. **Persist** beserta snapshot versi instrumen, kunci algoritma (`most_least_change_v1`), rincian perhitungan (`scoring_breakdown`), dan audit per kelompok.

Skor mentah, tanpa persentil/sten/percentile karangan. Tidak ada norma komersial yang disertakan.

---

## Kebutuhan

- PHP **8.4** + ekstensi yang dibutuhkan Laravel (mbstring, openssl, pdo, tokenizer, xml, ctype, fileinfo)
- Composer
- MySQL 8 (atau MariaDB setara) — atau SQLite untuk lingkungan uji
- Node.js + npm (untuk build aset opsional; halaman memakai CDN Bootstrap 5.3, Font Awesome, SweetAlert2, Chart.js)

## Instalasi

```bash
composer install
copy .env.example .env        # Windows: copy, macOS/Linux: cp
php artisan key:generate
```

### Konfigurasi `.env`

Variabel utama yang perlu disesuaikan:

```env
APP_NAME="DISC Insight"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tes_disc
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
```

### Migrasi & Seeder

```bash
php artisan migrate
php artisan db:seed
```

Seeder menghasilkan:

| Seeder | Isi |
| --- | --- |
| `AdminUserSeeder` | Akun administrator |
| `AppSettingSeeder` | Pengaturan aplikasi (nama situs, privasi, disclaimer, dst.) |
| `DiscDimensionSeeder` | 4 dimensi D/I/S/C |
| `DiscPatternSeeder` | Pola BALANCED, 6 kombinasi, 4 single |
| `DiscInstrumentSeeder` | Instrumen + versi `1.0.0`, **24 kelompok × 4 pernyataan original**, aturan skor |
| `DiscInterpretationSeeder` | Interpretasi dimensi & pola |

> **Kredensial admin bawaan**
> Email: `admin@discinsight.test`
> Sandi: `password`
>
> Dapat diganti saat seeding lewat environment variable:
> `SEED_ADMIN_EMAIL`, `SEED_ADMIN_PASSWORD`, `SEED_ADMIN_NAME`.

> Seeder menandai seluruh konten sebagai **data pengembangan / belum divalidasi** dan **tidak** membuat hasil peserta palsu.

Untuk mengulang dari awal (menghapus seluruh data): `php artisan migrate:fresh --seed`.

## Menjalankan Secara Lokal

```bash
php artisan serve            # http://127.0.0.1:8000
```

atau menggunakan script bawaan:

```bash
composer run dev             # artisan dev (server + queue + logs + vite)
```

Jika ada perubahan aset front-end yang tidak muncul, jalankan `npm run build` (atau `npm run dev`).

### Alur URL Publik

| URL | Halaman |
| --- | --- |
| `/` | Beranda |
| `/kebijakan-privasi` | Kebijakan privasi |
| `/mulai` | Instruksi pengerjaan |
| `/mulai/identitas` | Form identitas peserta |
| `/tes/{token}` | Pengerjaan soal (autosave) |
| `/tes/{token}/review` | Review kelengkapan |
| `/tes/{token}/submit` | Pengiriman (server-side) |
| `/hasil/{token}` | Halaman hasil + grafik |
| `/hasil/{token}/cetak` | Versi cetak / PDF |
| `/hasil/{token}/unduh-pdf` | Unduh PDF |
| `/admin` | Panel administrasi |

## Pengujian

Proyek memakai **Pest** (PHPUnit). Konfigurasi `phpunit.xml` memakai SQLite `:memory:` sehingga tidak menyentuh database MySQL.

```bash
php artisan test             # seluruh suite
vendor/bin/pest              # runner Pest langsung
php artisan test --filter="ScoringTest"
```

Cakupan suite saat ini (62 test):

- `PublicPagesTest` — halaman publik (beranda, privasi, instruksi, identitas).
- `AdminAuthTest` — login/logout admin, kredensial salah, **rate limit 5/menit → 429**, redirect tamu, role non-admin.
- `AttemptFlowTest` — memulai tes (token sesi), autosave + pointer kelompok, update tanpa duplikasi, `MOST ≠ LEAST`, item lintas kelompok ditolak, submit belum lengkap → error, submit lengkap → hasil, **double-submit idempoten (1 baris hasil)**.
- `AccessControlTest` — IDOR: tanpa token sesi → 403, token lain → 403, token sendiri → 200, bypass admin untuk melihat hasil, percobaan selesai tidak bisa diedit.
- `ScoringTest` — tally MOST/LEAST/CHANGE, pola BALANCED, tanpa data norma karangan, snapshot versi & algoritma, penolakan `MOST == LEAST`, determinisme skor.
- `AdminPanelTest` — halaman admin, versi terkunci menolak perubahan, kloning/publikasi versi, **skor hasil lama tetap stabil** setelah versi baru dipublikasikan.

## Catatan Keamanan & Integritas

- Akses peserta **tanpa akun**: diikat ke **token unik percobaan** yang disimpan di sesi (`disc_attempt_tokens`) — dicek server-side lewat `DiscAttemptPolicy` (anti-IDOR).
- Skor **tidak pernah** dipercaya dari klien; seluruh perhitungan dilakukan di server saat submit.
- Submit dalam **transaksi + `lockForUpdate`** dan bersifat **idempoten** (submit ganda tidak menghasilkan duplikat hasil).
- Validasi server: `different:most_item_id`, item wajib berasal dari kelompok/versi yang sama, semua kelompok wajib terjawab.
- Rate limiting: `admin-login` 5/menit, `disc-start` 15/menit/IP, `disc-save` 120/menit.
- Versi instrumen yang sudah digunakan peserta **terkunci** untuk perubahan bank soal/skoring; perubahan dilakukan lewat **kloning versi baru** sehingga hasil lama tetap dapat direproduksi.

## Struktur Penting

```
app/Http/Controllers/PublicSite/   # alur peserta (beranda, tes, hasil)
app/Http/Controllers/Admin/        # panel administrasi
app/Http/Requests/                 # validasi form (public & admin)
app/Services/DiscScoringService.php     # algoritma skor
app/Services/DiscAttemptService.php     # mulai/simpan/submit percobaan
app/Services/DiscResultService.php      # data halaman hasil
app/Services/DiscReportService.php      # data cetak/PDF
app/Services/DiscInstrumentService.php  # kloning & publikasi versi
app/Policies/DiscAttemptPolicy.php      # otorisasi peserta/admin
database/seeders/                  # data pengembangan
resources/views/                   # blade (public.* & admin.*)
tests/Feature/                     # suite Pest
```
