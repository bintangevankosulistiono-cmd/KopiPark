<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Peta - KopiPark</title>
  <link rel="icon" type="image/png" href="assets/images/logo-kopipark.png?v=3">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet.fullscreen@1.0.2/Control.FullScreen.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="map-page">
  <nav class="site-navbar map-navbar" aria-label="Navigasi utama">
    <a class="site-brand" href="index.php"><img class="brand-logo" src="assets/images/logo-kopipark.png?v=3" alt=""><span>KopiPark</span></a>
    <div class="site-nav-links">
      <a href="index.php">Halaman Utama</a>
      <a class="active" href="peta.php" aria-current="page">Peta</a>
      <a href="laporan.php">Laporan</a>
    </div>
  </nav>
  <div id="map" aria-label="Peta persebaran coffee shop"></div>

  <div class="map-filter panel-control" role="group" aria-label="Filter lokasi">
    <button type="button" class="filter-button active" data-filter="semua">Semua <span id="countSemua">0</span></button>
    <button type="button" class="filter-button" data-filter="ada">Ada Juru Parkir <span id="countAda">0</span></button>
    <button type="button" class="filter-button" data-filter="tidak_ada">Tidak Ada Juru Parkir <span id="countTidakAda">0</span></button>
  </div>

  <div class="map-legend panel-control">
    <span><img class="legend-marker" src="assets/images/marker-parking-red.png?v=3" alt="">Ada Juru Parkir <strong id="legendAda">0</strong></span>
    <span><img class="legend-marker" src="assets/images/marker-no-parking-green.png?v=3" alt="">Tidak Ada Juru Parkir <strong id="legendTidakAda">0</strong></span>
    <span><i class="legend-wms" aria-hidden="true"></i>Batas Administrasi DIY</span>
  </div>

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
  <script src="https://unpkg.com/leaflet.fullscreen@1.0.2/Control.FullScreen.js"></script>
  <script src="assets/js/peta.js"></script>
</body>
</html>
