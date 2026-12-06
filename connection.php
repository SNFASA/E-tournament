<?php
$host     = getenv('DB_HOST') ?: $_ENV['DB_HOST'] ?? '';
$username = getenv('DB_USER') ?: $_ENV['DB_USER'] ?? '';
$password = getenv('DB_PASSWORD') ?: $_ENV['DB_PASSWORD'] ?? '';
$dbname   = getenv('DB_NAME') ?: $_ENV['DB_NAME'] ?? 'e-tournament';
$port     = (int)(getenv('DB_PORT') ?: $_ENV['DB_PORT'] ?? 3306);

if (empty($host)) {
    die("Configuration error: DB_HOST environment variable is missing in Coolify.");
}

$conn = mysqli_connect($host, $username, $password, $dbname, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
