<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/db.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
$search = trim((string) ($_GET['q'] ?? ''));
$status = trim((string) ($_GET['status'] ?? ''));

$sql = 'SELECT id, nama_coffeeshop, status_parkir, latitude, longitude, created_at
        FROM laporan_coffeeshop WHERE 1=1';
$params = [];
$types = '';

if ($search !== '') {
    $sql .= ' AND nama_coffeeshop LIKE ?';
    $params[] = '%' . $search . '%';
    $types .= 's';
}
if (in_array($status, ['ada', 'tidak_ada'], true)) {
    $sql .= ' AND status_parkir = ?';
    $params[] = $status;
    $types .= 's';
}
$sql .= ' ORDER BY created_at ASC, id ASC';

$statement = $mysqli->prepare($sql);
if ($params) {
    $statement->bind_param($types, ...$params);
}
$statement->execute();
$result = $statement->get_result();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Semua Laporan - KopiPark</title>
  <link rel="icon" type="image/png" href="assets/images/logo-kopipark.png?v=3">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="report-page">
  <nav class="site-navbar" aria-label="Navigasi utama">
    <a class="site-brand" href="index.php"><img class="brand-logo" src="assets/images/logo-kopipark.png?v=3" alt=""><span>KopiPark</span></a>
    <div class="site-nav-links">
      <a href="index.php">Halaman Utama</a>
      <a href="peta.php">Peta</a>
      <a class="active" href="laporan.php" aria-current="page">Laporan</a>
    </div>
  </nav>
  <main class="container-fluid report-shell">
    <h1 class="report-title">Semua Laporan</h1>
    <input type="hidden" id="csrfToken" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <form class="report-tools" method="get">
      <input class="form-control" type="search" name="q" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>" placeholder="Cari nama coffee shop">
      <select class="form-select" name="status" aria-label="Filter status juru parkir">
        <option value="">Semua status</option>
        <option value="ada" <?= $status === 'ada' ? 'selected' : '' ?>>Ada Juru Parkir</option>
        <option value="tidak_ada" <?= $status === 'tidak_ada' ? 'selected' : '' ?>>Tidak Ada Juru Parkir</option>
      </select>
      <button class="btn btn-kopi" type="submit">Cari</button>
    </form>

    <div class="table-responsive report-table-wrap">
      <table class="table table-striped align-middle mb-0">
        <thead>
          <tr>
            <th>No.</th>
            <th>Nama Coffee Shop</th>
            <th>Status Juru Parkir</th>
            <th>Koordinat</th>
            <th>Waktu Laporan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php $number = 1; ?>
        <?php while ($row = $result->fetch_assoc()) : ?>
          <tr>
            <td><?= $number++ ?></td>
            <td><?= htmlspecialchars($row['nama_coffeeshop'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
              <?php if ($row['status_parkir'] === 'ada') : ?>
                <span class="status-badge status-ada">Ada Juru Parkir</span>
              <?php else : ?>
                <span class="status-badge status-tidak-ada">Tidak Ada Juru Parkir</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars((string) $row['latitude'], ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars((string) $row['longitude'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($row['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
            <td class="report-actions">
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary edit-report-button"
                data-id="<?= (int) $row['id'] ?>"
                data-name="<?= htmlspecialchars($row['nama_coffeeshop'], ENT_QUOTES, 'UTF-8') ?>"
                data-status="<?= htmlspecialchars($row['status_parkir'], ENT_QUOTES, 'UTF-8') ?>"
                data-latitude="<?= htmlspecialchars((string) $row['latitude'], ENT_QUOTES, 'UTF-8') ?>"
                data-longitude="<?= htmlspecialchars((string) $row['longitude'], ENT_QUOTES, 'UTF-8') ?>"
              >Edit</button>
              <button
                type="button"
                class="btn btn-sm btn-outline-danger delete-report-button"
                data-id="<?= (int) $row['id'] ?>"
                data-name="<?= htmlspecialchars($row['nama_coffeeshop'], ENT_QUOTES, 'UTF-8') ?>"
              >Hapus</button>
            </td>
          </tr>
        <?php endwhile; ?>
        <?php if ($number === 1) : ?>
          <tr><td colspan="6" class="text-center py-4">Belum ada laporan.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

  <div class="modal fade" id="editReportModal" tabindex="-1" aria-labelledby="editReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title fs-5" id="editReportModalLabel">Edit Laporan</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form id="editReportForm" novalidate>
          <div class="modal-body">
            <input type="hidden" name="id" id="editReportId">
            <div class="mb-3">
              <label for="editReportName" class="form-label">Nama coffee shop</label>
              <input type="text" class="form-control" id="editReportName" name="nama_coffeeshop" maxlength="120" required>
              <div class="invalid-feedback">Nama wajib diisi, maksimal 120 karakter.</div>
            </div>
            <div class="mb-3">
              <label for="editReportStatus" class="form-label">Status juru parkir</label>
              <select class="form-select" id="editReportStatus" name="status_parkir" required>
                <option value="ada">Ada Juru Parkir</option>
                <option value="tidak_ada">Tidak Ada Juru Parkir</option>
              </select>
            </div>
            <div class="coordinate-grid">
              <div>
                <label for="editReportLatitude" class="form-label">Latitude</label>
                <input type="number" class="form-control" id="editReportLatitude" name="latitude" min="-90" max="90" step="any" required>
                <div class="invalid-feedback">Latitude harus antara -90 dan 90.</div>
              </div>
              <div>
                <label for="editReportLongitude" class="form-label">Longitude</label>
                <input type="number" class="form-control" id="editReportLongitude" name="longitude" min="-180" max="180" step="any" required>
                <div class="invalid-feedback">Longitude harus antara -180 dan 180.</div>
              </div>
            </div>
            <p id="editReportMessage" class="location-status" role="status"></p>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-kopi w-100" id="saveReportButton">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="deleteReportModal" tabindex="-1" aria-labelledby="deleteReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title fs-5" id="deleteReportModalLabel">Hapus Laporan</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="deleteReportId">
          <p>Hapus laporan <strong id="deleteReportName"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
          <p id="deleteReportMessage" class="location-status" role="status"></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-danger" id="confirmDeleteReport">Ya, Hapus</button>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/laporan.js"></script>
</body>
</html>
<?php
$statement->close();
$mysqli->close();
