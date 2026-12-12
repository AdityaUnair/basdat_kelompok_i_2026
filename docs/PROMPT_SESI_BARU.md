Lanjutkan proyek Portal Zakat (UAS Basis Data), Laravel 13, folder D:\semester 5\basdat\UAS_BASDAT_26, branch fitur-dw. Baca dulu docs/HANDOFF_SESI.md (terutama bagian 8: revisi dashboard) dan memori proyek, lalu cek git status. Jangan ubah apa pun sebelum saya setuju.

ATURAN
- Bahasa Indonesia, santai, jangan bertele-tele. Kerjakan bertahap dan kabari tiap langkah. Setelah saya setuju, lanjut sampai selesai tanpa minta izin di tiap langkah.
- Commit tanpa trailer Co-Authored-By Claude, dan PR tanpa atribusi Claude.
- JANGAN push atau merge kalau tidak saya minta. Remote origin (Noyelz) menolak push dari akun saya, jadi masuknya lewat PR dari fork (remote fork). gh CLI tidak ada; cek PR lewat API publik GitHub.
- Jangan jalankan pekerjaan berat di laptop (seeder skala penuh, notebook). Beri saya perintahnya. Test suite boleh (±30-80 detik), pakai timeout panjang.
- Pakai Laragon:
  PHP: C:\laragon\bin\php\php-8.5.10-nts-Win32-vs17-x64\php.exe
  MySQL: C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysql.exe -uroot
  (php di PATH adalah XAMPP 8.2, jangan dipakai)
- Preview: konfigurasi "portal-zakat" di .claude/launch.json. Akun demo panitia: panitia.1@demo.test / Panti12345.
- Backup database ke D:\semester 5\basdat\backup_db\ sebelum mengubah data (termasuk sebelum menekan tombol Perbarui data).
- Pilih sendiri skill yang cocok dan sebut singkat. Untuk tugas ini minimal: brainstorming, impeccable / frontend-design / ui-ux-pro-max, dataviz, dan humanizer / ai-paraphrase.

KEADAAN SEKARANG
- 137 test lulus. 8 commit terbaru belum di-push (fork/fitur-dw masih di 97b3b45), dan PR #3 belum ada komentar tim.
- Tab "Muzakki & pemerataan" baru dirombak: sekarang membaca fakta_pemerataan dan fakta_aliran_zakat. Rancangannya ada di docs/superpowers/specs/2026-12-12-tab-muzakki-pemerataan-design.md.

REVISI YANG HARUS DIKERJAKAN (dashboard /analitik)
1. Ada bagian yang kelihatan bisa diklik tapi tidak bisa. Contohnya tulisan "Portal Zakat" di header hijau. Cek semua elemen sejenis di /analitik, halaman provinsi, dan halaman kab/kota, lalu perbaiki.
2. Bedanya tab Penyaluran dan tab Muzakki & pemerataan belum jelas buat saya. Dua-duanya sama-sama menunjukkan zakat tersalur ke mana. Jelaskan dulu dengan bahasa sederhana, lalu usulkan cara membuat tiap tab menjawab pertanyaan yang berbeda (opsi ada di HANDOFF bagian 8). Tunggu saya pilih.
3. Desain dashboard masih AI slop. Rombak tampilannya dengan acuan dashboard profesional dari 21st.dev, Three UI, dan Horizon UI. Tone warnanya tetap sama dengan web zakat kita (hijau #325c1c, emas #d9a520, krem). Hindari warna neon/menyala (kuning #ffc933, oranye #e8892b) di kategori indeks, legenda peta, dan header. Kalau ragu, minta screenshot referensi ke saya.
4. Kata-kata di dashboard terdengar seperti AI. Tulis ulang judul, subjudul, label, pesan kosong, dan tooltip peta supaya terdengar seperti tulisan orang (pakai skill humanizer). Jangan menambah teks teori.

Mulai dengan: cek git status, jawab poin 2 dengan bahasa sederhana, lalu tunjukkan rencana desain (arah warna, tipografi, contoh kartu sebelum/sesudah, dan daftar teks yang akan diganti) sebelum mengubah kode.
