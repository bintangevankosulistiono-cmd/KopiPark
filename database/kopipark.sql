CREATE DATABASE IF NOT EXISTS kopipark
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE kopipark;

CREATE TABLE IF NOT EXISTS laporan_coffeeshop (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_coffeeshop VARCHAR(120) NOT NULL,
  status_parkir ENUM('ada', 'tidak_ada') NOT NULL,
  latitude DECIMAL(10,7) NOT NULL,
  longitude DECIMAL(10,7) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_status_parkir (status_parkir),
  INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
