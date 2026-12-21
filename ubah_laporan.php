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

$csrfToken = (string) ($_POST['csrf_token'] ?? '');
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrfToken)) {
    json_response(403, ['success' => false, 'message' => 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.']);
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$nama = trim((string) ($_POST['nama_coffeeshop'] ?? ''));
$status = trim((string) ($_POST['status_parkir'] ?? ''));
$latitudeText = trim((string) ($_POST['latitude'] ?? ''));
$longitudeText = trim((string) ($_POST['longitude'] ?? ''));
$namaLength = function_exists('mb_strlen') ? mb_strlen($nama, 'UTF-8') : strlen($nama);

if ($id === false || $id < 1) {
    json_response(422, ['success' => false, 'message' => 'ID laporan tidak valid.']);
}
if ($nama === '' || $namaLength > 120) {
    json_response(422, ['success' => false, 'message' => 'Nama wajib diisi dan maksimal 120 karakter.']);
}
if (!in_array($status, ['ada', 'tidak_ada'], true)) {
    json_response(422, ['success' => false, 'message' => 'Status juru parkir tidak valid.']);
}
if (
    $latitudeText === '' || $longitudeText === '' ||
    !is_numeric($latitudeText) || !is_numeric($longitudeText)
) {
    json_response(422, ['success' => false, 'message' => 'Latitude dan longitude harus berupa angka.']);
}

$latitude = (float) $latitudeText;
$longitude = (float) $longitudeText;
if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
    json_response(422, ['success' => false, 'message' => 'Koordinat berada di luar rentang yang diperbolehkan.']);
}

require_once __DIR__ . '/db.php';

$exists = $mysqli->prepare('SELECT id FROM laporan_coffeeshop WHERE id = ?');
$exists->bind_param('i', $id);
$exists->execute();
$record = $exists->get_result()->fetch_assoc();
$exists->close();
if (!$record) {
    json_response(404, ['success' => false, 'message' => 'Laporan tidak ditemukan.']);
}

$statement = $mysqli->prepare(
    'UPDATE laporan_coffeeshop
     SET nama_coffeeshop = ?, status_parkir = ?, latitude = ?, longitude = ?
     WHERE id = ?'
);
$statement->bind_param('ssddi', $nama, $status, $latitude, $longitude, $id);
$statement->execute();
$statement->close();
$mysqli->close();

json_response(200, ['success' => true, 'message' => 'Laporan berhasil diperbarui.']);
