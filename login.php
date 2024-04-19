<?php
// Include the connection.php file
include('connection.php');

// Start the session
session_start();

// Bahgian ini untuk login pengguna //

// Bahgian ini untuk login pengguna //
if(isset($_POST['userid']) && isset($_POST['password'])){
    $userid = $_POST['userid'];
    $password = $_POST['password'];

    // Check if the user is a houseteacher
    $sql = "SELECT * FROM houseteachers WHERE TeacherID = '$userid' AND Password = '$password'";
    $result = mysqli_query($connection, $sql);
    $houseteacher = mysqli_fetch_assoc($result);
    
    if ($houseteacher) {
        $_SESSION['username'] = $houseteacher['TeacherID'];
        $_SESSION['nama'] = $houseteacher['TeacherName'];
        $_SESSION['status'] = 'Teacher';
        $houseID = $houseteacher['HouseID'];
        header("Location: home_teacher$houseID.php"); 
        exit();
    }

    // Check if the user is a judge
    $sql = "SELECT * FROM judges WHERE JudgeID = '$userid' AND Password = '$password'";
    $result = mysqli_query($connection, $sql);
    $judge = mysqli_fetch_assoc($result);
    
    if ($judge) {
        $_SESSION['username'] = $judge['JudgeID'];
        $_SESSION['nama'] = $judge['JudgeName'];
        $_SESSION['status'] = 'Judges';
        header('Location: home_judge.php');
        exit();
    }

    // Check if the user is a secretary
    $sql = "SELECT * FROM secretaries WHERE SecretaryID = '$userid' AND Password = '$password'";
    $result = mysqli_query($connection, $sql);
    $secretary = mysqli_fetch_assoc($result);
    
    if ($secretary) {
        $_SESSION['username'] = $secretary['SecretaryID'];
        $_SESSION['nama'] = $secretary['SecretaryName'];
        $_SESSION['status'] = 'Secretaries';
        header('Location: home_secretaries.php');
        exit();
    }

    // Popup message login //
    echo "Ralat : $sql<br>".mysqli_error($connection);
    //echo "window.location='index.php';</script>";
    exit();
}
?>
