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

### Aktivitas push dan integrasi

Pada potongan daftar **Laravel CI** yang ditinjau (24 entri yang dibagikan),
akun Muchammad Maulana tercatat sebagai actor pada 18 entri: 14 entri commit
push dan 4 event PR (`opened`/`synchronize`). Ini menunjukkan aktivitas push
dan integrasi yang tinggi pada daftar tersebut. Angka ini berbeda dari kolom
commit di atas: GitHub Actions mencatat actor/pusher, event PR dapat berulang,
dan keduanya tidak membuktikan author setiap perubahan. [Lihat workflow
Laravel CI](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/actions).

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

#### Commit yang dipush oleh Maulana menurut GitHub Actions

Hash berikut muncul pada entri Actions yang menunjukkan Muchammad Maulana
sebagai pusher. Metadata author Git-nya sebagian besar adalah `Kelompok 5`,
jadi daftar ini mencatat aktivitas push/integrasi, bukan klaim bahwa Maulana
menulis sendiri seluruh perubahan.

- [21d8237](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/21d8237) — fix: make Week 7 authz demo self-cleaning
- [f9d26d6](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/f9d26d6) — feat: complete week 7 material and assignment build
- [05dfafa](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/05dfafa) — Merge pull request #8 from Azroef/ci-milestone-m1
- [ffb1347](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/ffb1347) — docs: add week 6 read break fix guide
- [d650dd4](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/d650dd4) — feat: complete week 6 REST API
- [e03baee](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/e03baee) — Merge pull request #7 from Azroef/ci-milestone-m1
- [0985a41](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/0985a41) — merge: integrate main with week 5 build
- [fbb19d2](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/fbb19d2) — feat: complete week 5 role dashboards
- [f83da4a](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/f83da4a) — docs: add week 5 build notes
- [3c73257](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/3c73257) — feat: complete week 5 role-based access
- [29f62b7](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/29f62b7) — feat: align week 4 build with project contract
- [cc05abe](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/cc05abe) — feat: complete week 3 CRUD features
- [f330288](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/f330288) — docs: add week 3 break fix notes
- [e92de3b](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/e92de3b) — ci: add Laravel CI for milestone m1
