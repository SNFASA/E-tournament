<?php
$host = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? 'localhost');
$user = getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? 'root');
$pass = getenv('DB_PASSWORD') ?: ($_ENV['DB_PASSWORD'] ?? '');
$db   = getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? 'e-tournament');
$port = (int)(getenv('DB_PORT') ?: ($_ENV['DB_PORT'] ?? 3306));

$connection = mysqli_connect($host, $user, $pass, $db, $port);

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Keep $conn as an alias in case other pages use $conn
$conn = $connection;
?>
