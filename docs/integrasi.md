# Rencana Verifikasi Integrasi KampusLMS

Dokumen ini memisahkan **skenario integrasi yang harus dibuktikan** dari
pengujian otomatis yang sudah ada. Checklist belum dicentang berarti alur
tersebut belum dijalankan sebagai satu skenario menyeluruh. Test unit/feature
yang lulus tidak otomatis membuktikan setiap langkah alur lintas-role.

## Status saat ini

- Skenario penuh 20 mahasiswa: **belum dijalankan sebagai satu alur end-to-end**.
- Percobaan skenario pada production: **tidak dilakukan**; tidak ada data live
  yang dibuat, diubah, atau dihapus oleh pekerjaan dokumentasi ini.
- Worker Railway, volume privat persisten, dan akun demo production: cek status
  aktual pada [panduan deployment](deployment.md); beberapa item di sana belum
  diverifikasi.
- Test lokal yang telah dijalankan dan hasil terbarunya dicatat dalam
  [laporan Minggu 15](minggu-15/minggu-15-muchammad-maulana.md).

## Skenario yang harus dibuktikan

Jalankan di lingkungan lokal yang dapat di-reset atau staging yang disetujui,
dengan data sintetis. Jangan membuat data uji di production tanpa persetujuan
pengelola, rencana cleanup, dan backup yang sesuai.

### Persiapan

- [ ] Pastikan lingkungan, database, storage, dan queue worker adalah lingkungan
      uji yang benar.
- [ ] Catat branch/commit, tanggal, versi PHP, konfigurasi database, dan identitas
      lingkungan (tanpa mencatat password/token).
- [ ] Siapkan akun terpisah untuk admin, dosen, dan mahasiswa sintetis.
- [ ] Siapkan satu course dengan 20 mahasiswa terdaftar dan dosen pengampu.

### Alur lintas-role

1. **Admin** membuat course, menetapkan dosen, dan mendaftarkan 20 mahasiswa.
   - [ ] Daftar course menunjukkan course dan dosen yang tepat.
   - [ ] Detail course menunjukkan tepat 20 mahasiswa terdaftar.
2. **Dosen** mengunggah satu materi lalu membuat dan menerbitkan satu tugas
   dengan deadline yang dapat diamati.
   - [ ] Mahasiswa terdaftar dapat melihat materi dan tugas.
   - [ ] Pengguna yang tidak berhak tidak dapat melihat atau mengunduh file.
3. **Queue/notifikasi** memproses pemberitahuan tugas.
   - [ ] Job meninggalkan antrean dan notifikasi diterima oleh mahasiswa yang
     tepat.
   - [ ] Catat hasil queue/failed jobs tanpa menyertakan payload sensitif.
4. **Mahasiswa** mengumpulkan tugas dengan tiga kelompok hasil:
   - [ ] 15 pengumpulan sebelum atau pada deadline, tampil berstatus tepat waktu.
   - [ ] 3 pengumpulan setelah deadline, tampil berstatus terlambat.
   - [ ] 2 mahasiswa tidak mengumpulkan, tidak dihitung sebagai submission.
   - [ ] Verifikasi label terlambat tampak pada tampilan mahasiswa dan dosen.
5. **Dosen** memeriksa dan memberi nilai pada 18 submission.
   - [ ] Nilai/feedback tersimpan untuk submission yang benar.
   - [ ] Notifikasi nilai diterima mahasiswa yang sesuai setelah queue diproses.
6. **Mahasiswa** membuka rekap nilainya dan notifikasi.
   - [ ] Tiap mahasiswa hanya dapat melihat data miliknya sendiri.
   - [ ] Mahasiswa tanpa submission tidak diberi nilai atau status submission
     palsu.
7. **Admin** membuka statistik/daftar course.
   - [ ] Jumlah peserta dan ringkasan yang ditampilkan sesuai data uji.

### Hasil yang perlu direkam

Isi hasil nyata pada saat demonstrasi:

| Bukti | Hasil yang dicatat |
|---|---|
| Lingkungan, branch/commit, waktu uji | Belum direkam |
| Jumlah pendaftar dan submission | Belum diverifikasi end-to-end |
| Status tepat waktu/terlambat/tidak mengumpulkan | Belum diverifikasi end-to-end |
| Status queue dan notifikasi | Belum diverifikasi end-to-end |
| Hasil rekap dosen dan mahasiswa | Belum diverifikasi end-to-end |
| Hasil pemeriksaan akses role lain | Belum diverifikasi end-to-end |
| Masalah yang ditemukan dan penyelesaian | Diisi dari pengamatan nyata |

Lampirkan screenshot atau log yang sudah disamarkan bila diperlukan. Jangan
menulis password, token, data pribadi, atau isi submission di laporan.

## Bukti otomatis yang berbeda dari uji penuh

Jalankan test yang sesuai untuk setiap bagian, lalu tulis hasil aktualnya di
laporan Minggu 15:

```powershell
php artisan test
```

Test otomatis membuat data terisolasi dan dapat membuktikan fungsi tertentu
seperti validasi, otorisasi, storage fake, dan notifikasi. Test suite bukan bukti
bahwa service worker, volume Railway, konfigurasi production, atau seluruh alur
20 orang telah bekerja bersama-sama di lingkungan live.
