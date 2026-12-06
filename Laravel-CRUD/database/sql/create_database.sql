-- Uruchom jako root w MySQL (user composer_mvc nie ma prawa CREATE DATABASE):
CREATE DATABASE IF NOT EXISTS laravel_crud
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

GRANT ALL PRIVILEGES ON laravel_crud.* TO 'composer_mvc'@'localhost';
GRANT ALL PRIVILEGES ON laravel_crud.* TO 'composer_mvc'@'127.0.0.1';
FLUSH PRIVILEGES;
