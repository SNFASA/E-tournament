<?php
// Sambung ke pangkalan data
include 'connection.php';

$SportNumber = $_POST['SportNumber'];
$MatchID = $_POST['MatchID'];
$Category = $_POST['Category'];

// Auto-generate 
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
    echo "<script>alert('Successfully Addh'); window.history.back();</script>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($connection);
}
mysqli_close($connection);
?>
