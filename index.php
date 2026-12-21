<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>KopiPark</title>
  <link rel="icon" type="image/png" href="assets/images/logo-kopipark.png?v=3">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="landing-page">
  <nav class="site-navbar" aria-label="Navigasi utama">
    <a class="site-brand" href="index.php"><img class="brand-logo" src="assets/images/logo-kopipark.png?v=3" alt=""><span>KopiPark</span></a>
    <div class="site-nav-links">
      <a class="active" href="index.php" aria-current="page">Halaman Utama</a>
      <a href="peta.php">Peta</a>
      <a href="laporan.php">Laporan</a>
    </div>
  </nav>
  <main class="landing-shell">
    <h1 class="visually-hidden">KopiPark</h1>
    <img class="landing-logo" src="assets/images/logo-kopipark.png?v=3" alt="Logo KopiPark - Coffee and Parking Map">
    <p class="landing-title"></p>
    <div class="landing-actions">
      <button class="btn btn-kopi" type="button" data-bs-toggle="modal" data-bs-target="#laporanModal">
        Tambah Laporan
      </button>
      <a class="btn btn-outline-kopi" href="peta.php">Lihat Peta</a>
    </div>
  </main>

  <div class="modal fade" id="laporanModal" tabindex="-1" aria-labelledby="laporanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title fs-5" id="laporanModalLabel">Tambah Laporan</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form id="laporanForm" novalidate>
          <div class="modal-body">
            <div class="mb-3">
              <label for="namaCoffeeShop" class="form-label">Nama coffee shop</label>
              <input type="text" class="form-control" id="namaCoffeeShop" name="nama_coffeeshop" maxlength="120" required>
              <div class="invalid-feedback">Nama coffee shop wajib diisi.</div>
            </div>
            <div class="mb-3">
              <label for="statusParkir" class="form-label">Status juru parkir</label>
              <select class="form-select" id="statusParkir" name="status_parkir" required>
                <option value="">Pilih status juru parkir</option>
                <option value="ada">Ada Juru Parkir</option>
                <option value="tidak_ada">Tidak Ada Juru Parkir</option>
              </select>
              <div class="invalid-feedback">Pilih status juru parkir.</div>
            </div>
            <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off" aria-hidden="true">
            <button type="button" id="lokasiButton" class="btn btn-outline-kopi w-100">Gunakan Lokasi Saya</button>
            <p class="location-reminder">Pastikan Anda berada di lokasi coffee shop saat mengambil koordinat.</p>
            <p id="lokasiPesan" class="location-status" role="status"></p>
            <div class="google-maps-input">
              <label for="googleMapsLink" class="form-label">Atau tempel link Google Maps</label>
              <div class="input-group">
                <input type="text" class="form-control" id="googleMapsLink" inputmode="url" placeholder="https://www.google.com/maps/...">
                <button type="button" id="googleMapsButton" class="btn btn-outline-secondary">Isi Koordinat</button>
              </div>
              <div class="form-text">Tempel tautan Google Maps, termasuk tautan pendek, untuk mengisi koordinat.</div>
              <p id="googleMapsPesan" class="location-status" role="status"></p>
            </div>
            <div class="coordinate-divider"><span>atau masukkan koordinat secara manual</span></div>
            <div class="coordinate-grid">
              <div>
                <label for="latitude" class="form-label">Latitude</label>
                <input type="number" class="form-control" id="latitude" name="latitude" min="-90" max="90" step="any" placeholder="-7.797200" required>
                <div class="invalid-feedback">Masukkan latitude antara -90 dan 90.</div>
              </div>
              <div>
                <label for="longitude" class="form-label">Longitude</label>
                <input type="number" class="form-control" id="longitude" name="longitude" min="-180" max="180" step="any" placeholder="110.368800" required>
                <div class="invalid-feedback">Masukkan longitude antara -180 dan 180.</div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" id="kirimButton" class="btn btn-kopi w-100">Kirim Laporan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
