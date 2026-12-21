const map = L.map('map', {
  fullscreenControl: true,
  fullscreenControlOptions: { position: 'topleft' }
}).setView([-7.7972, 110.3688], 12);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  maxZoom: 19,
  attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

const geoServerConfig = {
  enabled: true,
  url: 'http://localhost:8080/geoserver/kopipark/wms',
  layers: 'kopipark:batas_administrasi_diy',
  format: 'image/png',
  transparent: true,
  version: '1.1.0'
};

if (geoServerConfig.enabled) {
  const wmsLayer = L.tileLayer.wms(geoServerConfig.url, {
    layers: geoServerConfig.layers,
    format: geoServerConfig.format,
    transparent: geoServerConfig.transparent,
    version: geoServerConfig.version,
    attribution: 'Batas administrasi DIY: geoBoundaries/OpenStreetMap',
    styles: 'kopipark_boundary'
  });
  wmsLayer.addTo(map);
}

const coffeeMarkerLayer = L.markerClusterGroup();
map.addLayer(coffeeMarkerLayer);
let reports = [];
let activeFilter = 'semua';

function statusLabel(status) {
  return status === 'ada' ? 'Ada Juru Parkir' : 'Tidak Ada Juru Parkir';
}

function markerIcon(status) {
  const iconUrl = status === 'ada'
    ? 'assets/images/marker-parking-red.png?v=3'
    : 'assets/images/marker-no-parking-green.png?v=3';
  return L.icon({
    iconUrl,
    iconSize: [42, 42],
    iconAnchor: [21, 40],
    popupAnchor: [0, -40],
    className: 'kopipark-symbol'
  });
}

function escapeHtml(value) {
  const element = document.createElement('div');
  element.textContent = String(value);
  return element.innerHTML;
}

function updateMarkers() {
  coffeeMarkerLayer.clearLayers();
  const counts = { semua: reports.length, ada: 0, tidak_ada: 0 };

  reports.forEach((report) => {
    counts[report.status_parkir] += 1;
    if (activeFilter !== 'semua' && report.status_parkir !== activeFilter) {
      return;
    }
    const marker = L.marker(
      [report.latitude, report.longitude],
      { icon: markerIcon(report.status_parkir) }
    );
    marker.bindPopup(
      `<strong>${escapeHtml(report.nama_coffeeshop)}</strong><br>` +
      `Status juru parkir: ${statusLabel(report.status_parkir)}<br>` +
      `Koordinat: ${Number(report.latitude).toFixed(6)}, ${Number(report.longitude).toFixed(6)}`
    );
    coffeeMarkerLayer.addLayer(marker);
  });

  document.getElementById('countSemua').textContent = counts.semua;
  document.getElementById('countAda').textContent = counts.ada;
  document.getElementById('countTidakAda').textContent = counts.tidak_ada;
  document.getElementById('legendAda').textContent = counts.ada;
  document.getElementById('legendTidakAda').textContent = counts.tidak_ada;
}

async function loadReports() {
  try {
    const response = await fetch('ambil_laporan.php', { headers: { 'Accept': 'application/json' } });
    if (!response.ok) throw new Error('Data laporan gagal dimuat.');
    const result = await response.json();
    if (!result.success) throw new Error('Data laporan tidak tersedia.');
    reports = result.data.filter((report) =>
      Number.isFinite(report.latitude) &&
      Number.isFinite(report.longitude) &&
      ['ada', 'tidak_ada'].includes(report.status_parkir)
    );
    updateMarkers();
  } catch (error) {
    console.error(error);
  }
}

document.querySelectorAll('.filter-button').forEach((button) => {
  button.addEventListener('click', () => {
    activeFilter = button.dataset.filter;
    document.querySelectorAll('.filter-button').forEach((item) => item.classList.remove('active'));
    button.classList.add('active');
    updateMarkers();
  });
});

loadReports();
setInterval(loadReports, 8000);
