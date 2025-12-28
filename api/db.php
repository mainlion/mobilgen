<?php
/**
 * Secure MySQL Connection File
 * For your phone-business card system.
 */

$DB_HOST = "localhost";      // your database host
$DB_USER = "shopinson_db";
$DB_PASS = "Ii-h0(jb8[t_HTX(";
$DB_NAME = "shopinson_db";

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die(json_encode([
        "error" => "Database connection failed",
        "details" => $e->getMessage()
    ]));
}
?>
