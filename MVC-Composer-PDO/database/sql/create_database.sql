-- Uruchom jako root w MySQL:
CREATE DATABASE IF NOT EXISTS composer_mvc_pdo
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

GRANT ALL PRIVILEGES ON composer_mvc_pdo.* TO 'composer_mvc'@'localhost';
FLUSH PRIVILEGES;
