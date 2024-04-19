<?php
// Sambung ke pangkalan data
include 'connection.php';

// Dapatkan ID yang perlu dihapus dari URL
$id_to_delete = $_GET['id']; // Corrected to 'id'

// Hapus rekod dari pangkalan data
$sql = "DELETE FROM students WHERE SportNumber = '$id_to_delete'";
$result = mysqli_query($connection, $sql);

// Redirect semula ke laman senarai data

header("Location:list3.php");
exit();
?>
