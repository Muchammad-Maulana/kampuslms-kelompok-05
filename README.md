# KampusLMS — LMS Kelompok 05

KampusLMS adalah aplikasi manajemen pembelajaran berbasis Laravel untuk tiga peran: admin, dosen, dan mahasiswa. Admin mengelola akun, mata kuliah, dan pendaftaran; dosen mengunggah materi, menerbitkan tugas, serta menilai pengumpulan; mahasiswa mengikuti mata kuliah, mengumpulkan tugas, memantau nilai, dan melihat papan peringkat.

Aplikasi production: [kampuslms-kelompok-05-production.up.railway.app](https://kampuslms-kelompok-05-production.up.railway.app/).

## Fitur Utama

- Autentikasi berbasis peran dengan throttle login dan halaman 403/404/419/500 yang aman.
- CRUD pengguna oleh admin, termasuk NIM/NIP opsional yang unik.
- CRUD mata kuliah, enrollment mahasiswa, materi (tautan/berkas privat), dan tugas.
- Pengumpulan tugas dengan validasi tipe/ukuran berkas, deteksi keterlambatan di server, dan penggantian berkas yang membersihkan file lama.
- Penilaian hanya oleh dosen pengampu; admin dapat melihat nilai tanpa dapat mengubahnya.
- Notifikasi tugas terbit dan nilai tersedia melalui queue database.
- Papan peringkat dan lencana berdasarkan pengumpulan tepat waktu.
- REST API v1 ber-Sanctum untuk course, material, dan assignment.
- Antarmuka responsif dengan Blade, Tailwind CSS 4, dan Vite.

## Teknologi

| Lapisan | Teknologi |
|---|---|
| Backend | Laravel 12, PHP 8.2+ (CI memakai PHP 8.3) |
| Frontend | Blade, Tailwind CSS 4, Vite 7 |
| Database | SQLite untuk pengembangan/test, MySQL untuk production |
| Autentikasi | Session untuk web, Laravel Sanctum untuk API |
| Queue | Database queue + worker terpisah |
| Pengujian | PHPUnit 11, Laravel feature tests, Pint |

## Struktur Singkat

```text
app/
  Events/ Listeners/ Notifications/   alur notifikasi queue
  Http/Controllers/                   controller web dan Api/
  Http/Requests/                      validasi form
  Models/ Policies/                   relasi dan otorisasi
  Support/                            helper label, format, cache dashboard
database/
  migrations/ factories/ seeders/
docs/                                 dokumentasi keamanan, API, deployment, performa
resources/views/                      layout, komponen, halaman per peran
routes/                               web.php dan api.php
tests/Feature/                        pengujian kontrak, otorisasi, dan UI
```

## Menjalankan Secara Lokal

Prasyarat: PHP 8.2+, Composer, Node.js 22+, dan SQLite/MySQL.

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build

php artisan serve
```

Untuk pengembangan dengan Vite, queue listener, dan log sekaligus:

```powershell
composer run dev
```

Buka `http://127.0.0.1:8000`. Queue notifikasi memerlukan worker; `composer run dev` sudah menjalankannya. Untuk menjalankan worker terpisah:

```powershell
php artisan queue:work
```

## Akun Demo

Seeder pengembangan membuat akun berikut (hanya tersedia setelah `--seed`):

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@kampuslms.test` | `password` |
| Dosen | `dosen@kampuslms.test` | `password` |
| Mahasiswa | `mahasiswa@kampuslms.test` | `password` |

Kredensial demo di atas hanya untuk lokal. Di Railway, isi `DEMO_ADMIN_PASSWORD`, `DEMO_LECTURER_PASSWORD`, dan `DEMO_STUDENT_PASSWORD`; pre-deploy menjalankan `demo:provision` sehingga akun demo dibuat otomatis dengan password tersebut. Detail ada di [docs/deployment.md](docs/deployment.md).

## Pengujian dan Kualitas Kode

```powershell
php artisan test
vendor\bin\pint.bat --test
npm run build
```

CI di `.github/workflows/ci.yml` menjalankan pemeriksaan file environment, instalasi dependency, build Vite, migrasi + seed, Pint, dan seluruh test pada setiap push/PR.

## Deployment

Panduan Railway, variabel environment, queue worker, volume berkas privat, dan checklist pasca-deploy tersedia di [docs/deployment.md](docs/deployment.md). Jangan menjalankan `migrate:fresh` atau seluruh `DatabaseSeeder` pada production; gunakan `demo:provision` untuk akun demo.

## Dokumentasi

- [docs/api.md](docs/api.md) — kontrak REST API v1 dan status response.
- [docs/keamanan.md](docs/keamanan.md) — tabel titik rawan IDOR dan test yang memverifikasinya.
- [docs/deployment.md](docs/deployment.md) — deployment Railway dan troubleshooting.
- [docs/performa.md](docs/performa.md) — strategi eager loading, index, pagination, dan cache.
- [docs/debugging.md](docs/debugging.md) — tiga bug nyata beserta bukti perbaikannya.
- [docs/learn.md](docs/learn.md) — panduan belajar dan latihan demo UTS.

## Anggota dan Kontribusi

Jumlah commit diambil dari `git shortlog -sne --all` (termasuk alias penulis). Angka ini hanya indikator aktivitas, bukan ukuran mutu kontribusi.

| Anggota | Peran utama | Commit tercatat |
|---|---|---:|
| [Linggar Pramudya (10241039)](https://github.com/Ling9ar) | Factory/seeder, UI course, throttle login, validasi, konfirmasi hapus | 30 |
| [Muhammad Daffa Naufarrel Putranada (10241045)](https://github.com/Azroef) | CRUD pengguna/mata kuliah, autentikasi, policy, authorization, halaman 403 | 25 |
| [Muchammad Maulana (10241043)](https://github.com/Muchammad-Maulana) | Papan peringkat, lencana, notifikasi queue, rekap nilai | 15 |
| [Melodiva Rosananda (10241041)](https://github.com/melodivarosa) | Route dan CRUD mata kuliah | 7 |

Sebagian commit lama memakai identitas bersama `Kelompok 5`, sehingga riwayat Git tidak dapat membagi seluruh pekerjaan lama secara pasti. Dokumentasi per minggu dan riwayat PR tetap menjadi bukti pendukung.
