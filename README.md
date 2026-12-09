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

Jumlah **author commit** diambil dari `git shortlog -sne --all` dengan alias penulis yang cocok digabungkan. Kolom push dihitung terpisah dari event `push` GitHub Actions berdasarkan akun actor dan SHA unik. Angka keduanya menunjukkan aktivitas yang berbeda, bukan ukuran mutu kontribusi.

| Anggota | Peran dan area kerja utama | Author commit (shortlog) | Commit unik yang dipush (Actions) |
|---|---|---:|---:|
| [Muchammad Maulana (10241043)](https://github.com/Muchammad-Maulana) | Integrasi build Minggu 3–15, CI dan deployment Railway, papan peringkat/lencana, notifikasi queue/rekap nilai, perbaikan UX pengumpulan tugas, dokumentasi checkpoint | **15** | **49** |
| [Linggar Pramudya (10241039)](https://github.com/Ling9ar) | Factory/seeder, UI course, throttle login, validasi, konfirmasi hapus | 30 | 11 |
| [Muhammad Daffa Naufarrel Putranada (10241045)](https://github.com/Azroef) | CRUD pengguna/mata kuliah, autentikasi, policy, authorization, halaman 403 | 25 | 4 |
| [Melodiva Rosananda (10241041)](https://github.com/melodivarosa) | Route dan CRUD mata kuliah | 7 | — |

**Cara membaca angka:** `15` adalah commit dengan author Git Maulana pada riwayat `main` (termasuk commit merge); `49` adalah SHA unik yang didorong oleh akun Maulana dan tercatat pada event `push` GitHub Actions. Jadi Maulana memimpin pada metrik **push commit** yang terlihat, sementara author commit tetap ditampilkan terpisah. Event PR tidak ditambahkan lagi sebagai commit karena dapat merujuk SHA yang sama. Tanda `—` berarti tidak ada run `push` yang ditemukan untuk akun tersebut pada snapshot Actions ini, bukan bukti bahwa orang itu tidak berkontribusi.

Snapshot Actions diambil sampai run **#77**, pada 9 Desember 2026, untuk periode 16 September–9 Desember 2026. Dalam snapshot itu terdapat 49 SHA push unik oleh Maulana, 11 oleh Ling9ar, dan 4 oleh Azroef. Commit ber-author `Kelompok 5` tetap tidak boleh diklaim sebagai authored oleh individu hanya berdasarkan siapa yang melakukan push.

#### Riwayat 49 commit unik yang dipush oleh Maulana

Tautan di bawah membuka commit masing-masing. Daftar berurutan menurut run push GitHub Actions; push/publisher menunjukkan akun yang mendorong perubahan, bukan selalu penulis seluruh diff.

1. [e92de3b](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/e92de3b) — ci: add Laravel CI for milestone m1
2. [f330288](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/f330288) — docs: add week 3 break fix notes
3. [cc05abe](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/cc05abe) — feat: complete week 3 CRUD features
4. [29f62b7](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/29f62b7) — feat: align week 4 build with project contract
5. [3c73257](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/3c73257) — feat: complete week 5 role-based access
6. [f83da4a](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/f83da4a) — docs: add week 5 build notes
7. [fbb19d2](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/fbb19d2) — feat: complete week 5 role dashboards
8. [0985a41](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/0985a41) — merge: integrate main with week 5 build
9. [e03baee](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/e03baee) — Merge pull request #7 from Azroef/ci-milestone-m1
10. [d650dd4](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/d650dd4) — feat: complete week 6 REST API
11. [ffb1347](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/ffb1347) — docs: add week 6 read break fix guide
12. [05dfafa](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/05dfafa) — Merge pull request #8 from Azroef/ci-milestone-m1
13. [f9d26d6](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/f9d26d6) — feat: complete week 7 material and assignment build
14. [21d8237](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/21d8237) — fix: make Week 7 authz demo self-cleaning
15. [256cc95](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/256cc95) — fix: add environment example for CI
16. [c48bd42](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/c48bd42) — fix: build vite assets in CI
17. [6e7bacd](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/6e7bacd) — Merge pull request #9 from Azroef/ci-milestone-m1
18. [e80c9fe](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/e80c9fe) — feat: complete week 7 features and submission workflow
19. [2ed8678](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/2ed8678) — Merge pull request #10 from Azroef/ci-milestone-m1
20. [34f638a](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/34f638a) — docs: expand week 9 checkpoint answers
21. [41b971f](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/41b971f) — feat: complete week nine file handling and docs
22. [0416aa3](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/0416aa3) — docs: add week 7 auth and authorization notes
23. [ac8082a](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/ac8082a) — Merge pull request #11 from Azroef/ci-milestone-m1
24. [e80ad73](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/e80ad73) — feat: add week ten queued notifications and grade reports
25. [f81d17e](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/f81d17e) — Merge pull request #12 from Azroef/ci-milestone-m1
26. [b14d0f4](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/b14d0f4) — feat: optimize week eleven performance
27. [fc58a4b](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/fc58a4b) — docs: expand week eleven implementation guide
28. [b5f7c53](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/b5f7c53) — feat: add Railway deployment support
29. [8ebf067](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/8ebf067) — Merge pull request #13 from Azroef/ci-milestone-m1
30. [1b24ed7](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/1b24ed7) — fix: disable conflicting Apache MPM modules
31. [27741ad](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/27741ad) — fix: verify Apache uses a single MPM
32. [4f6c566](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/4f6c566) — fix: enforce Apache MPM at startup
33. [4125669](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/4125669) — fix: trust Railway forwarded HTTPS headers
34. [70897f4](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/70897f4) — fix: run database migrations before Railway deploys
35. [226bf7f](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/226bf7f) — docs: record verified Railway deployment status
36. [d2184c2](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/d2184c2) — feat: add A05 course leaderboard and week 13 workflow
37. [5d9cdf6](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/5d9cdf6) — Merge pull request #14 from Muchammad-Maulana/ci-milestone-m1
38. [0247929](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/0247929) — docs: update week 13 progress
39. [cb3280d](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/cb3280d) — fix: redirect logout to login and add week 14 testing docs
40. [b118973](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/b118973) — feat: add safe demo course content seeder
41. [af356ac](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/af356ac) — fix: improve submission upload feedback and limits
42. [7f30399](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/7f30399) — feat: improve assignment list and submission status UI
43. [c897f7b](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/c897f7b) — docs: complete week 15 integration polish
44. [ae67f45](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/ae67f45) — docs: expand week 15 checkpoint walkthrough
45. [dfe9123](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/dfe9123) — docs: align contributor notes with git history
46. [2c88b70](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/2c88b70) — docs: update contributor summary from shortlog
47. [208b771](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/208b771) — docs: record GitHub Actions integration activity
48. [6fb5b36](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/6fb5b36) — docs: add Maulana commit and push history
49. [85ff5b4](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/85ff5b4) — docs: expand Maulana push history from Actions

Riwayat ini merupakan snapshot sampai commit `85ff5b4` (Actions run #77), sebelum pembaruan README ini dipush ke `main`. Push baru akan menambah SHA dan perlu dihitung pada snapshot berikutnya.
