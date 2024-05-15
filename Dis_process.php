<?php
// Sambung ke pangkalan data
include 'connection.php';

// Pastikan tombol submit telah ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Periksa apakah data yang diperlukan telah diterima dari formulir
    if (isset($_POST["id"]) && isset($_POST["Distance"])) {
        // Tangkap data dari formulir
        $PresenceID = $_POST["id"];
        $Distance = $_POST["Distance"];

        // Lakukan validasi data jika diperlukan

        // Siapkan query untuk memasukkan data ke dalam tabel presence
        $sql_insert_score = "UPDATE presence SET  Distance='$Distance' WHERE PresenceID='$PresenceID'";

        // Jalankan query
        if ($connection->query($sql_insert_score) === TRUE) {
            echo "<script>alert('Berjaya Tambah'); window.history.back();</script>";
        } else {
            echo "Error: " . $sql_insert_score . "<br>" . $connection->error;
        }
    } else{}
}
?>