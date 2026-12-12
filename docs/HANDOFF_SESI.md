# Serah terima sesi: Portal Zakat (UAS Basis Data)

Diperbarui 12 Desember 2026. Baca file ini dulu, lalu cek git status dan database sebelum mengubah apa pun.

## 1. Proyek

- Folder: `D:\semester 5\basdat\UAS_BASDAT_26`. Laravel 13, Blade, MySQL.
- Pengguna: Aril Satrio (GitHub `satrio-lakers`). Pakai bahasa Indonesia yang santai dan tidak bertele-tele.
- Repo kelompok: `origin` = `Noyelz/basdat_kelompok_i_2026` (publik; Aril tidak bisa push langsung). Fork: `fork` = `satrio-lakers/basdat_kelompok_i_2026`. Alurnya push ke fork lalu buka Pull Request.
- `gh` CLI tidak terpasang. Status PR dicek lewat API publik GitHub (`https://api.github.com/repos/Noyelz/basdat_kelompok_i_2026/pulls/3`).
- Dokumen: `PANDUAN_LENGKAP_PORTAL_ZAKAT.md`, `!wajib_baca.md`, `docs/DEMO_AKUN.md`, `docs/TOKOH_BAJU_ADAT.md`, rancangan di `docs/superpowers/specs/`, rencana di `docs/superpowers/plans/`.

## 2. Aturan kerja

- **Commit dan PR tanpa trailer `Co-Authored-By: Claude`** atau atribusi Claude apa pun.
- Push, merge, dan force push hanya kalau diminta.
- Kerjakan bertahap dan kabari tiap langkah. Tanya dulu sebelum mengubah apa pun. Setelah disetujui, lanjut sampai selesai tanpa berhenti minta izin di tiap langkah.
- Laptop low-spec: jangan jalankan seeder skala penuh, notebook, atau pekerjaan berat. Berikan perintahnya untuk dijalankan Aril. Test suite boleh dijalankan (±40–80 detik; pakai timeout panjang).
- PHP: `C:\laragon\bin\php\php-8.5.10-nts-Win32-vs17-x64\php.exe`. `php` di PATH adalah XAMPP 8.2 dan tidak cocok.
- MySQL Laragon: `C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysql.exe -uroot` (tanpa kata sandi).
- Backup database ke `D:\semester 5\basdat\backup_db\` sebelum migration atau perubahan data. Ini termasuk menekan tombol "Perbarui data", karena tombol itu mengisi ulang `zakat_dw`.
- Gaya dashboard: seperti dashboard BI profesional. Filter berupa dropdown sebaris, fitur dalam kartu, dan tanpa teks penjelasan teori di layar (teori masuk dokumen/naskah demo). Aril tidak suka tampilan "AI slop". Kalau ragu, minta screenshot referensi.
- Test: `artisan test` (**137 lulus**, 12 Des 2026), `node --test tests/js/kalkulator-maal.test.cjs`, dan `npm run build` setelah mengubah `resources/js/peta/`.

## 3. Keadaan git (12 Desember 2026)

- `origin/main` = `5209507` (merge PR #2).
- Branch aktif `fitur-dw`: 21 commit di atas `origin/main`.
- `fork/fitur-dw` masih di `97b3b45`. **9 commit terbaru belum di-push** (tombol Perbarui data, rombakan tab pemerataan, revisi dashboard bagian 8, dokumen), jadi belum masuk PR #3. Aril minta jangan push dulu.
- PR #3 (`fitur-dw` → `Noyelz/main`) masih open, belum di-merge, tanpa konflik, dan belum ada komentar atau review dari tim.
- Branch lama (`cadangan-main-lama`, `cadangan-sebelum-bersih`, `fase7-peta-3d`, `perbaikan-maal`, `fase4-data-demo`, `fitur-peta`) jangan di-push. Boleh dihapus kalau Aril setuju.

## 4. Database lokal

- `zakat_uas` (website): 1.910 akun, 704 panti (nama tanpa nomor), 38 gudang, dan 2.501 transaksi demo Jan 2024 – Nov 2026.
- `zakat_dw` (data warehouse): terakhir diisi ETL pada 12 Des 2026. Isinya 704 yayasan, 2.501 baris fakta pembayaran, dan 2.178 baris fakta penyaluran. Backup sebelum tombol dicoba: `backup_db\zakat_dw_sebelum_tombol_perbarui_20261212_1606.sql`.
- Akun demo (kata sandi `Panti12345`, konstanta `DaftarAkunDemo::KATA_SANDI`): `panitia.1@demo.test`, `muzakki.0001@demo.test`, `panti.jawa-timur@demo.test`. Admin `admin@zakat.test`: kata sandinya hanya Aril yang tahu.
- Server: `artisan serve` port 8000. Konfigurasi preview ada di `.claude/launch.json` dengan nama `portal-zakat`.
- Data demo bisa diulang dengan `php artisan app:demo-reset`, lalu `php artisan app:etl-dw`.

## 5. Yang sudah selesai

1. 38 gudang provinsi, metode bayar simulasi (QRIS/VA/e-wallet), lupa kata sandi lewat Kotak Surat Demo, kalkulator zakat maal, dan zakat maal langsung ke panti.
2. Data demo transaksi 2024–2026 (±2.500 transaksi, 704 panti) dan `app:demo-reset`.
3. Data warehouse `zakat_dw` dengan skema bintang: 7 dimensi, 4 fakta, dan `etl_log`.
   - DW 1 Penyaluran: `fakta_penyaluran`.
   - DW 2 Muzakki & pemerataan: `fakta_aliran_zakat` dan `fakta_pemerataan`.
   - DW 3 Pembayaran: `fakta_pembayaran`.
   - ETL dijalankan dengan `php artisan app:etl-dw` (full refresh). Kode: `app/Support/EtlDw.php`.
4. Dashboard `/analitik` (panitia + admin) bertab Ringkasan, Penyaluran, Pemerataan (peta 2D), Muzakki, dan Pembayaran, dengan sidebar kiri.
   - Filter Periode/Dari/Sampai/Jenis/Pulau/Provinsi/Kanal.
   - Grafik kolom yang bisa di-drill-down dan pivot heatmap.
   - Halaman `/analitik/provinsi/{slug}` dan `/{kab}`.
   - File utama: `app/Support/OlapDw.php`, `AnalitikDw.php`, `AnalitikController.php`, `resources/views/analitik/`.
5. **Tombol "Perbarui data"** (12 Des 2026, rancangan `docs/superpowers/specs/2026-12-12-tombol-perbarui-data-design.md`):
   - Lokasi dan akses: `POST /analitik/perbarui`, untuk panitia dan admin.
   - Pengaman: ETL berjalan dalam satu transaksi, jadi data lama tetap tampil dan tetap utuh kalau ETL gagal. Kunci `Cache::lock('etl-dw', 300)` dipakai bersama `app:etl-dw`. Batas waktu PHP dinaikkan ke 300 detik.
   - Uji coba: sudah dites di browser. ETL nyata selesai dalam ±15 detik, dan filter tetap setelah halaman kembali.

6. **Tab Muzakki & pemerataan dirombak** (12 Des 2026, rancangan `docs/superpowers/specs/2026-12-12-tab-muzakki-pemerataan-design.md`):
   - Sebelumnya tab ini membaca `fakta_penyaluran` seperti tab Penyaluran, sehingga isinya terasa sama.
   - Sekarang tab ini membaca `fakta_pemerataan` lewat `OlapDw::pemerataan()`: KPI kab/kota merata, tabel kab/kota paling tertinggal, dan sebaran indeks.
   - Data muzakki dibaca dari `fakta_aliran_zakat` lewat `OlapDw::muzakki()`: asal muzakki per provinsi dan frekuensi berzakat.
   - Peta dan tabel arus antarprovinsi tetap seperti sebelumnya.

## 6. Belum selesai

- Revisi dashboard bagian 8 sudah dikerjakan (12 Des 2026). Tunggu tanggapan Aril atas tampilan barunya.
- Push commit terbaru ke `fork/fitur-dw` supaya PR #3 ikut terupdate. Tunggu izin Aril; tahan dulu sampai revisi bagian 8 selesai.
- `docs/DW_PANDUAN.md`: skema bintang, alur ETL, contoh query OLAP, dan naskah demo ujian.
- Perbaikan dari hasil evaluasi tim atas PR #3 (belum ada komentar).
- Tokoh baju adat dan peta 3D sudah dicopot dari dashboard (keputusan Aril, 12 Des 2026). `docs/TOKOH_BAJU_ADAT.md` tinggal arsip; kodenya ada di commit `990334a`.

## 7. Catatan kecil yang ditunda

- Tombol Perbarui data:
  - Pesan gagal ikut hilang setelah 5 detik.
  - `back()` bergantung pada header Referer.
  - Nomor kunci DW terus naik setiap ETL dijalankan.
  - ETL lewat terminal yang lebih dari 5 menit bisa tumpang tindih dengan tombol.
- Kartu beras fitrah tidak diurutkan ulang menurut harga gudang.
- Harga "Mulai" diambil dari lot terlama.
- Sesi di perangkat lain tidak keluar setelah reset kata sandi.
- Seeder operasional dan migration metode pembayaran tidak atomik.

## 8. Revisi dashboard dari Aril (12 Des 2026, setelah rombakan tab pemerataan)

**Status: selesai.** Rancangannya ada di `docs/superpowers/specs/2026-12-12-revisi-dashboard-analitik-design.md`.
- Tab dipecah dengan opsi (a)+(b): Penyaluran (sampai atau belum, berapa lama), Pemerataan (peta, kab/kota tertinggal, sebaran indeks, pivot, panti terbesar), dan Muzakki (asal, frekuensi, arus antarprovinsi).
- Peta jadi choropleth SVG datar tanpa Three.js dan tanpa tokoh. Paket `three` dicopot.
- Kerangka sidebar dipakai bersama oleh /analitik, halaman provinsi, dan halaman kab/kota.
- Kartu tanpa garis tepi, ikon KPI, dan palet indeks yang lolos validator dataviz: `#325c1c`, `#7aa64f`, `#e8c873`, `#a5662e`, `#e4dfcf`.
- "Portal Zakat" kini tautan ke beranda. Hover baris tabel hanya ada di baris yang berupa tautan (kab/kota tertinggal).
- Teks sudah ditulis ulang.

Catatan asli permintaannya:

Aril menilai dashboard `/analitik` masih terasa "AI slop". Kerjakan dengan alur brainstorming: usulkan dulu, tunggu setuju, baru kerjakan sampai selesai.

1. **Ada bagian yang terlihat bisa diklik tapi tidak bisa.**
   - Di header hijau, "Portal Zakat" hanya `<strong>` dan tidak bisa diklik: `resources/views/analitik/index.blade.php:38`, `provinsi.blade.php:59`, `kabkota.blade.php:24`.
   - Jadikan tautan (misalnya ke `/home`) atau bedakan gayanya dari elemen yang bisa diklik.
   - Telusuri juga elemen lain yang kelihatan interaktif tapi tidak, misalnya kartu KPI, baris tabel yang berubah warna saat di-hover, atau batang grafik tanpa tautan. Perbaiki semua, jangan hanya satu.
2. **Beda tab Penyaluran dan tab Muzakki & pemerataan belum jelas.** Kata Aril, dua-duanya sama-sama menunjukkan zakat tersalur ke mana.
   - Penyaluran sekarang: status dan kecepatan (sudah sampai di panti atau belum, lama hari, panti penerima terbesar, pivot wilayah × waktu).
   - Pemerataan sekarang: keadilan sebaran dibanding kebutuhan (indeks per mustahik terhadap rata-rata provinsi, kab/kota tertinggal) ditambah asal dan frekuensi muzakki.
   - Yang tumpang tindih: "panti penerima terbesar" dan pivot wilayah di Penyaluran mirip dengan peta dan tabel "tertinggal" di Pemerataan.
   - Opsi yang bisa dibahas dengan Aril:
     - (a) Penyaluran fokus pada proses (status, waktu, antrean) dan semua sudut wilayah pindah ke Pemerataan.
     - (b) Pecah menjadi tab Muzakki dan tab Pemerataan.
     - (c) Ganti nama tab dan judul kartu supaya pertanyaan yang dijawab tiap tab langsung terbaca.
   - Penjelasan indeks pemerataan ada di `docs/superpowers/specs/2026-12-12-tab-muzakki-pemerataan-design.md`. Rumusnya ditulis di tiga tempat (`EtlDw::pemerataan`, `OlapDw::pemerataan`, `PetaZakatController::pemerataan`) dan sebaiknya disatukan.
3. **Desain masih terasa AI slop.**
   - Rombak tampilan dashboard. Cari acuan dari dashboard profesional: 21st.dev, Three UI, dan Horizon UI.
   - Tetap pakai palet web zakat: hijau `#325c1c`, emas `#d9a520`, krem `#f6f4ec`, teks `#22301c`. Font tetap Plus Jakarta Sans.
   - **Hindari warna neon/menyala.** Contohnya kuning `#ffc933` dan oranye `#e8892b` di kategori indeks dan legenda peta (`resources/js/peta/data.js`, `tab/pemerataan.blade.php`), serta kuning `#ffc933` di header.
   - Ganti dengan warna yang lebih kalem dan senada (gradasi hijau–emas tua–krem).
   - Kalau ragu soal arah desain, minta screenshot referensi ke Aril.
   - Pakai skill `impeccable` / `frontend-design` / `ui-ux-pro-max` dan `dataviz`.
4. **Teks di dashboard terdengar seperti AI.**
   - Tulis ulang semua judul kartu, subjudul, label, pesan kosong, dan tooltip peta (`resources/js/peta/main.js`, misalnya "Artinya: …") supaya terdengar seperti tulisan orang.
   - Gaya yang dicari: pendek, natural, dan tanpa pola AI.
   - Pakai skill `humanizer` / `ai-paraphrase`.
   - Jangan menambah teks teori di layar.

Setelah revisi: jalankan `artisan test`, lalu `npm run build` kalau `resources/js/peta/` diubah. Cek semua tab di preview `portal-zakat`, commit tanpa trailer Claude, dan jangan push sebelum diminta.

