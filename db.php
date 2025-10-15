<?php
// Koneksi menggunakan MySQL (pdo_mysql) karena driver SQLite tidak tersedia.
// Konfigurasi bisa diatur via environment variables: DB_HOST, DB_NAME, DB_USER, DB_PASS

$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbName = getenv('DB_NAME') ?: 'library_db';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';
$charset = 'utf8mb4';

function connectPDO($host, $dbname, $user, $pass, $charset) {
    $dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
}

try {
    try {
        $pdo = connectPDO($dbHost, $dbName, $dbUser, $dbPass, $charset);
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Unknown database') !== false) {
            // Buat database jika belum ada, kemudian koneksi ulang
            $pdoTmp = new PDO("mysql:host={$dbHost};charset={$charset}", $dbUser, $dbPass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            $pdoTmp->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo = connectPDO($dbHost, $dbName, $dbUser, $dbPass, $charset);
        } else {
            throw $e;
        }
    }
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
}

?>