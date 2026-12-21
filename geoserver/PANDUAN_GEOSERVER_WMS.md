# Panduan GeoServer WMS KopiPark

## Prasyarat
- Java yang kompatibel dan GeoServer (direkomendasikan 2.24+)
- GeoServer dapat diakses di `http://localhost:8080/geoserver`
- File SHP batas administrasi DIY beserta `.shp`, `.dbf`, `.shx`, dan `.prj`

## Sumber data
Gunakan data batas administrasi resmi dari Geoportal Daerah Istimewa Yogyakarta atau data pemerintah daerah yang dapat diverifikasi. Unduh SHP resmi, catat lisensi, sumber, tahun, dan CRS. Jangan gunakan data palsu atau koordinat acak.

## Publikasi layer
1. Jalankan GeoServer dan buka `/geoserver/web/`.
2. Buat workspace: `kopipark`.
3. Tambahkan Store > Directory of spatial files (Shapefile).
4. Pilih workspace `kopipark`, nama store bebas, misalnya `batas_diy`.
5. Arahkan URL ke folder SHP yang berisi file SHP lengkap.
5. Publish layer, lalu pastikan CRS berasal dari file `.prj`.
6. Klik Compute from data dan Compute from native bounds.
7. Namai layer `batas_administrasi_diy`.
8. Aktifkan WMS pada page layer/WMS.
9. Preview ulang layer dengan OpenLayers.

## Uji
Buka GetCapabilities:

`http://localhost:8080/geoserver/kopipark/wms?service=WMS&version=1.1.0&request=GetCapabilities`

Pastikan `batas_administrasi_diy` atau nama layer yang dipilih benar-benar tercantum. Uji GetMap/OpenLayers dari GeoServer. Jika berhasil, URL dan nama layer pada `assets/js/peta.js` adalah:

- URL: `http://localhost:8080/geoserver/kopipark/wms`
- LAYER: `kopipark:batas_administrasi_diy`
- CRS: gunakan CRS asli dari layer, bukan tebakan

## Integrasi Leaflet
`peta.js` memanggil `L.tileLayer.wms(...)` sebagai layer aktif. Gunakan Network tab browser untuk memastikan request tile WMS ke URL GeoServer benar-benar terjadi. Aplikasi tetap dapat membuka basemap OSM tanpa GeoServer, tetapi lapisan GeoServer hanya dapat dinyatakan berhasil setelah WMS diterbitkan dan diuji.

## Status implementasi saat ini

Workspace `kopipark` dan layer `kopipark:batas_administrasi_diy` telah dibuat dan dipublikasikan. Sumber contoh adalah `batas_administrasi_diy.shp`, dikonversi dari GeoJSON geoBoundaries untuk provinsi Special Region of Yogyakarta.

Verifikasi berhasil:

- `GetCapabilities`: HTTP 200
- `GetMap`: HTTP 200, format `image/png`
- Leaflet memuat layer `kopipark:batas_administrasi_diy`
