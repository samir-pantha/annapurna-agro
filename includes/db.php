<?php
// Annapurna Agro Industries - Database Connection
// Using PDO for security (prepared statements, exceptions)

$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'annapurna_agro';
$username = getenv('DB_USER') ?: 'agro_user';
$password = getenv('DB_PASSWORD') ?: '';

$dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // In production, log this error instead of displaying
    error_log("Database connection failed: " . $e->getMessage());
    die('Database connection failed. Please try again later.');
}
