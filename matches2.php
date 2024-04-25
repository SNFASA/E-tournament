<?php
// Sambung ke pangkalan data
include 'connection.php';

// Ambil nilai dari formulir
$SportNumber = $_POST['SportNumber'];
$MatchID = $_POST['MatchID'];
$Category = $_POST['Category'];

// Auto-generate PresenceID menggunakan uniqid()
$PresenceID = uniqid();

// Auto isi JudgeID
$sql = "SELECT JudgeID FROM judges ORDER BY RAND() LIMIT 1";
$result = mysqli_query($connection, $sql);
$judge = mysqli_fetch_assoc($result);
$JudgeID = $judge['JudgeID'];

// Masukkan data ke dalam database
$sql = "INSERT INTO presence (PresenceID, SportNumber, MatchID, JudgeID, Category) 
        VALUES ('$PresenceID','$SportNumber', '$MatchID', '$JudgeID', '$Category')";
$result = mysqli_query($connection, $sql);

if ($result) {
    echo "<script>alert('Berjaya Tambah'); window.history.back();</script>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($connection);
}

// Tutup koneksi
mysqli_close($connection);
?>
