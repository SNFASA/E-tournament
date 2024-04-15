<?php 
    $host = "localhost" ;
    $user = 'root';
    $password = '';
    $database ='e-curriculum';

    $sambungan = mysqli_connect($host, $user,$password ,$database)
    or die('ERROR 404 : disconnection with xampp databse server ');
    
?> 