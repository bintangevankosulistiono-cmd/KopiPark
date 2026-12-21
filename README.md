# KopiPark

## Nama dan Deskripsi Produk

**Nama produk:** KopiPark

**Deskripsi produk:** KopiPark adalah aplikasi WebGIS untuk membantu pengguna menemukan coffee shop di Yogyakarta beserta informasi status juru parkir. Pengguna dapat menambahkan laporan lokasi, melihat sebaran coffee shop pada peta, menyaring lokasi berdasarkan status `Ada Juru Parkir` atau `Tidak Ada Juru Parkir`, serta mengelola laporan melalui tabel data. Koordinat dapat diperoleh dari lokasi pengguna, tautan Google Maps, atau input manual.

## Teknologi Pembangunan Produk

- HTML5 dan CSS3
- Bootstrap 5.3
- JavaScript
- Leaflet JS 1.9.4
- Leaflet MarkerCluster
- Leaflet Fullscreen
- PHP 8 dengan ekstensi mysqli
- MySQL/MariaDB
- GeoServer WMS
- OpenStreetMap sebagai basemap
- XAMPP (Apache dan MySQL)

## Sumber Data

1. **Data laporan coffee shop:** laporan pengguna/survei lapangan.
2. **Nama dan status coffee shop:** data hasil pengumpulan laporan pengguna.
3. **Koordinat:** geolocation browser, tautan Google Maps, atau input koordinat pengguna.
4. **Basemap:** OpenStreetMap.
5. **Batas administrasi:** Geoportal DIY atau instansi pemerintah daerah resmi yang dapat diverifikasi. SHP resmi harus dilengkapi `.shp`, `.dbf`, `.shx`, dan `.prj`, serta dicatat sumber dan tahunnya.

Status juru parkir merupakan laporan pengguna, bukan ketersediaan fasilitas parkir umum dan bukan atribut OpenStreetMap.

## Komponen Penting Produk

Komponen berikut disertakan sebagai bukti implementasi, pengujian, dan penyajian:

| Komponen | Bukti pada aplikasi |
| --- | --- |
| Landing page | Logo, navigasi, dan akses menuju peta serta laporan |
| Tambah laporan | Nama coffee shop, status juru parkir, geolocation, Google Maps, dan koordinat manual |
| Peta interaktif | Leaflet, zoom, fullscreen, marker, popup, cluster, dan filter |
| Pemisahan status | Marker merah untuk Ada Juru Parkir dan marker hijau untuk Tidak Ada Juru Parkir |
| WMS | Lapisan batas administrasi dari GeoServer |
| Manajemen laporan | Pencarian, filter status, edit, dan hapus |
| Penyimpanan data | MySQL/MariaDB dengan prepared statement |
| API laporan | `ambil_laporan.php` mengirim data JSON untuk peta |
| Keamanan dasar | Validasi server, prepared statement, CSRF pada edit/hapus, dan pembatasan jenis laporan |

## Struktur Direktori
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

## Poster A3

Buat poster A3 dengan ukuran **297 x 420 mm**, berorientasi portrait, dengan memuat komponen berikut:

1. Nama dan logo produk.
2. Gambaran singkat/deskripsi produk.
3. Masalah yang diselesaikan dan tujuan WebGIS.
4. Teknologi pembangun produk.
5. Sumber data dan metode pengumpulan data.
6. Screenshot antarmuka utama:
   - halaman landing;
   - peta dengan marker dan legenda;
   - filter status;
   - tabel laporan;
   - modal tambah/edit laporan.
7. Alur penggunaan singkat dari penambahan laporan hingga tampil di peta.
8. Informasi lapisan peta, basemap, marker, dan WMS.
9. Status implementasi proyek dan pengembangan lanjutan.
10. Nama anggota kelompok dan sumber data terverifikasi.

Poster wajib disusun secara digital dan dikumpulkan dengan format PDF, bila dosen juga meminta format lain maka sertakan format sesuai arahan dosen.

## Tangkapan Layar

### Halaman Landing

![Halaman landing KopiPark](docs/screenshots/01-landing.png)

### Peta Interaktif Desktop

![Peta KopiPark desktop](docs/screenshots/02-peta.png)

### Halaman Laporan

![Halaman laporan KopiPark](docs/screenshots/03-laporan.png)

### Peta Interaktif Mobile

![Peta KopiPark mobile](docs/screenshots/04-peta-mobile.png)

### Bukti WMS GetMap

![Batas administrasi DIY dari WMS GeoServer](docs/screenshots/05-wms-getmap.png)

### Peta dengan Lapisan WMS Aktif

![Peta KopiPark dengan WMS batas administrasi DIY](docs/screenshots/06-peta-wms.png)

### Legenda Peta dengan Jumlah Dinamis

Legenda marker diperbarui otomatis setiap laporan dimuat atau berubah. Jumlah Ada Juru Parkir dan Tidak Ada Juru Parkir berasal dari data MySQL melalui `ambil_laporan.php`.

![Legenda peta dengan jumlah laporan](docs/screenshots/07-peta-legenda-dinamis.png)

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
Ikuti `geoserver/PANDUAN_GEOSERVER_WMS.md`. Workspace `kopipark` dan layer `batas_administrasi_diy` telah diterbitkan serta diuji.

### Bukti WMS berhasil
- `GetCapabilities` mengembalikan HTTP 200 dan memuat `kopipark:batas_administrasi_diy`.
- `GetMap` mengembalikan gambar PNG berisi batas Daerah Istimewa Yogyakarta.
- Bukti visual GetMap: [05-wms-getmap.png](docs/screenshots/05-wms-getmap.png)
- Konfigurasi aktif ada pada `geoServerConfig` di `assets/js/peta.js`.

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

