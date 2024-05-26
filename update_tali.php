<?php
// Include file connection.php untuk mendapatkan koneksi ke database
include 'connection.php';

// Periksa apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pastikan data yang diperlukan ada
    if(isset($_POST['idToUpdate']) && isset($_POST['Ranking'])) {
        // Tangkap data yang dikirim dari form
        $presenceID = $_POST['idToUpdate'];
        $ranking = $_POST['Ranking'];

        // Lakukan proses update ke database
        $sql_update_presence = "UPDATE presence SET  Ranking='$ranking' WHERE PresenceID='$presenceID'";

        if ($connection->query($sql_update_presence) === TRUE) {
            // Jika update berhasil, kembalikan respons yang sesuai
            echo "Data berhasil diperbarui.";
        } else {
            // Jika terjadi kesalahan, kembalikan pesan kesalahan
            echo "Error: " . $sql_update_presence . "<br>" . $connection->error;
        }
    } else {
        // Jika data tidak lengkap, kembalikan pesan kesalahan
        echo "Data yang diperlukan tidak lengkap.";
    }
} else {
    // Jika metode request bukan POST, kembalikan pesan kesalahan
    echo "Metode request tidak valid.";
}
header("Location: {$_SERVER['HTTP_REFERER']}");
exit();
?>
