<?php 
    $host = "localhost" ;
    $user = 'root';
    $password = '';
    $database ='e-curriculum';

    $sambungan = mysqli_connect($host, $user,$password ,$database)
    or die('Sambungan Gagal');
    
?> 