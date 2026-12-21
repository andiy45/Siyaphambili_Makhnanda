<?php
// Configure these environment variables on the server, never in source control.
$hostname = getenv('DB_HOST');
$username = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$dbname = getenv('DB_NAME');

if ($hostname === false || $hostname === '' || $username === false || $username === '' ||
    $password === false || $password === '' || $dbname === false || $dbname === '') {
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
