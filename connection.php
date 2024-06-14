<?php 
$host = "e-tournament.mysql.database.azure.com";
$username = "syednabil";
$password = "Neil@nabil15";
$dbname = "e-tournament";
$port = 3306;

// Buat sambungan
$connenction = new mysqli($host, $username, $password, $dbname, $port);

// Periksa sambungan
if ($connection->connect_error) {
    die("Sambungan gagal: " . $connection->connect_error);
}
echo "Sambungan berjaya";
?>
