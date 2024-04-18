<?php
    include('connection.php');
    //Bahgian ini untuk daftar masuk pengguna  //

    $TeacherID =$_POST["TeacherID"];
    $TeacherName =$_POST["TeacherName"];
    $HouseID =$_POST["HouseID"];
    $Password =$_POST["Password"];
    $sql = "insert into houseteachers values('$TeacherID','$TeacherName','$HouseID','$Password')";
    $result = mysqli_query($connection , $sql);
    if ($result)
        //Bahagian untuk pop-up signup//
        echo  "<script>alert('Berjaya signup')</script>";
    else
       echo "<script>alert('Tidak berjaya signup')</script>";
    
    echo "<script>window.location='index.php'</script>";
  

?>