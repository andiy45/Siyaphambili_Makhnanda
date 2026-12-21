<?php
// Set these environment variables on the server. Do not commit real credentials.
$hostname = getenv('DB_HOST') ?: 'YOUR_DB_HOST';
$username = getenv('DB_USER') ?: 'YOUR_DB_USER';
$password = getenv('DB_PASSWORD') ?: 'YOUR_DB_PASSWORD';
$dbname = getenv('DB_NAME') ?: 'YOUR_DB_NAME';

if ($hostname === 'YOUR_DB_HOST' || $username === 'YOUR_DB_USER' ||
    $password === 'YOUR_DB_PASSWORD' || $dbname === 'YOUR_DB_NAME') {
    error_log('Database configuration is incomplete.');
    http_response_code(503);
    exit('Database is temporarily unavailable.');
}

try {
    $conn = @new mysqli($hostname, $username, $password, $dbname);
    if ($conn->connect_error) {
        throw new RuntimeException('Database connection failed.');
    }
} catch (Throwable $e) {
    error_log('Database connection failed.');
    http_response_code(503);
    exit('Database is temporarily unavailable.');
}
?>
