<?php
// Sambung ke pangkalan data
include 'connection.php';

// Jika ada parameter 'id' yang diterima melalui URL, lakukan penghapusan rekord
if(isset($_GET['id'])) {
    // Dapatkan ID yang perlu dihapus dari URL
    $id_to_delete = $_GET['id'];

    // Perbarui rekord dalam pangkalan data, set Distance menjadi null atau kosong
    $sql_update_distance = "UPDATE `presence` SET Distance = NULL WHERE PresenceID = '$id_to_delete'";

    if ($connection->query($sql_update_distance) === TRUE) {
        // Redirect kembali ke laman sebelumnya jika kueri berhasil
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    } else {
        // Tampilkan pesan kesalahan jika kueri gagal
        echo "Error: " . $sql_update_distance . "<br>" . $connection->error;
    }
}
?>
