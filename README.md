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

## Kontribusi yang dapat ditelusuri di riwayat Git

Tabel ini berisi **contoh commit yang bisa diperiksa**, bukan pembagian eksklusif
seluruh fitur atau ukuran usaha per anggota. Beberapa perubahan lanjutan
digabungkan atau dicatat atas author bersama `Kelompok 5`.

| Anggota | Identitas author yang terlihat di Git | Contoh bukti commit |
|---|---|---|
| [Muchammad Maulana (10241043)](https://github.com/Muchammad-Maulana) | `Muchammad-Maulana <10241043@student.itk.ac.id>`, `Muchammad Maulana <10241043@student.itk.ac.id>`, dan `Muchammad Maulana <maulana@example.com>` | [29e86db — struktur project dan komponen/view](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/29e86db), [2394298 — struktur folder dokumentasi](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/2394298) |
| [Linggar Pramudia (10241039)](https://github.com/Ling9ar) | `Ling9ar <linggar.pramudya001@gmail.com>`, `Linggar Pramudya <linggar.pramudya001@gmail.com>`, dan `Linggar Pramudya <linggar@example.com>` | [52bf811 — factory dan seeder](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/52bf811), [5f1d84b — akun demo untuk login](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/5f1d84b), [9c172b1 — throttle dan validasi login](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/9c172b1) |
| [Melodiva Rosananda (10241041)](https://github.com/melodivarosa) | `hanyouji-san <melodivarosa@gmail.com>` | [9fe49a9 — CRUD mata kuliah](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/9fe49a9), [ecc6b44 — route materi dan tugas](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/ecc6b44) |
| [Muhammad Daffa Naufarrel Putranada (10241045)](https://github.com/Azroef) | Email `daffanaufarrel@gmail.com` muncul dengan nama author `unknown`, `Muhammad Daffa Naufarrel P`, `Muhammad-Daffa-Naufarrel-P`, dan `Azroef`; nama `unknown` sendiri bukan identitas yang terverifikasi | [989dbd5 — CRUD pengguna](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/989dbd5), [f1ded0d — route model binding](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/f1ded0d), [730a2f0 — Policy dan query scope](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/730a2f0) |

### Cara membaca bukti author

Jalankan dari root repository:

```powershell
git shortlog -sne --all
git log --all --format="%h %an <%ae> %s" -- app/Http/Controllers/CourseController.php
git show -s --format="%h %an <%ae> %s" 9fe49a9
```

`git shortlog` mengelompokkan berdasarkan pasangan **nama author + email**.
Karena itu satu orang dapat muncul pada beberapa baris alias. `Kelompok 5`
adalah author bersama dan commit-commitnya tidak boleh dibagi rata atau
diatribusikan ke anggota tertentu tanpa bukti tambahan. Contoh commit di tabel
menunjukkan jejak yang dapat ditelusuri, tetapi tidak membuktikan bahwa anggota
tersebut menulis seluruh versi file saat ini. Untuk mengklaim kepemilikan fitur
secara spesifik, cocokkan commit/PR dengan diff dan konfirmasi anggota terkait.