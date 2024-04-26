<?php
// Sambung ke pangkalan data
include 'connection.php';

// Dapatkan ID yang perlu dihapus dari URL
$id_to_delete = $_GET['id']; // Corrected to 'id'

// Hapus rekord terkait dari tabel presence
$sql_delete_presence = "DELETE FROM presence WHERE SportNumber = '$id_to_delete'";
$result_delete_presence = mysqli_query($connection, $sql_delete_presence);

// Hapus rekord dari tabel students
$sql_delete_student = "DELETE FROM students WHERE SportNumber = '$id_to_delete'";
$result_delete_student = mysqli_query($connection, $sql_delete_student);

// Redirect kembali ke halaman daftar data
header("Location: {$_SERVER['HTTP_REFERER']}");
exit();
?>
