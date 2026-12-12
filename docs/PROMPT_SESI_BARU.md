Lanjutkan proyek Portal Zakat (UAS Basis Data), Laravel 13, folder D:\semester 5\basdat\UAS_BASDAT_26, branch fitur-dw. Baca dulu docs/HANDOFF_SESI.md (terutama bagian 8: peta 3D) dan memori proyek, lalu cek git status. Jangan ubah apa pun sebelum saya setuju.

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
- Backup database ke D:\semester 5\basdat\backup_db\ sebelum mengubah data.
- Jangan mengubah bagian lain di luar peta (halaman depan, login, tab lain) kecuali saya minta.
- Pilih sendiri skill yang cocok dan sebut singkat. Minimal: brainstorming, frontend-design / impeccable, dan dataviz.

KEADAAN SEKARANG
- 137 test lulus. 10 commit belum di-push (fork/fitur-dw masih di 97b3b45). PR #3 belum ada komentar tim.
- Dashboard /analitik sudah dirombak: sidebar, tab Penyaluran / Pemerataan / Muzakki dipisah, dan teksnya sudah ditulis ulang.
- Peta di tab Pemerataan sekarang SVG 2D datar, dan menurut saya jelek.

TUGAS: PETA 3D YANG BAGUS
Ganti peta di tab Pemerataan, halaman provinsi, dan halaman kab/kota dengan peta 3D yang benar-benar bagus dan tidak terlihat AI slop. Versi 3D lama (diorama Three.js + tokoh baju adat) ada di commit f134720 sebagai titik awal, tapi tampilannya harus naik kelas. Warna tetap palet web zakat (hijau #325c1c, emas #d9a520, krem), tanpa kuning/oranye menyala.

Mulai dengan:
1. Cari referensi peta 3D yang bagus (misalnya peta ekstrusi atau diorama dari proyek data-viz terkenal) dan tunjukkan 2-3 arah gaya beserta contohnya.
2. Tanya saya soal tokoh baju adat: dipertahankan, dikurangi, atau dibuang.
3. Tunjukkan mockup atau prototipe kecil sebelum mengubah kode utama.
Kalau ragu, minta screenshot referensi ke saya.
