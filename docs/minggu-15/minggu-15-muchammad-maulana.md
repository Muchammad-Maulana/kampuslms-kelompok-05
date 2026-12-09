# Minggu 15 — Integrasi Proyek dan Perapian Akhir

## Identitas

- Nama: Muchammad Maulana
- NIM: 10241043
- Kelompok: A05
- Proyek: KampusLMS — Laravel 12

## Tujuan

Minggu 15 berfokus pada kesiapan proyek sebagai satu aplikasi yang koheren:
alur lintas-role, tampilan kosong dan error, konsistensi konfigurasi, cleanup,
dokumentasi, serta persiapan demonstrasi. Perubahan yang dilakukan di sini
merapikan perilaku yang sudah ada; bukan menambah modul akademik baru.

## Perapian yang dikerjakan

- Menjadikan timezone aplikasi dapat dikonfigurasi melalui `APP_TIMEZONE` dan
  memakai `Asia/Jakarta` sebagai default, sesuai konteks penggunaan tanggal
  lokal. Nilai environment ditambahkan ke `.env.example`.
- Menghapus route `/error` yang hanya memaksa 404 dan tidak dipakai aplikasi.
- Menyediakan halaman 403, 404, 419, dan 500 berbahasa Indonesia dengan layout
  mandiri. Halaman error tidak bergantung pada build Vite sehingga tetap bisa
  ditampilkan saat aset aplikasi mengalami masalah; pesan 500 tidak
  membocorkan detail exception.
- Memperjelas empty state daftar mata kuliah dan materi, termasuk membedakan
  daftar kosong dari hasil filter yang tidak ditemukan dan memberi langkah
  berikutnya bila relevan.
- Memperbarui README dan dokumentasi API agar tidak menyebut Livewire sebagai
  dependency/fitur yang tidak ada serta membedakan fitur web dari kontrak API.
- Menulis rencana integrasi yang secara eksplisit membedakan checklist target,
  test otomatis, dan bukti yang belum tersedia.

## Verifikasi lokal

Test terfokus untuk empty/error state dan pemeriksaan format yang sudah
dijalankan:

```text
php artisan test tests\Feature\WeekFifteenPolishTest.php
7 passed (22 assertions)

php artisan test
101 passed (510 assertions)

npm.cmd run build
lulus

vendor\bin\pint --test routes\web.php tests\Feature\WeekFifteenPolishTest.php
lulus
```

Test baru meliputi empty state mahasiswa, aksi tambah untuk admin, empty state
tugas dan materi, halaman 404 dan 403 melalui request Laravel, serta render
view 419 dan 500. Test 419/500 saat ini memeriksa kemampuan view dirender; tidak
mengklaim bahwa request exception nyata untuk kedua status itu sudah diuji
end-to-end.

`php artisan route:list --except-vendor` menampilkan 106 route setelah route
`/error` dihapus. `git diff --check` tidak menemukan whitespace error.

Pemeriksaan `vendor\bin\pint --test` untuk seluruh repository **gagal** karena
melaporkan formatting pada banyak file yang tidak diubah dalam pekerjaan ini.
Pemeriksaan Pint yang dibatasi ke dua file PHP yang disentuh lulus; file lain
tidak diformat massal agar perubahan Minggu 15 tetap terfokus.

## Integrasi dan deployment

Skenario lintas-role target memuat 20 mahasiswa: 15 mengumpulkan tepat waktu, 3
terlambat, dan 2 tidak mengumpulkan; dosen menilai 18 submission, mahasiswa
memeriksa nilai/notifikasi, lalu admin memeriksa statistik. Skenario ini
terdokumentasi di [rencana integrasi](../integrasi.md), tetapi **belum dijalankan
sebagai satu alur penuh**.

Pekerjaan ini tidak membuat atau mengubah data production dan tidak mengklaim
bahwa perubahan lokal sudah di-deploy. Status domain, worker queue, volume file,
serta verifikasi production harus mengikuti bukti terbaru di
[panduan deployment](../deployment.md). Pengukuran performa juga tidak
direka-reka; lihat kolom yang belum diisi di [laporan performa](../performa.md).

## Bukti CI dan Git

CI untuk commit Minggu 15 adalah run **Laravel CI #64**, commit
`c897f7b5e6117d7505797f4cd249216e2aea9911` pada branch `ci-milestone-m1`,
berstatus berhasil pada 2 Desember 2026:
[buka run CI](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/actions/runs/46882575512).
Job `laravel-tests` berhasil menyelesaikan build aset, `migrate:fresh --seed`,
`migrate:refresh`, dan seluruh test CI. Suite lokal untuk perubahan tersebut
juga lulus 101 test (510 assertions).

README merangkum peran utama anggota dan jumlah commit yang dihitung dengan
menggabungkan alias nama/email yang cocok pada `git shortlog -sne --all`.
Commit ber-author bersama `Kelompok 5` tidak dialokasikan ke individu. Angka
tersebut hanya indikator aktivitas, bukan ukuran mutu atau porsi kontribusi;
peran fitur tetap perlu dicocokkan dengan riwayat commit/diff dan dikonfirmasi
jika atribusinya tidak jelas.

Aktivitas integrasi dicatat terpisah dari author commit. Pemeriksaan seluruh
riwayat `Laravel CI` yang tersedia pada 3 Desember 2026 menemukan 61 run dengan
actor Muchammad Maulana: 48 run `push` dengan SHA commit unik dan 13 run
`pull_request`, selama 16 September–3 Desember 2026. Ini menunjukkan aktivitas
push/integrasi yang luas, tetapi bukan jumlah commit authored; run PR dapat
menggunakan SHA yang sama seperti run push. Daftar hash push ada di README.

## Catatan kualitas dan batas bukti

- Test otomatis yang lulus membuktikan kasus yang assertion-nya diperiksa;
  test tersebut bukan bukti otomatis untuk seluruh deployment.
- Route yang tersedia tidak membuktikan worker aktif, volume persisten terpasang,
  atau akun demo production aman digunakan.
- Tidak ada pengukuran lintas perangkat baru yang dicatat dalam pekerjaan ini.
- Pembagian kontribusi Minggu 15 tidak ditentukan dari commit bersama atau
  dugaan; lihat catatan historis pada README.

## Refleksi untuk presentasi

Lengkapi dari pengalaman dan bukti pribadi, bukan dengan jawaban yang
direka:

1. Bagian integrasi mana yang paling sulit direproduksi, dan bukti apa yang
   mempersempit penyebabnya?
2. Empty state atau error state mana yang paling membantu pengguna? Tunjukkan
   halaman dan test yang mendukungnya.
3. Apa yang belum berhasil diverifikasi di staging/production, dan langkah
   aman apa yang diperlukan sebelum mengklaimnya sudah berfungsi?
