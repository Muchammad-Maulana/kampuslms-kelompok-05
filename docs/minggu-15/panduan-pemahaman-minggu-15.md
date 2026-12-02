# Panduan Memahami Minggu 15

Panduan ini menjelaskan tujuan perapian akhir, cara memahami perubahan pada
KampusLMS, cara menjalankan verifikasi, dan batas yang perlu disebutkan saat
presentasi. Baca bersama [laporan Minggu 15](minggu-15-muchammad-maulana.md)
dan [rencana integrasi](../integrasi.md).
Untuk latihan enam butir checkpoint, lanjutkan ke
[Jawaban Checkpoint Minggu 15](latihan-checkpoint-minggu-15.md).

## 1. Apa arti integrasi proyek?

Integrasi bukan hanya memastikan setiap halaman dapat dibuka. Kita perlu
memastikan data mengalir dengan benar di antara role dan komponen:

```text
admin menyiapkan course dan enrollment
  -> dosen menambahkan materi dan tugas
  -> mahasiswa menerima tugas dan mengumpulkan
  -> dosen menilai
  -> mahasiswa melihat nilai/notifikasi
  -> admin memeriksa ringkasan
```

Setiap tahap memiliki batas akses. Contohnya, dosen hanya mengelola course yang
diampu, mahasiswa hanya melihat data yang menjadi haknya, dan unduhan file harus
dilindungi server—bukan sekadar disembunyikan dari tampilan.

Skenario Minggu 15 menargetkan **20 peserta** dengan hasil berbeda: 15 tepat
waktu, 3 terlambat, dan 2 tidak mengumpulkan. Kelompok ini menguji lebih banyak
daripada jalur sukses: status terlambat, peserta yang tidak membuat submission,
notifikasi, penilaian, dan hak akses lintas-role ikut diperiksa.

## 2. Integrasi test bukan integrasi production

Ada beberapa tingkat bukti yang jangan dicampur:

1. **Unit test** menguji fungsi kecil secara terisolasi.
2. **Feature test** mengirim request melalui route dan middleware Laravel,
   biasanya memakai database yang di-refresh dan fake untuk storage/queue.
3. **Skenario end-to-end** menjalankan urutan fitur lintas akun/role dari awal
   sampai hasil akhir.
4. **Verifikasi production** memeriksa konfigurasi dan service live, seperti
   queue worker, database, domain HTTPS, dan volume file.

Keberhasilan satu tingkat tidak otomatis membuktikan tingkat berikutnya.
Sebagai contoh, `Notification::fake()` membuktikan aplikasi meminta notifikasi
dikirim dalam kondisi test; ia tidak membuktikan worker Railway sedang hidup.

Untuk praktik yang aman, jalankan skenario integrasi di database lokal yang
boleh di-reset atau staging dengan data sintetis. Jangan membuat pengguna,
submission, atau nilai palsu pada production tanpa izin dan rencana cleanup.

## 3. Empty state: keadaan kosong harus menjelaskan tindakan

Empty state muncul ketika koleksi sah untuk ditampilkan memang kosong. Halaman
yang hanya menampilkan tabel kosong membuat pengguna mengira aplikasi gagal.
Pesan yang baik menjawab:

- apa yang kosong;
- apakah filter mungkin menjadi penyebab;
- tindakan yang dapat dilakukan berikutnya; atau
- siapa yang mengatur data jika pengguna tidak punya izin membuatnya.

Pada daftar mata kuliah, tampilan membedakan:

- tidak ada mata kuliah sama sekali;
- daftar mahasiswa yang belum mempunyai course;
- pencarian/filter yang tidak menghasilkan kecocokan.

Pada materi, dosen yang berhak mendapat petunjuk tambah materi; mahasiswa
mendapat penjelasan bahwa materi akan muncul setelah tersedia. Link tambah hanya
muncul setelah Policy mengizinkan aksi tersebut. Empty state bukan alasan untuk
menurunkan kontrol akses.

Contoh bukti otomatis:

```powershell
php artisan test tests\Feature\WeekFifteenPolishTest.php
```

Test memeriksa pesan yang penting agar perubahan template tidak diam-diam
menghapus petunjuk bagi pengguna.

## 4. Halaman error dan arti HTTP

| Status | Arti singkat | Pengalaman yang diharapkan |
|---|---|---|
| 403 | Sudah login, tetapi tidak berhak | Penjelasan akses ditolak; tidak menampilkan data terlarang |
| 404 | Alamat/resource tidak tersedia | Penjelasan tidak ditemukan dan jalan kembali |
| 419 | Sesi/form kedaluwarsa | Minta pengguna memuat ulang atau memulai ulang tindakan |
| 500 | Gangguan server | Pesan umum tanpa stack trace atau konfigurasi rahasia |

Component [error-page.blade.php](../../resources/views/components/error-page.blade.php)
dipakai untuk tampilan umum 403 dan 404. CSS sengaja mandiri agar halaman masih
dapat dirender jika Vite atau aset utama gagal dimuat. View 419 dan 500 juga
menyajikan pesan generik. Informasi diagnostik tetap berada di log server yang
aksesnya dikendalikan.

Test 403/404 menjalankan request melalui Laravel sehingga menguji status dan
konten halaman. Untuk 419/500, test yang ditambahkan saat ini merender view
secara langsung. Itu berguna untuk menangkap kesalahan template, tetapi bukan
bukti bahwa setiap exception production menghasilkan halaman yang sama.

## 5. Konfigurasi timezone

Konfigurasi di [config/app.php](../../config/app.php) memakai:

```php
'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta'),
```

Artinya aplikasi memakai nilai `APP_TIMEZONE` bila tersedia. Jika tidak ada,
default-nya `Asia/Jakarta`. Contoh environment lokal menyimpan nilai tersebut
di [.env.example](../../.env.example). Ini membantu menyelaraskan tanggal/waktu
yang ditampilkan dengan pengguna Indonesia, tetapi tidak mengubah waktu historis
yang sudah tersimpan di database.

Perbedaan zona waktu dapat membuat deadline tampak bergeser jika penyimpanan,
konversi, dan tampilan tidak konsisten. Karena itu uji deadline perlu
membedakan instan waktu yang sama dengan representasi zona waktunya. Jangan
mengubah `APP_TIMEZONE` production tanpa memahami dampaknya pada tanggal yang
telah tersimpan dan aturan bisnis deadline.

## 6. Cleanup dan konsistensi dokumentasi

Perapian akhir harus menghilangkan hal yang membingungkan atau tidak dipakai,
bukan menghapus perilaku yang masih digunakan:

- route `/error` hanya menghasilkan 404 dan tidak digunakan oleh antarmuka,
  sehingga dihapus;
- dokumentasi API sekarang menyebut hanya endpoint API yang benar-benar ada;
- halaman web disebut Blade, tidak mengklaim Livewire sebagai dependency;
- fitur submission, nilai, dan notifikasi di web dibedakan dari endpoint API
  yang belum tersedia;
- status production dan performa yang belum dibuktikan tetap ditulis sebagai
  belum diverifikasi, bukan dilengkapi dengan angka perkiraan.

Setiap klaim dokumentasi sebaiknya dapat ditelusuri ke kode, test, hasil command,
atau catatan pengamatan yang nyata.

## 7. Cara menjalankan pemeriksaan

```powershell
php artisan test tests\Feature\WeekFifteenPolishTest.php
php artisan test
vendor\bin\pint --test routes\web.php tests\Feature\WeekFifteenPolishTest.php
npm.cmd run build
php artisan route:list --except-vendor
git diff --check
```

- Test terfokus cepat memeriksa perilaku yang berubah.
- Suite penuh mencari regresi terhadap fitur lain.
- Pint memeriksa format PHP. Gunakan target file untuk memisahkan hasil pada
  perubahan ini dari formatting lama yang masih dilaporkan di file lain.
- Vite build memeriksa bahwa aset frontend tetap dapat dibangun.
- Route list membantu mengecek daftar route setelah cleanup.
- `git diff --check` menangkap whitespace bermasalah.

Catat exit code dan ringkasan hasil aktual. Jangan menyalin hasil baseline lama
seolah-olah merupakan hasil setelah perubahan terbaru.

## 8. Cara menjelaskan saat checkpoint

Untuk tiap demonstrasi, gunakan urutan ini:

1. Sebutkan hasil yang seharusnya dilihat pengguna.
2. Tunjukkan route/view atau komponen yang bertanggung jawab.
3. Tunjukkan test yang membuktikan hasil, lalu jalankan bila memungkinkan.
4. Jelaskan batas test tersebut dan lingkungan yang belum diuji.

Contoh: halaman 404 yang dirender test lokal membuktikan route tidak dikenal
menghasilkan konten halaman yang sesuai pada aplikasi test. Itu **tidak**
membuktikan domain production sedang online atau deployment terbaru telah
diterapkan.

Untuk alur end-to-end dan bukti production, lihat checklist
[Rencana Verifikasi Integrasi](../integrasi.md) dan status aktual di
[Panduan Deployment](../deployment.md).
