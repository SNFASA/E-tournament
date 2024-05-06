<?php 
    $host = "localhost" ;
    $user = 'root';
    $password = '';
    $database ='e-tournament';

    $connection = mysqli_connect($host, $user,$password ,$database)
    or error_reporting(E_ALL); ini_set('display_errors', 1);
    
?>