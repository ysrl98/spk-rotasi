# Perombakan Master Laporan & Fitur SPT Individu Pegawai

Rencana ini bertujuan untuk memodernisasi menu Master Laporan dengan mengubahnya menjadi menu dropdown interaktif di sidebar. Selain itu, halaman Master Laporan akan diubah menjadi antarmuka berbasis tab interaktif yang menyajikan pratinjau data tabel secara langsung sebelum dicetak, lengkap dengan pencetakan SPT individu bagi Pegawai dan notifikasi unduhan SPT di Dashboard Pegawai.

## User Review Required

> [!IMPORTANT]
> - **Dropdown Sidebar Menggunakan Vanilla JS**: Kita akan menggunakan Vanilla JS murni untuk mengontrol buka/tutup dropdown agar handal dan tidak bergantung pada framework JS eksternal.
> - **Antarmuka Tab pada Laporan**: Halaman `laporan/index.blade.php` akan memiliki tab interaktif (tab Dashboard, tab Laporan Nominatif, Peta Jabatan, Kompetensi, Nilai Arsip, Nilai Observasi, Detail SPK, Rekomendasi Peringkat, dan SPT Penugasan) sehingga pengguna dapat melihat data terlebih dahulu sebelum melakukan ekspor ke PDF.
> - **Unduh SPT Mandiri oleh Pegawai**: Ketika hasil rotasi disetujui/dieksekusi, pegawai yang bersangkutan dapat masuk ke dashboard mereka dan langsung melihat pemberitahuan serta tombol unduh SPT resmi mereka sendiri.

## Proposed Changes

### 1. Navigasi Sidebar (Dropdown Master Laporan)

#### [MODIFY] [app.blade.php](file:///c:/laragon/www/spk_rotasi-main/resources/views/layouts/app.blade.php)
- Mengubah menu "Master Laporan" di bilah navigasi desktop dan mobile menjadi menu dropdown.
- Menambahkan daftar link sub-laporan ke dalam dropdown.
- Menambahkan skrip JavaScript di bagian bawah untuk mengontrol interaksi buka-tutup dropdown (secara otomatis tetap terbuka jika rute aktif berada di bawah laporan).

### 2. Rute Aplikasi

#### [MODIFY] [web.php](file:///c:/laragon/www/spk_rotasi-main/routes/web.php)
- Menambahkan rute `/cetak-spt-individu` yang memanggil `LaporanController@cetakSptSaya` untuk cetak SPT individu (dapat diakses oleh Pegawai untuk SPT dirinya sendiri, dan oleh Admin/Pimpinan untuk mencetak SPT per pegawai tertentu).

### 3. Controller Laporan

#### [MODIFY] [LaporanController.php](file:///c:/laragon/www/spk_rotasi-main/app/Http/Controllers/LaporanController.php)
- Menambahkan metode `cetakSptSaya(Request $request)` untuk mengalirkan file PDF SPT tunggal untuk pegawai tertentu.
- Memodifikasi metode `index` agar mengambil semua data master dan hasil perhitungan (Pegawai, Jabatan, TargetProfil, Arsip, Observasi, HasilRotasi) untuk ditampilkan sebagai pratinjau tabel pada halaman Master Laporan.

### 4. Tampilan Halaman Laporan (Pratinjau Data & Cetak)

#### [MODIFY] [index.blade.php](file:///c:/laragon/www/spk_rotasi-main/resources/views/laporan/index.blade.php)
- Mendesain ulang antarmuka Master Laporan dengan sistem tab navigasi yang elegan.
- Setiap tab memuat pratinjau data riil dari database (misal: Daftar Nominatif Pegawai, Peta Formasi Jabatan, dll.).
- Menambahkan tombol "Cetak PDF" primer pada setiap tab pratinjau data.
- Khusus tab SPT Penugasan: Menampilkan daftar pegawai yang telah disetujui/dieksekusi rotasinya pada periode terpilih dengan tombol "Cetak SPT Individu" di setiap baris data, di samping tombol "Cetak Semua SPT" massal.

### 5. Dashboard Pegawai & Integrasi Notifikasi SPT

#### [MODIFY] [DashboardController.php](file:///c:/laragon/www/spk_rotasi-main/app/Http/Controllers/DashboardController.php)
- Memeriksa apakah user yang masuk adalah `Pegawai`.
- Jika ya, cari apakah ada riwayat rotasi penugasan mereka di `HasilRotasi` yang berstatus `'Disetujui'` atau `'Dieksekusi'` pada periode aktif/terbaru.
- Kirim variabel objek SPT (`mySpt`) ke view dashboard.

#### [MODIFY] [index.blade.php](file:///c:/laragon/www/spk_rotasi-main/resources/views/dashboard/index.blade.php)
- Jika login sebagai Pegawai dan memiliki data penugasan (`mySpt`), tampilkan banner pengumuman selamat bermotif gradien premium dan tombol langsung "Unduh SPT Saya (PDF)".

---

## Verification Plan

### Manual Verification
1. **Pengujian Dropdown Sidebar**: Buka dashboard Admin, klik menu "Master Laporan" di sidebar, dan pastikan dropdown memanjang menampilkan seluruh opsi laporan. Klik salah satu laporan untuk memastikan PDF terunduh di tab baru.
2. **Pengujian Pratinjau Laporan & Cetak**: Buka halaman Master Laporan (`/laporan`), klik tab menu pratinjau data (misal: Nominatif Pegawai), pastikan data pegawai tampil di tabel pratinjau. Klik tombol "Cetak Laporan (PDF)" untuk menguji ekspor dokumen.
3. **Pengujian SPT Individu**: Di tab "SPT Penugasan" pada halaman Laporan, pastikan daftar nama pegawai yang dimutasi muncul dengan tombol "Unduh SPT" individual. Coba unduh untuk salah satu pegawai.
4. **Pengujian Unduh SPT Mandiri Pegawai**: 
    - Login sebagai Admin, pastikan ada rotasi pegawai yang statusnya "Disetujui" atau "Dieksekusi".
    - Login sebagai Pegawai tersebut, pastikan pada Dashboard Pegawai muncul banner penugasan khusus yang menyatakan jabatan barunya beserta tombol "Unduh SPT Saya (PDF)".
