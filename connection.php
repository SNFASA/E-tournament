<?php 
$connection = mysqli_init();
mysqli_ssl_set($connection,NULL,NULL, "{path to CA cert}", NULL, NULL);
mysqli_real_connect($connection, "e-tournament.mysql.database.azure.com", "syednabil", "Neil@nabil15", "e-tournament", 3306, MYSQLI_CLIENT_SSL);
or error_reporting(E_ALL); ini_set('display_errors', 1);
    
?>

