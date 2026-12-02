# Jawaban Checkpoint Minggu 15

Dokumen ini menjawab **enam butir 15.4** sesuai teks materi. Jawaban
membedakan hasil yang sudah dibuktikan dari pekerjaan yang belum dilakukan;
test lokal, CI pada commit lama, dan alur production bukan bukti yang saling
menggantikan.

## 1. Jalankan alur penuh dari nol di server produksi tanpa terhenti

### Jawaban dan status

**Belum dijalankan di production.** Saya tidak akan membuat course, enrollment,
submission, nilai, atau notifikasi palsu di server live tanpa persetujuan
pengelola, akun uji yang disetujui, rencana pemulihan/cleanup, dan kepastian
bahwa data pengguna sungguhan tidak terdampak. Tindakan tersebut dapat
mengubah data permanen atau mengirim notifikasi ke pengguna nyata.

Test lokal yang hijau tidak membuktikan server production sudah menjalankan
alur tersebut tanpa terhenti. Bukti yang ada saat ini adalah:

- suite Laravel lokal: **101 test lulus, 510 assertions**;
- alur 20 mahasiswa lintas-role: **belum diverifikasi end-to-end**;
- alur penuh production: **belum dijalankan**.

### Cara membuktikan dengan aman

1. Minta izin tertulis dan sepakati waktu, akun uji, data yang boleh dibuat,
   siapa yang dapat menerima notifikasi, serta cara menghapus data uji.
2. Utamakan staging yang konfigurasi dan versinya setara production. Jika
   penguji mewajibkan production, buat backup dan rencana rollback bersama
   pemilik sistem sebelum mulai.
3. Jalankan alur di [rencana integrasi](../integrasi.md): admin membuat course
   dan enrollment 20 akun sintetis; dosen menerbitkan materi/tugas; 15 mahasiswa
   mengumpulkan tepat waktu, 3 terlambat, 2 tidak mengumpulkan; dosen menilai 18
   submission; mahasiswa memeriksa nilai/notifikasi; admin memeriksa ringkasan.
4. Catat setiap tahap, hasil queue, dan jumlah data; jangan menyimpan password,
   token, atau data pribadi di bukti.
5. Bersihkan hanya data uji yang telah disetujui, lalu pastikan data utama tetap
   utuh.

**Bukti klik:** [rencana integrasi dan checklist](../integrasi.md) ·
[status deployment](../deployment.md) ·
[test suite lokal](../../tests/Feature/WeekFifteenPolishTest.php)

## 2. Tunjukkan satu halaman dalam kondisi nol data. Apakah jelas bagi pengguna?

### Jawaban

Daftar mata kuliah adalah contoh yang bisa ditunjukkan dalam database test yang
kosong:

- mahasiswa melihat “Belum ada mata kuliah” dan penjelasan bahwa course yang
  tersedia akan muncul di akunnya;
- admin melihat keterangan dan tombol **Tambah mata kuliah**;
- jika pencarian/filter tidak cocok, halaman menyebut hasil tidak ditemukan
  serta menawarkan **Hapus filter**.

Untuk materi, dosen pengampu mendapat tombol **Tambah materi**, sedangkan
mahasiswa mendapat penjelasan bahwa materi akan muncul setelah tersedia.
Tombol pembuatan hanya tampil jika Policy mengizinkan pengguna.

Secara isi, state tersebut memberi tahu pengguna **apa yang kosong** dan
**langkah berikutnya**. Test otomatis membuktikan teks dan aksi hadir; apakah
tampilan terasa jelas bagi pengguna sebenarnya masih perlu dikonfirmasi melalui
review langsung, bukan diasumsikan hanya dari assertion.

Jalankan:

```powershell
php artisan test tests\Feature\WeekFifteenPolishTest.php
```

Test terkait: `test_empty_course_list_explains_what_the_student_should_expect`,
`test_admin_empty_course_list_offers_a_create_action`, dan
`test_empty_material_list_offers_an_action_to_the_course_lecturer`.

**Bukti klik:** [tampilan daftar course](../../resources/views/courses/index.blade.php) ·
[tampilan daftar materi](../../resources/views/materials/index.blade.php) ·
[test empty/error state](../../tests/Feature/WeekFifteenPolishTest.php)

## 3. Buka aplikasi dari HP. Ada yang rusak?

### Jawaban dan status

**Belum diuji dari perangkat HP fisik**, sehingga saya tidak dapat mengatakan
“tidak ada yang rusak”. CSS pada halaman error dibuat responsif dan viewport
mobile tercantum, tetapi itu hanya pemeriksaan implementasi—bukan hasil uji pada
perangkat nyata.

Saat pengujian dilakukan, catat model/ukuran perangkat, OS, browser, tanggal,
dan halaman yang diperiksa. Cek minimal:

- login, dashboard, daftar course, tugas, unggah tugas, notifikasi, dan rekap;
- teks tidak terpotong, tabel/kartu dapat dibaca, tombol tidak bertumpuk;
- aksi unggah/submit dapat dipakai dengan sentuhan dan keyboard;
- halaman 403/404/419/500 tetap terbaca pada lebar layar sempit.

Simpan screenshot yang tidak mengandung data sensitif. Emulasi viewport di
desktop berguna untuk menemukan masalah awal, tetapi jangan dilaporkan sebagai
uji HP fisik.

**Bukti klik:** [halaman error responsif](../../resources/views/components/error-page.blade.php) ·
[panduan pengujian dan batas bukti](panduan-pemahaman-minggu-15.md)

## 4. Jelaskan satu fitur yang bukan Anda yang menulisnya

### Contoh jawaban yang dapat dibuktikan

Contoh yang dapat dijelaskan tanpa mengarang atribusi anggota adalah trait
`RefreshDatabase` dari Laravel, yaitu fasilitas framework yang **bukan saya
implementasikan sendiri**. Trait tersebut dipakai oleh
[WeekFifteenPolishTest](../../tests/Feature/WeekFifteenPolishTest.php):

```php
use Illuminate\Foundation\Testing\RefreshDatabase;

class WeekFifteenPolishTest extends TestCase
{
    use RefreshDatabase;
}
```

Trait ini menyiapkan kondisi database test yang bersih sehingga data yang
dibuat satu test tidak mencemari test berikutnya. Dengan demikian setiap test
dapat membuat akun/course yang diperlukan sendiri. Ini adalah fitur bawaan
Laravel yang digunakan proyek, bukan kode framework yang ditulis untuk
KampusLMS.

Jika pertanyaannya secara khusus meminta fitur aplikasi yang ditulis anggota
kelompok lain, saya belum dapat menetapkan nama penulisnya hanya dari shortlog:
sebagian besar commit memakai author bersama. Untuk menjawab itu dengan benar,
pilih fitur yang memiliki pull request atau catatan tugas dengan atribusi yang
bisa diverifikasi, atau minta konfirmasi langsung dari anggota terkait.

**Bukti klik:** [test yang memakai trait](../../tests/Feature/WeekFifteenPolishTest.php) ·
[catatan `git shortlog` di README](../../README.md)

## 5. Tunjukkan bahwa tabel pembagian di README cocok dengan `git shortlog`

### Jawaban dan status

README sekarang memuat snapshot keluaran persis dari:

```powershell
git shortlog -sne --all
```

Jalankan perintah itu pada repository dan cocokkan nama/email author serta
jumlahnya dengan tabel **Snapshot identitas author Git** di
[README](../../README.md). Snapshot saat dicatat menunjukkan 261 commit dengan
author `Kelompok 5 <kelompok5@example.com>`, lalu identitas author lain yang
jumlahnya tercantum satu per satu.

Namun, **tabel roster/pembagian individu tidak bisa dibuktikan cocok satu-ke-
satu** dengan shortlog saat ini. Alasannya:

- 261 commit memakai author bersama `Kelompok 5`;
- satu orang dapat muncul dengan beberapa nama/email;
- shortlog menunjukkan author commit, bukan rincian fitur atau usaha setiap
  anggota.

Jadi bukti yang jujur adalah: tabel snapshot identitas di README cocok dengan
keluaran shortlog; klaim pembagian kerja per anggota tetap belum terverifikasi.
Jangan menyatukan alias atau membagi commit author kelompok sebagai kontribusi
individu tanpa bukti tambahan.

**Bukti klik:** [README dan tabel snapshot](../../README.md) ·
[panduan `git shortlog`](https://git-scm.com/docs/git-shortlog)

## 6. Seluruh test hijau? Tunjukkan keluaran CI terakhir

### Jawaban

Untuk perubahan lokal saat laporan dibuat, perintah:

```powershell
php artisan test
```

menghasilkan **101 passed (510 assertions)**.

CI terakhir yang dapat diverifikasi pada branch `ci-milestone-m1` adalah
**Laravel CI #62**, commit `7f303992f55fd8547b2abfaba5ef5f2ba1850b22`,
tanggal 25 November 2026. Run dan job berstatus **success**. Langkah yang
tercatat berhasil meliputi build aset, `migrate:fresh --seed`,
`migrate:refresh`, dan `Run tests`.

Penting: CI tersebut menguji commit `7f30399` yang sudah di-push **sebelum**
perubahan Minggu 15 ini. Karena perubahan ini masih lokal, CI hijau itu tidak
membuktikan perubahan terbaru sudah lolos CI. Setelah commit/push sesuai proses
kelompok, buka run baru dan pastikan commit SHA-nya sesuai sebelum menyebut
semua test/CI hijau untuk versi tersebut.

**Bukti klik:** [GitHub Actions — Laravel CI #62](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/actions/runs/45603103968) ·
[job `laravel-tests`](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/actions/runs/45603103968/job/139166836367) ·
[laporan hasil test lokal](minggu-15-muchammad-maulana.md)
