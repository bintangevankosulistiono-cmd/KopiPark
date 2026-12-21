<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';

$data = [];
$result = $mysqli->query(
    'SELECT id, nama_coffeeshop, status_parkir, latitude, longitude, created_at
     FROM laporan_coffeeshop
     ORDER BY created_at DESC, id DESC'
);

while ($row = $result->fetch_assoc()) {
    $data[] = [
        'id' => (int) $row['id'],
        'nama_coffeeshop' => $row['nama_coffeeshop'],
        'status_parkir' => $row['status_parkir'],
        'latitude' => (float) $row['latitude'],
        'longitude' => (float) $row['longitude'],
        'created_at' => $row['created_at']
    ];
}

$result->close();
$mysqli->close();
echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE);
