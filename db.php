<?php
// Database connection for HopeRise Foundation.
// Local XAMPP defaults are shown below. Replace credentials for your live host.
declare(strict_types=1);
$DB_HOST = 'localhost';
$DB_NAME = 'hoperise_db';
$DB_USER = 'root';
$DB_PASS = ''; // XAMPP default only; use the credentials from your hosting provider online.

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
         PDO::ATTR_EMULATE_PREPARES => false]
    );
} catch (Throwable $e) {
    http_response_code(500);
    error_log('HopeRise database connection failed: ' . $e->getMessage());
    exit('The website is temporarily unable to process this request. Please try again later.');
}
