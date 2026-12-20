<?php

declare(strict_types=1);

$host = 'localhost';
$database = 'playwright_learning';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$database};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $exception) {
    http_response_code(500);
    exit('Nie można połączyć się z bazą danych. Sprawdź, czy MySQL działa i czy zaimportowano bazę playwright_learning.');
}
