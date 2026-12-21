<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');

function json_response(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(405, ['success' => false, 'message' => 'Metode tidak diperbolehkan.']);
}

// Honeypot sederhana: robot biasanya mengisi lapangan tersembunyi ini.
if (!empty($_POST['website'] ?? '')) {
    json_response(400, ['success' => false, 'message' => 'Permintaan ditolak.']);
}

$now = time();
if (isset($_SESSION['laporan_terakhir']) && ($now - (int) $_SESSION['laporan_terakhir']) < 3) {
    json_response(429, ['success' => false, 'message' => 'Tunggu beberapa saat sebelum mengirim laporan lagi.']);
}

$nama = trim((string) ($_POST['nama_coffeeshop'] ?? ''));
$status = trim((string) ($_POST['status_parkir'] ?? ''));
$latitudeText = trim((string) ($_POST['latitude'] ?? ''));
$longitudeText = trim((string) ($_POST['longitude'] ?? ''));

$namaLength = function_exists('mb_strlen') ? mb_strlen($nama, 'UTF-8') : strlen($nama);
if ($nama === '' || $namaLength > 120) {
    json_response(422, ['success' => false, 'message' => 'Nama coffee shop wajib diisi dan maksimal 120 karakter.']);
}
if (!in_array($status, ['ada', 'tidak_ada'], true)) {
    json_response(422, ['success' => false, 'message' => 'Status juru parkir tidak valid.']);
}
if (
    $latitudeText === '' || $longitudeText === '' ||
    !is_numeric($latitudeText) || !is_numeric($longitudeText)
) {
    json_response(422, ['success' => false, 'message' => 'Koordinat latitude dan longitude belum valid.']);
}

$latitude = (float) $latitudeText;
$longitude = (float) $longitudeText;
if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
    json_response(422, ['success' => false, 'message' => 'Koordinat berada di luar rentang yang diperbolehkan.']);
}

require_once __DIR__ . '/db.php';

$statement = $mysqli->prepare(
    'INSERT INTO laporan_coffeeshop (nama_coffeeshop, status_parkir, latitude, longitude)
     VALUES (?, ?, ?, ?)'
);
$statement->bind_param('ssdd', $nama, $status, $latitude, $longitude);
$statement->execute();
$id = $statement->insert_id;
$statement->close();
$mysqli->close();

$_SESSION['laporan_terakhir'] = $now;
json_response(201, [
    'success' => true,
    'message' => 'Laporan berhasil dikirim.',
    'id' => $id
]);
