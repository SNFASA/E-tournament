<?php
// Sambung ke pangkalan data
include 'connection.php';

// Dapatkan ID yang perlu dihapus dari URL
$id_to_delete = $_GET['id'];


// Perbarui rekod dalam pangkalan data
$sql_update_score = "UPDATE `presence` SET `Ranking` = '0' WHERE `presence`.`PresenceID` = '$id_to_delete'";

if ($connection->query($sql_update_score) === TRUE) {
    // Redirect kembali ke laman sebelumnya jika kueri berhasil
    header("Location: {$_SERVER['HTTP_REFERER']}");
    exit();
} else {
    // Tampilkan pesan kesalahan jika kueri gagal
    echo "Error: " . $sql_update_score . "<br>" . $connection->error;
}
?>
    