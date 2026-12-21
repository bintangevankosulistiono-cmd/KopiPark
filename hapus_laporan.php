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
if ($id === false || $id < 1) {
    json_response(422, ['success' => false, 'message' => 'ID laporan tidak valid.']);
}

require_once __DIR__ . '/db.php';

$statement = $mysqli->prepare('DELETE FROM laporan_coffeeshop WHERE id = ?');
$statement->bind_param('i', $id);
$statement->execute();
$deleted = $statement->affected_rows;
$statement->close();
$mysqli->close();

if ($deleted !== 1) {
    json_response(404, ['success' => false, 'message' => 'Laporan tidak ditemukan.']);
}

json_response(200, ['success' => true, 'message' => 'Laporan berhasil dihapus.']);
