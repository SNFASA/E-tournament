<?php 
    $host = "localhost" ;
    $user = 'root';
    $password = '';
    $database ='e-tournament';

    $connection = mysqli_connect($host, $user,$password ,$database)
    or die('ERROR 404 : disconnection with xampp databse server ');
    
?>