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

## Catatan kontribusi historis

Tabel berikut adalah catatan status Minggu 13, bukan pembagian kerja Minggu 15.
Identitas commit bersama membatasi kemampuan untuk mengatribusikan seluruh
pekerjaan historis. Kontribusi Minggu 15 tidak dirinci per anggota tanpa bukti
yang dapat diverifikasi.

| Anggota | Peran/status pada Minggu 13 |
|---|---|
| [Muchammad Maulana (10241043)](https://github.com/Muchammad-Maulana) | Anggota aktif A05; saat ini mengerjakan fitur papan peringkat dan lencana ketepatan waktu secara solo, serta tugas Minggu 13. |
| [Linggar Pramudia (10241039)](https://github.com/Ling9ar) | Kontributor historis; tidak aktif pada pengerjaan Minggu 13. |
| [Melodiva Rosananda (10241041)](https://github.com/melodivarosa) | Kontributor historis; tidak aktif pada pengerjaan Minggu 13. |
| [Muhammad Daffa Naufarrel Putranada (10241045)](https://github.com/Azroef) | Kontributor historis; tidak aktif pada pengerjaan Minggu 13. |

Snapshot identitas author persis seperti yang dikeluarkan Git:

```text
git shortlog -sne --all
```

Snapshot berikut diambil pada 2 Desember 2026 saat branch `ci-milestone-m1`
berada di commit `c897f7b`, dengan `git shortlog -sne --all`. Snapshot ini
adalah jumlah commit per identitas author Git pada saat pencatatan, bukan
jumlah kontribusi personal; commit/ref yang dibuat sesudahnya akan mengubah
hasil command saat dijalankan kembali.

| Jumlah | Identitas author Git |
|---:|---|
| 276 | `Kelompok 5 <kelompok5@example.com>` |
| 18 | `unknown <daffanaufarrel@gmail.com>` |
| 14 | `Ling9ar <linggar.pramudya001@gmail.com>` |
| 11 | `hanyouji-san <melodivarosa@gmail.com>` |
| 9 | `Linggar Pramudya <linggar@example.com>` |
| 7 | `Muchammad Maulana <10241043@student.itk.ac.id>` |
| 5 | `Linggar Pramudya <linggar.pramudya001@gmail.com>` |
| 5 | `Muchammad-Maulana <10241043@student.itk.ac.id>` |
| 5 | `Muhammad Daffa Naufarrel P <daffanaufarrel@gmail.com>` |
| 1 | `Azroef <daffanaufarrel@gmail.com>` |
| 1 | `Muchammad Maulana <maulana@example.com>` |
| 1 | `Muhammad-Daffa-Naufarrel-P <daffanaufarrel@gmail.com>` |

Angka di atas adalah jumlah commit per **identitas Git**, bukan ukuran usaha
atau bukti pembagian tugas. Banyak commit memakai author bersama `Kelompok 5`;
beberapa orang juga memiliki lebih dari satu nama/email. Karena itu tabel roster
di atas tidak dapat dipasangkan satu-ke-satu dengan shortlog tanpa bukti
tambahan seperti pull request, catatan tugas, atau konfirmasi anggota. Perbarui
snapshot setelah ada commit atau ref baru sebelum menjadikannya bukti terkini.