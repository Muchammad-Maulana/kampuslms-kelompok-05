# Jawaban Checkpoint Minggu 15

Dokumen ini menjawab **enam butir 15.4** sesuai teks materi. Jawaban
membedakan hasil yang sudah dibuktikan dari pekerjaan yang belum dilakukan;
test lokal, CI pada commit tertentu, dan alur production bukan bukti yang
saling menggantikan.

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

### Apa yang diminta soal ini?

Yang diminta adalah satu alur utuh, bukan hanya membuka halaman atau
menjalankan test:

```text
data awal
 -> admin membuat mata kuliah dan enrollment
 -> dosen membuat materi dan tugas
 -> mahasiswa mengumpulkan tepat waktu / terlambat / tidak mengumpulkan
 -> dosen menilai
 -> mahasiswa melihat nilai dan notifikasi
 -> admin memeriksa hasil
```

Kata **production** berarti server live yang dipakai pengguna. Jangan mengubah
data live hanya untuk latihan. Selesaikan alur ini di staging terlebih dahulu.
Production hanya boleh dipakai jika pengelola menyetujui akun uji, waktu uji,
data yang dibuat, penerima notifikasi, backup, dan pembersihan data.

### Langkah demonstrasi yang aman

1. **Sebelum mulai**, catat tanggal, branch/commit, dan URL lingkungan.
   Pastikan ini staging atau production yang secara eksplisit diizinkan.
   Minta pengelola menyiapkan 20 akun mahasiswa uji, satu akun dosen uji, dan
   satu akun admin uji. Jangan merekam password.
2. **Login sebagai admin** melalui `/login`. Buka **Mata Kuliah > Tambah Mata
   Kuliah** (`/admin/mata-kuliah/create`). Isi kode yang belum dipakai, nama,
   SKS yang valid, dosen ber-role dosen, dan status aktif. Simpan, lalu pastikan
   course muncul di daftar admin.
3. Dari detail course buka **Enrollment**. Pilih tepat 20 akun mahasiswa uji,
   simpan, lalu periksa daftar peserta. Catat jumlahnya; jangan memakai akun
   mahasiswa sungguhan tanpa izin.
4. **Keluar, lalu login sebagai dosen pengampu.** Buka course yang sama.
   Tambahkan satu materi dan satu tugas. Tentukan deadline yang cukup memberi
   waktu kepada 15 akun pertama untuk mengumpulkan sebelum deadline. Pastikan
   aturan tugas mengizinkan pengumpulan terlambat untuk tiga akun berikutnya.
5. **Login bergantian sebagai 15 mahasiswa uji pertama** sebelum deadline.
   Buka course, buka tugas, unggah file uji, dan kirim. Setelah tiap kiriman,
   pastikan ada pesan berhasil dan submission tercatat. Jangan menebak status
   dari warna saja; periksa teks status dan daftar submission dosen.
6. Tunggu deadline benar-benar lewat menurut jam aplikasi. **Setelah deadline**,
   login sebagai tiga mahasiswa uji berikutnya, kirim file uji, dan periksa
   status terlambat. Dua akun sisanya jangan mengirim submission; dosen harus
   melihatnya sebagai belum mengumpulkan. Jangan mengubah timestamp database
   manual untuk membuat hasil tampak sesuai.
7. **Login sebagai dosen**, buka daftar submission. Pastikan jumlahnya 18:
   15 tepat waktu dan 3 terlambat; dua peserta lainnya tetap tanpa submission.
   Beri nilai pada 18 submission uji. Cek bahwa nilai tersimpan pada mahasiswa
   yang benar.
8. Periksa queue/notifikasi melalui panel yang disetujui pengelola. Pastikan
   notifikasi tugas/nilai sampai hanya ke akun uji. Di aplikasi, login sebagai
   mahasiswa uji dan periksa `/notifications` serta halaman nilai. Mahasiswa
   hanya boleh melihat nilainya sendiri.
9. **Login sebagai admin** dan buka course/statistik. Cocokkan jumlah peserta,
   submission, status tepat waktu/terlambat, dan nilai dengan catatan langkah
   sebelumnya.
10. Setelah pengelola mengizinkan, bersihkan hanya data dan file uji yang
    sudah ditandai. Periksa lagi bahwa course serta data pengguna asli tidak
    ikut terhapus. Simpan bukti yang sudah disamarkan.

### Batas penting saat menjalankan

- Jangan pernah menjalankan `php artisan migrate:fresh`, seeder demo, atau
  perintah hapus massal di production.
- Jangan mengirim email/notifikasi ke mahasiswa sungguhan sebagai bagian dari
  latihan. Nonaktifkan kanal eksternal atau gunakan penerima uji sesuai arahan
  pengelola.
- Deadline mengharuskan waktu nyata berjalan: rencanakan demonstrasi lebih
  awal. Jika tidak sempat menunggu deadline, tandai langkah terlambat sebagai
  belum diuji; jangan mengubah waktu server/database untuk memalsukan hasil.
- Jika satu langkah gagal, hentikan alur, catat pesan/status dan ID data uji,
  lalu perbaiki di staging. Jangan terus mengirim ulang sehingga tercipta data
  duplikat.

### Hasil yang bisa saya nyatakan sekarang

Jawaban saya saat ini: **alur penuh di production belum saya jalankan**. Saya
bisa menunjukkan rencana langkah di atas dan test otomatis yang terpisah, tetapi
tidak menyebut rencana atau test lokal sebagai bukti alur production.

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

### Cara menampilkan halaman nol data di browser lokal

Database demo biasa sudah berisi mata kuliah. Jangan hapus data itu. Buat
database SQLite khusus untuk demo kosong:

1. Buka PowerShell di folder project:

   ```powershell
   Set-Location 'C:\laragon\www\kampuslms-kelompok-05'
   ```

2. Tentukan file database baru. Perintah ini sengaja berhenti bila file tersebut
   sudah ada supaya tidak menghapus data lama:

   ```powershell
   $dbPath = Join-Path (Get-Location).Path 'database\week15-empty-demo.sqlite'
   if (Test-Path $dbPath) { throw 'File demo sudah ada. Periksa dulu; jangan timpa database.' }
   New-Item -ItemType File -Path $dbPath | Out-Null
   ```

3. Arahkan hanya terminal ini ke file baru, lalu buat tabel:

   ```powershell
   $env:APP_ENV = 'local'
   $env:DB_CONNECTION = 'sqlite'
   $env:DB_DATABASE = $dbPath
   php artisan config:clear
   php artisan migrate --force
   ```

4. Buat akun demo saja—**jangan jalankan `DatabaseSeeder`**, karena seeder itu
   juga membuat course dan isi demo:

   ```powershell
   php artisan db:seed --class=DemoAccountSeeder --force
   ```

   Seeder akun lokal menyediakan `admin@kampuslms.test` dan
   `mahasiswa@kampuslms.test`. Kredensial lokal default hanya untuk mesin
   development; jangan gunakan atau tampilkan sebagai kredensial production.

5. Tetap di terminal yang sama, jalankan server:

   ```powershell
   php artisan serve
   ```

6. Di browser komputer buka `http://127.0.0.1:8000/login`, masuk sebagai admin
   demo, lalu buka `http://127.0.0.1:8000/admin/mata-kuliah`. Karena database
   baru hanya berisi akun, daftar course kosong; jumlah course/SKS nol dan
   tombol **Tambah mata kuliah** terlihat.
7. Untuk melihat sudut pandang mahasiswa, logout admin, login sebagai
   mahasiswa demo, lalu buka `/mahasiswa/mata-kuliah`. Pesan yang diharapkan:
   **“Mata kuliah yang tersedia untuk akun Anda akan muncul di sini.”**
8. Hentikan server dengan `Ctrl+C`. Jika ingin membersihkan, hapus **hanya**
   file database demo bernama `database\week15-empty-demo.sqlite` setelah
   memastikan path-nya benar:

   ```powershell
   Remove-Item 'database\week15-empty-demo.sqlite'
   ```

   Jangan arahkan `$dbPath` ke database utama atau database production.

### Cara membaca test sebagai bukti

Jalankan:

```powershell
php artisan test tests\Feature\WeekFifteenPolishTest.php
```

Test `test_empty_course_list_explains_what_the_student_should_expect`
membuat mahasiswa lewat factory, tidak membuat course, meminta halaman daftar,
lalu memeriksa status 200 dan teks empty state. Test admin membuat admin saja
dan memeriksa tombol tambah. Ini membuktikan response Laravel dan teksnya; untuk
menilai apakah tampilannya mudah dipahami, tetap buka browser dan lihat sendiri.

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

### Langkah membuka aplikasi lokal dari HP fisik

Langkah ini memakai jaringan Wi-Fi lokal tepercaya dan database demo lokal,
bukan akun atau data production:

1. Selesaikan build aset agar aplikasi tidak bergantung pada Vite dev server:

   ```powershell
   npm.cmd run build
   ```

2. Jalankan aplikasi agar dapat dijangkau perangkat lain di jaringan lokal:

   ```powershell
   php artisan serve --host=0.0.0.0 --port=8000
   ```

   Biarkan terminal tetap hidup. Jika Windows meminta izin firewall, izinkan
   hanya pada **Private network** yang dipercaya; jangan aktifkan akses untuk
   jaringan publik.
3. Buka PowerShell kedua dan jalankan `ipconfig`. Cari **IPv4 Address** pada
   adapter Wi-Fi komputer, misalnya `192.168.x.x`. Jangan memakai `127.0.0.1`
   dari HP karena alamat itu menunjuk ke HP sendiri.
4. Sambungkan HP ke Wi-Fi privat yang sama dengan komputer. Di browser HP buka
   `http://<IPv4-komputer>:8000/login`, dengan mengganti `<IPv4-komputer>`
   menjadi alamat yang ditemukan tadi.
5. Login dengan akun demo lokal yang sudah disiapkan. Jangan masukkan kredensial
   production. Coba halaman satu per satu dari daftar checklist; gunakan
   landscape bila tabel memang memerlukan lebar ekstra, lalu cek kembali dalam
   portrait.
6. Periksa tampilan dan fungsi: teks terbaca, tidak ada konten terpotong,
   tombol dapat disentuh, form tidak tertutup keyboard, link navigasi berfungsi,
   dan pesan validasi/error terlihat.
7. Catat perangkat, versi OS, browser, tanggal, URL halaman (tanpa token),
   hasil lulus/gagal, serta screenshot yang tidak memuat nama/email/nilai asli.
8. Hentikan server dengan `Ctrl+C` setelah selesai. Jangan biarkan server
   development terbuka ke jaringan setelah pengujian.

Jika HP tidak dapat tersambung, pastikan kedua perangkat berada di jaringan
yang sama dan firewall hanya mengizinkan jaringan privat. Kegagalan koneksi
belum berarti layout rusak. Emulasi viewport di developer tools desktop dapat
membantu diagnosis, tetapi bukan pengganti uji HP fisik.

### Kesimpulan yang boleh disampaikan

Sebelum langkah fisik di atas benar-benar dilakukan, jawaban tetap:
**“Belum diuji di HP fisik; jadi saya belum bisa memastikan tidak ada yang
rusak.”** Setelah tes, ganti dengan hasil pengamatan nyata—sebut perangkat,
halaman yang dicoba, masalah yang terlihat, dan bukti screenshot.

**Bukti klik:** [halaman error responsif](../../resources/views/components/error-page.blade.php) ·
[panduan pengujian dan batas bukti](panduan-pemahaman-minggu-15.md)

## 4. Jelaskan satu fitur yang bukan Anda yang menulisnya

### Contoh fitur proyek: CRUD mata kuliah

Untuk pertanyaan ini, jangan hanya menjawab “Laravel `RefreshDatabase`”:
itu fitur framework, bukan fitur KampusLMS yang dibuat anggota lain. Contoh
fitur proyek yang jejak awalnya dapat ditunjukkan adalah **CRUD mata kuliah**.
Riwayat Git mencatat commit `9fe49a9` berjudul `CRUD mata kuliah`, dengan author
`hanyouji-san <melodivarosa@gmail.com>`. Dokumen pembagian anggota di
[learn.md](../learn.md) memetakan alias tersebut ke Melodiva Rosananda.

Ini adalah **bukti kontribusi awal**, bukan klaim bahwa seluruh kode Course
Controller yang ada sekarang ditulis seorang diri oleh Melodiva. Fitur ini
berkembang melalui commit berikutnya dan sebagian riwayat proyek memakai author
bersama.

### Langkah menunjukkan bukti dan menjelaskan fiturnya

1. Di terminal pada root repository, tunjukkan metadata commit awal:

   ```powershell
   git show -s --format="%h %an <%ae> %s" 9fe49a9
   ```

   Jelaskan bahwa hasil yang diharapkan memuat `9fe49a9`,
   `hanyouji-san <melodivarosa@gmail.com>`, dan judul `CRUD mata kuliah`.
2. Tunjukkan file yang disentuh pada commit itu:

   ```powershell
   git show --stat 9fe49a9
   ```

   Perhatikan file route, `CourseController`, dan halaman create/edit/list.
   Jangan mengklaim semua bagian versi sekarang berasal dari satu commit.
3. Buka [routes/web.php](../../routes/web.php). Tunjukkan resource course
   admin di dalam middleware `auth` dan `role:admin`. Jelaskan:
   - `GET /admin/mata-kuliah` menampilkan daftar;
   - `GET /admin/mata-kuliah/create` menampilkan form;
   - `POST /admin/mata-kuliah` menyimpan course;
   - route `{course}` digunakan untuk detail, edit, update, dan hapus.
4. Buka [CourseController.php](../../app/Http/Controllers/CourseController.php)
   dan ikuti alur `create()` lalu `store()`:
   - `create()` memanggil otorisasi `create`, mengambil daftar user ber-role
     dosen, lalu mengirimnya ke form;
   - `store()` menjalankan otorisasi lagi, mengambil hanya data tervalidasi,
     membuat record `Course`, lalu mengarahkan admin kembali ke daftar dengan
     pesan berhasil.
5. Buka [StoreCourseRequest.php](../../app/Http/Requests/StoreCourseRequest.php).
   Jelaskan aturan yang mencegah data salah:
   - `code` wajib dan unik;
   - `name` wajib;
   - `sks` harus angka 1 sampai 6;
   - `lecturer_id` harus menunjuk user yang role-nya `dosen`;
   - `status` hanya `draft`, `active`, atau `archived`.
6. Buka [CoursePolicy.php](../../app/Policies/CoursePolicy.php). Tunjukkan
   bahwa hanya admin yang boleh membuat, mengubah, dan menghapus course.
   Dosen dapat melihat course yang dia ampu; mahasiswa hanya dapat melihat
   course aktif yang diikuti. Ini penting karena menyembunyikan tombol di UI
   saja tidak melindungi endpoint.
7. Terangkan hasil ke pengguna: course valid tersimpan dan kembali terlihat di
   daftar; input tidak valid menghasilkan pesan validasi; role yang tidak
   berhak ditolak server. Jangan sengaja menghapus data production untuk demo.
8. Jika penguji menanyakan siapa penulisnya, jawab sesuai bukti Git dan
   konfirmasi anggota. Jika alias atau kontribusinya diperdebatkan, sebutkan
   keterbatasan bukti dan jangan menebak.

### Contoh jawaban lisan

> “Saya memilih fitur CRUD mata kuliah sebagai contoh kontribusi anggota lain.
> Commit awal `9fe49a9` berjudul `CRUD mata kuliah` tercatat atas alias
> `hanyouji-san`, yang dipetakan ke Melodiva pada catatan kelompok. Alurnya
> dimulai dari route admin, dilanjutkan `CourseController`, lalu
> `StoreCourseRequest` memvalidasi kode, SKS, dosen, dan status. `CoursePolicy`
> membatasi mutasi kepada admin. Ini bukti kontribusi awal dari riwayat Git;
> bukan klaim bahwa semua perubahan Course CRUD setelah commit itu hanya
> dikerjakan satu orang.”

**Bukti klik:** [commit awal CRUD mata kuliah](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/commit/9fe49a9942d0408bbbbfd6f76f7f2783d3509163) ·
[routes/web.php](../../routes/web.php) ·
[CourseController.php](../../app/Http/Controllers/CourseController.php) ·
[StoreCourseRequest.php](../../app/Http/Requests/StoreCourseRequest.php) ·
[CoursePolicy.php](../../app/Policies/CoursePolicy.php) ·
[pemetaan alias di learn.md](../learn.md)

## 5. Cocokkan jumlah commit pada README dengan `git shortlog`

### Jawaban dan status

README merangkum peran utama anggota dan jumlah commit yang tercatat. Jumlah
anggota menggabungkan alias nama/email yang cocok; commit dengan author bersama
`Kelompok 5` tidak dibagikan ke anggota. Angka tersebut menunjukkan aktivitas
author Git, bukan mutu atau porsi kerja. Aktivitas push/integrasi dapat terlihat
berbeda di GitHub Actions karena label `pushed by` menunjukkan actor yang
mendorong perubahan, bukan selalu author commit.

Lakukan pemeriksaan dari **root repository yang sama** dengan README:

```powershell
git shortlog -sne --all
```

`git shortlog` menampilkan jumlah lalu pasangan nama dan email author Git.
Satu anggota dapat muncul pada beberapa baris alias. Pada riwayat yang dipakai
untuk tabel, jumlahnya dijumlahkan seperti ini:

```text
Linggar:   14 + 9 + 5 = 28
Daffa:     18 + 5 + 1 + 1 = 25
Muchammad:  7 + 5 + 1 = 13
Melodiva:  11 = 11
```

Angka di atas menjumlahkan baris alias yang terlihat pada shortlog; cocokkan
hasil aktual di repository Anda, karena jumlah dapat berubah ketika ref/commit
bertambah. Misalnya, periksa author dan judul commit tertentu dengan:

```powershell
git show -s --format="%h %an <%ae> %s" 9fe49a9
git show -s --format="%h %an <%ae> %s" 52bf811
git show -s --format="%h %an <%ae> %s" 730a2f0
git show -s --format="%h %an <%ae> %s" 29e86db
```

Hasil perintah memberi bukti langsung hash, nama author, email, dan judul
commit. Untuk memeriksa dasar peran utama, lihat riwayat perubahan file atau
diff commit; jumlah commit saja tidak membuktikan siapa yang mengerjakan semua
versi fitur.

### Memeriksa aktivitas push dan integrasi

Buka [riwayat GitHub Actions](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/actions).
Pemeriksaan semua run `Laravel CI` yang tersedia pada 3 Desember 2026 menemukan
61 run dengan actor Muchammad Maulana: 48 run `push` dengan SHA commit unik dan
13 run `pull_request`, sepanjang 16 September–3 Desember 2026. Riwayat dan hash
push dirinci di README. Jangan menjumlahkan 13 event PR sebagai commit tambahan:
event PR dapat memakai SHA yang sama seperti run push.

### Yang dibuktikan dan yang tidak

- `git shortlog` membuktikan jumlah commit per **identitas Git yang persis**;
  angka pada README adalah penjumlahan alias yang dipetakan ke anggota.
- Daftar GitHub Actions menunjukkan actor/pusher: dalam snapshot yang diperiksa
  ada 48 SHA unik pada push oleh Maulana. Angka tersebut adalah aktivitas
  push/integrasi, bukan jumlah commit authored.
- Commit author bersama `Kelompok 5` tidak boleh dialokasikan ke anggota
  tertentu tanpa bukti tambahan.
- Jumlah commit tidak membuktikan mutu, porsi kerja, atau kepemilikan seluruh
  baris kode suatu fitur.

Jika dosen bertanya apakah tabel kontribusi membuktikan pembagian kerja setiap
anggota secara lengkap, jawab: **belum**. Bedakan dua bukti: `git shortlog`
menunjukkan author commit, sedangkan Actions menunjukkan siapa yang melakukan
push atau memicu event PR. Snapshot Actions menemukan 48 SHA unik pada push
oleh Maulana; ini menunjukkan riwayat push/integrasi lebih luas daripada hitungan
author Git, tetapi tidak mengubah author commit menjadi Maulana. Commit bersama
tidak dibagi rata. Jika diminta membuktikan peran fitur, buka commit/diff terkait
dan gunakan PR, catatan tugas, atau konfirmasi anggota sebagai bukti tambahan.

### Urutan demonstrasi di layar

1. Tampilkan root repository dan README.
2. Buka PowerShell pada folder yang sama dan jalankan perintah `git shortlog`.
3. Tampilkan tabel **Anggota dan Kontribusi** di README.
4. Cocokkan baris alias pada `git shortlog` dan tunjukkan penjumlahan untuk
   satu anggota.
5. Buka riwayat [GitHub Actions](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/actions)
   dan tunjukkan ringkasan 48 push SHA unik serta 13 run PR di README.
6. Tegaskan bahwa `shortlog` dan Actions mengukur hal berbeda; 13 run PR bukan
   13 commit tambahan, commit `Kelompok 5` tidak dialokasikan, dan jumlah
   aktivitas bukan ukuran mutu.

**Bukti klik:** [README dan tabel kontribusi](../../README.md) ·
[dokumentasi `git shortlog`](https://git-scm.com/docs/git-shortlog)

## 6. Seluruh test hijau? Tunjukkan keluaran CI terakhir

### Jawaban dan bukti terbaru

Untuk commit Minggu 15 `c897f7b`, hasil lokal:

```powershell
php artisan test
```

menghasilkan **101 passed (510 assertions)**.

GitHub Actions terakhir yang memeriksa commit tersebut adalah **Laravel CI #64**.
Statusnya **completed / success**, dengan SHA
`c897f7b5e6117d7505797f4cd249216e2aea9911`. Job `laravel-tests` juga success.

### Langkah menunjukkan hasil test lokal

1. Buka terminal di root repository.
2. Jalankan `git rev-parse --short HEAD`; pastikan commit yang ingin dibicarakan
   adalah `c897f7b` atau commit lebih baru yang memuat perubahan tersebut.
3. Jalankan `php artisan test`.
4. Tunggu proses selesai. Di akhir output cari baris `Tests:` dan pastikan
   jumlahnya `101 passed (510 assertions)` untuk commit `c897f7b`.
5. Jika angka berbeda karena ada perubahan test setelah commit itu, bacakan
   angka aktual; jangan menyalin angka lama.

### Langkah menunjukkan hasil CI

1. Buka link [GitHub Actions — Laravel CI #64](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/actions/runs/46882575512).
2. Pastikan commit SHA di halaman dimulai dengan `c897f7b`; bila tidak sama,
   itu run untuk versi lain.
3. Pastikan status run dan job `laravel-tests` adalah **Success**.
4. Buka detail job. Tunjukkan langkah **Build frontend assets**, migrasi,
   dan **Run tests** berstatus sukses.
5. Jelaskan batas bukti: CI membuktikan pipeline berhasil pada commit tersebut,
   bukan bahwa seluruh skenario production atau uji HP sudah dilakukan.

### Cara menyampaikan kesimpulan

> “Untuk commit `c897f7b`, suite lokal lulus 101 test dengan 510 assertions.
> CI Laravel #64 juga completed dengan status success pada SHA yang sama.
> CI menjalankan build aset, migrasi, dan test. Ini bukti build/test untuk
> commit itu; bukan bukti seluruh alur production atau mobile sudah dites.”

Pint untuk file PHP yang berubah dan build Vite juga telah diperiksa lokal.
Pemeriksaan Pint untuk seluruh repository melaporkan format lama pada file lain,
jadi jangan menyebut seluruh repository lolos Pint.

**Bukti klik:** [Run CI #64](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/actions/runs/46882575512) ·
[job `laravel-tests`](https://github.com/Muchammad-Maulana/kampuslms-kelompok-05/actions/runs/46882575512/job/143465213148) ·
[laporan hasil lokal](minggu-15-muchammad-maulana.md)
