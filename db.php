<?php
declare(strict_types=1);

// Default konfigurasi pengembangan XAMPP.
$db_host = 'localhost';
$db_user = 'root';
$db_password = '';
$db_name = 'kopipark';

// Ubah tiga nilai di atas jika konfigurasi MySQL/MariaDB lokal berbeda.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $mysqli = new mysqli($db_host, $db_user, $db_password, $db_name);
    $mysqli->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa konfigurasi db.php dan pastikan MySQL/MariaDB berjalan.');
}
