# KampusLMS — LMS Kelompok 5 (A05)

KampusLMS adalah aplikasi Laravel untuk mengelola kegiatan belajar kampus:
mata kuliah, peserta, materi, tugas, pengumpulan, penilaian, notifikasi, rekap
nilai, peringkat, dan lencana ketepatan waktu. Antarmuka web menggunakan Blade;
API REST v1 terdokumentasi terpisah.

## Teknologi dan pengembangan lokal

- Laravel 12 dan PHP 8.2 atau lebih baru.
- Blade dan Vite untuk halaman serta aset web.
- SQLite sebagai konfigurasi awal lokal pada `.env.example`.
- MySQL dan Docker untuk deployment Railway.
- Laravel Sanctum untuk token API; queue database untuk pekerjaan notifikasi.

Persiapan setelah PHP/Composer dan Node.js/npm tersedia:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite | Out-Null }
php artisan migrate --seed
npm install
npm.cmd run build
```

`.env.example` sudah memilih SQLite. Jika `database\database.sqlite` sudah ada,
perintah `New-Item` tetap aman untuk file tersebut. Seeder lokal menghasilkan
data demonstrasi dan tidak boleh dijalankan sembarangan pada database
production. Untuk menjalankan aplikasi, gunakan dua terminal:

```powershell
php artisan serve
php artisan queue:work
```

Gunakan `composer run dev` jika ingin menjalankan proses development yang
disediakan proyek. Jalankan seluruh test dengan `php artisan test`.

## Dokumentasi proyek

- [API REST v1](docs/api.md)
- [Panduan deployment Railway dan batas verifikasi production](docs/deployment.md)
- [Dokumentasi debugging](docs/debugging.md)
- [Dokumentasi keamanan](docs/keamanan.md)
- [Laporan performa dan kolom pengukuran](docs/performa.md)
- [Materi dan hasil Minggu 14](docs/minggu-14/)
- [Materi Minggu 15](docs/minggu-15/)
- [Jawaban Checkpoint Minggu 15](docs/minggu-15/latihan-checkpoint-minggu-15.md)
- [Rencana integrasi end-to-end](docs/integrasi.md)

## Deployment

Aplikasi production tercatat di [KampusLMS Railway](https://kampuslms-kelompok-05-production.up.railway.app/).
Perubahan lokal yang belum di-push dan di-deploy tidak otomatis mengubah
production. Status bukti deploy, worker, storage persisten, serta verifikasi
alur production dicatat pada [panduan deployment](docs/deployment.md).

## Fitur A05: Papan Peringkat dan Lencana

Pada setiap mata kuliah, mahasiswa terdaftar dan dosen pengampu dapat melihat jumlah pengumpulan tepat waktu, persentase submission tepat waktu, peringkat, dan lencana mahasiswa. Peringkat memakai jumlah pengumpulan tepat waktu sebagai kriteria utama dan persentase sebagai pemecah nilai seri. Hanya tugas terbit yang sudah melewati batas waktu yang dihitung; nilai tugas tidak ditampilkan. Lencana diberikan pada 3, 5, dan 10 pengumpulan tepat waktu.

## Autentikasi

- Pengguna masuk melalui `/login` dan keluar melalui tombol **Keluar**.
- Tidak ada pendaftaran publik. Admin yang sudah masuk dapat membuat akun melalui **Pengguna > Tambah Pengguna** (`/admin/users/create`).
- Admin dapat mengatur ulang kata sandi dari halaman detail pengguna. Kata sandi baru harus dikonfirmasi dan minimal 8 karakter; token API pengguna tersebut juga dicabut.
- Lima percobaan login gagal untuk kombinasi email dan alamat IP yang sama akan memicu cooldown selama satu menit.

## Queue, notifikasi, dan rekap nilai

Queue aplikasi menggunakan koneksi database (`QUEUE_CONNECTION=database`). Jalankan migrasi untuk menyiapkan `jobs`, `failed_jobs`, dan `notifications`, lalu jalankan worker di terminal terpisah:

```bash
php artisan migrate
php artisan queue:work
```

Tanpa worker, notifikasi tugas baru dan nilai yang sudah diberikan tetap mengantre dan belum tersimpan di kotak notifikasi pengguna. Saat mengembangkan, `composer run dev` juga menjalankan queue listener. Periksa kegagalan dengan `php artisan queue:failed`, dan coba ulang job yang gagal menggunakan `php artisan queue:retry all`.

Lonceng notifikasi memperbarui jumlah yang belum dibaca setiap 30 detik. Halaman `/notifications` menampilkan notifikasi milik akun yang sedang masuk dan menyediakan aksi tandai dibaca. Rekap nilai tersedia di halaman detail course dosen dan menu **Rekap Nilai** mahasiswa.

## Anggota dan Kontribusi

Jumlah commit dihitung dari `git shortlog -sne --all` dengan menggabungkan
identitas alias yang cocok dengan anggota. Commit dengan author bersama
`Kelompok 5` tidak dialokasikan ke individu. Angka ini hanya indikator
aktivitas, bukan ukuran mutu kontribusi; jumlah dapat berubah saat riwayat Git
bertambah.

| Anggota | Peran utama | Commit tercatat |
|---|---|---:|
| [Linggar Pramudia (10241039)](https://github.com/Ling9ar) | Factory/seeder, UI course, throttle login, validasi, konfirmasi hapus | 28 |
| [Muhammad Daffa Naufarrel Putranada (10241045)](https://github.com/Azroef) | CRUD pengguna/mata kuliah, autentikasi, policy, authorization, halaman 403 | 25 |
| [Muchammad Maulana (10241043)](https://github.com/Muchammad-Maulana) | Papan peringkat, lencana, notifikasi queue, rekap nilai | 13 |
| [Melodiva Rosananda (10241041)](https://github.com/melodivarosa) | Route dan CRUD mata kuliah | 11 |

### Riwayat push dan integrasi

Pemeriksaan seluruh riwayat **Laravel CI** yang tersedia pada 3 Desember 2026
menemukan **61 workflow run** dengan actor `Muchammad-Maulana`: **48 run
`push` dengan 48 SHA commit unik** dan **13 run `pull_request`**. Rentang
riwayat yang diperiksa adalah 16 September–3 Desember 2026. Ini memperlihatkan
aktivitas push/integrasi Maulana jauh lebih banyak daripada potongan awal yang
sempat dicatat sebelumnya. Run `pull_request` dapat memakai SHA yang sama dengan
run `push`, jadi 13 run PR tidak ditambahkan sebagai commit.

Jumlah 48 di bagian ini mengukur commit yang didorong oleh akun Maulana menurut
actor GitHub Actions, **bukan** jumlah commit yang authored oleh Maulana.
Untuk atribusi penulis, lihat kolom **Commit tercatat** dan riwayat author Git.
[Buka riwayat workflow Laravel CI](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/actions).

#### Riwayat commit yang tercatat atas author Maulana

Berikut seluruh 13 commit yang ditemukan dengan alias author Git Maulana pada
ref yang tersedia. Daftar ini mencakup commit merge; merge menunjukkan
integrasi perubahan, bukan berarti seluruh perubahan di dalamnya ditulis oleh
Maulana.

**`Muchammad Maulana <10241043@student.itk.ac.id>` / `Muchammad-Maulana <10241043@student.itk.ac.id>`**

- [f81d17e](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/f81d17e) — Merge pull request #12 from Azroef/ci-milestone-m1
- [ac8082a](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/ac8082a) — Merge pull request #11 from Azroef/ci-milestone-m1
- [2ed8678](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/2ed8678) — Merge pull request #10 from Azroef/ci-milestone-m1
- [6e7bacd](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/6e7bacd) — Merge pull request #9 from Azroef/ci-milestone-m1
- [05dfafa](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/05dfafa) — Merge pull request #8 from Azroef/ci-milestone-m1
- [e03baee](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/e03baee) — Merge pull request #7 from Azroef/ci-milestone-m1
- [a652b20](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/a652b20) — Merge pull request #6 from Azroef/Daffa
- [a478637](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/a478637) — Resolve merge conflict - keep minggu-01 folder structure
- [2394298](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/2394298) — Reorganisasi struktur docs/ - Buat folder minggu-01 sampai minggu-04
- [29e86db](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/29e86db) — Update project structure dan menambahkan komponen/view baru
- [178a990](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/178a990) — Merge branch main
- [c5b2582](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/c5b2582) — Tugas minggu 1 - Muchammad Maulana

**`Muchammad Maulana <maulana@example.com>`**

- [6b65e29](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/6b65e29) — Refactor: Fix duplikat routes dan standardize parameter naming

#### 48 commit SHA unik pada push oleh Maulana

Daftar kronologis berdasarkan run `push` GitHub Actions. Judul menunjukkan
perubahan yang didorong; beberapa commit memiliki author Git `Kelompok 5`,
sehingga daftar ini tidak mengklaim Maulana menulis sendiri seluruh diff.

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
