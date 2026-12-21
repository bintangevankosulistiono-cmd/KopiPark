# KopiPark

KopiPark adalah WebGIS sederhana untuk menampilkan coffee shop di Yogyakarta dan mengelompokkan lokasi berdasarkan ada atau tidaknya juru parkir: Ada Juru Parkir atau Tidak Ada Juru Parkir.

## Teknologi
- HTML, CSS, Bootstrap 5
- JavaScript dan Leaflet JS
- Leaflet MarkerCluster dan Leaflet Fullscreen
- PHP 8 dan mysqli
- MySQL/MariaDB
- GeoServer WMS
- OpenStreetMap sebagai basemap

## Struktur
- `index.php`: halaman landing dan modal tambah laporan
- `peta.php`: peta interaktif, filter, marker, dan WMS
- `laporan.php`: pencarian, tabel semua laporan, serta modal edit/hapus laporan
- `db.php`: koneksi mysqli terpusat
- `simpan_laporan.php`: API POST dengan prepared statement
- `ambil_laporan.php`: API JSON data laporan
- `ubah_laporan.php` dan `hapus_laporan.php`: endpoint edit/hapus dengan validasi dan prepared statement
- `assets/images/logo-kopipark.png`: logo resmi lokal untuk landing page, navbar, dan favicon
- `assets/images/marker-parking-red.png` dan `assets/images/marker-no-parking-green.png`: simbol merah untuk Ada Juru Parkir dan hijau untuk Tidak Ada Juru Parkir
- `database/kopipark.sql`: impor database
- `geoserver/PANDUAN_GEOSERVER_WMS.md`: publikasi WMS

## Menjalankan dengan XAMPP
1. Aktifkan Apache dan MySQL pada XAMPP.
2. Salin folder `kopipark` ke `C:\xampp\htdocs\`.
3. Buka phpMyAdmin.
4. Import `database/kopipark.sql`.
5. Periksa konfigurasi `db.php` (default: localhost, root, password kosong).

URL lokal:
- Landing: `http://localhost/kopipark/index.php`
- Peta: `http://localhost/kopipark/peta.php`
- Laporan: `http://localhost/kopipark/laporan.php`

Pada workspace saat ini, folder berada di `C:\xampp\htdocs\Responsi\Script\kopipark`, sehingga URL lokalnya adalah:
- `http://localhost/Responsi/Script/kopipark/index.php`
- `http://localhost/Responsi/Script/kopipark/peta.php`
- `http://localhost/Responsi/Script/kopipark/laporan.php`

## Impor database
Pilih phpMyAdmin > Import > pilih `kopipark/database/kopipark.sql`. SQL membuat database `kopipark` dan tabel `laporan_coffeeshop`. Database awal sengaja kosong; tidak ada data coffee shop fiktif.

## GeoServer WMS
Ikuti `geoserver/PANDUAN_GEOSERVER_WMS.md`. Setelah layer diterbitkan, ubah konfigurasi `geoServerConfig` di `assets/js/peta.js` bila workspace/layer/URL lokal berbeda. Batas administrasi harus berasal dari SHP resmi Geoportal/instansi pemerintah dan file `.prj` harus dibaca dengan benar.

## Sumber data
- Data laporan titik coffee shop: crowdsourced/survei lapangan pengguna.
- Basemap: OpenStreetMap.
- Status juru parkir: informasi survei/laporan pengguna tentang ada atau tidaknya juru parkir di lokasi; bukan ketersediaan fasilitas parkir dan bukan atribut OSM.
- Batas administrasi: Geoportal DIY atau instansi pemerintah resmi yang dapat diverifikasi. Belum disertakan file SHP karena belum ditentukan lingkup file resmi secara lokal.

## Pengujian
1. Import SQL tanpa error.
2. Buka tiga URL dan pastikan Apache tidak menampilkan warning.
3. Tambahkan satu laporan nyata melalui modal. Klik Gunakan Lokasi Saya dan setujui izin geolocation, atau isi latitude dan longitude secara manual.
4. Pastikan koordinat muncul dan laporan tersimpan.
5. Buka peta dan laporannya muncul pada marker berwarna.
6. Uji filter Semua/Ada Juru Parkir/Tidak Ada Juru Parkir dan angka jumlahnya.
7. Buka laporan dan pastikan pencarian serta filter status berfungsi. Semua laporan diurutkan dari yang paling lama ke terbaru.
8. Uji tombol Edit dan Hapus pada laporan uji; perubahan status dan koordinat langsung tersimpan, dan penghapusan meminta konfirmasi.
9. Tunggu 8 detik atau buka halaman baru untuk memeriksa pembaruan otomatis.
10. Uji GetCapabilities dan WMS tile pada GeoServer.

## Koordinat dari Google Maps
Tempel link Google Maps di form laporan; link lengkap diproses di browser, sedangkan link pendek `maps.app.goo.gl` diurai melalui endpoint server yang hanya mengikuti redirect HTTPS di domain Google yang diizinkan. PHP cURL harus aktif. Koordinat titik tempat (`!3d...!4d...`) diprioritaskan di atas koordinat tengah tampilan peta (`@...`). Link yang hanya mengandung nama lokasi tanpa titik koordinat tetap memerlukan input koordinat manual.

## Edit dan hapus laporan
Pada halaman Laporan, tombol Edit membuka modal untuk mengubah nama, status juru parkir, dan koordinat. Hapus meminta konfirmasi. Timestamp laporan tetap menunjukkan waktu laporan awal. Tidak ada akun/login; sesuai pilihan proyek, semua pengunjung dapat mengedit atau menghapus laporan yang tampil. Endpoint menerima POST, memvalidasi data, memakai prepared statement, dan memeriksa token CSRF, tetapi perlindungan kepemilikan tidak diterapkan.

## Screenshot bukti praktikum
- Halaman landing dengan modal laporan terbuka
- Peta desktop dengan basemap, WMS, dan marker
- Peta mobile
- Filter dan popup
- Tabel laporan desktop/mobile
- phpMyAdmin tabel dan satu data uji nyata
- GeoServer workspace/store/layer/WMS preview
- DevTools request WMS dan `ambil_laporan.php`

## Hapus data uji
Tidak ada data uji bawaan. Jika data uji sementara pernah dimasukkan, hapus secara eksplisit:

```sql
USE kopipark;
DELETE FROM laporan_coffeeshop WHERE nama_coffeeshop LIKE '%TEST%';
```

## Keterbatasan
- GeoServer aktif lokal di port 8080 dan GetCapabilities global berhasil diuji. Workspace/layer `kopipark:batas_administrasi_diy` belum diterbitkan karena file SHP resmi DIY belum disediakan pada lingkungan ini, sehingga WMS belum dapat dinyatakan berhasil ditampilkan. Kode Leaflet memanggil WMS dan konfigurasi dapat disesuaikan setelah GeoServer dipublikasi.
- Database/MySQL lokal dan browser mobile belum dapat diverifikasi otomatis oleh AI jika layanan XAMPP tidak dijalankan.
