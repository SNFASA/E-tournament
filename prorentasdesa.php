<?php
include("connection.php");

// Initialize message variable
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["action"]) && $_POST["action"] == "insert") {
        // Insert record
        // Extract form data
        $SportNumber = mysqli_real_escape_string($connection, $_POST["SportNumber"]);
        $JudgeID = mysqli_real_escape_string($connection, $_POST["JudgeID"]);
        $Duration = mysqli_real_escape_string($connection, $_POST["Duration"]);
        $MatchID = mysqli_real_escape_string($connection, $_POST["MatchID"]);
        $Category = mysqli_real_escape_string($connection, $_POST["Category"]);
        $PresenceID = uniqid();

        $sql = "INSERT INTO presence (PresenceID ,SportNumber, MatchID, JudgeID, Duration, Category) VALUES ('$PresenceID','$SportNumber', '$MatchID', '$JudgeID', '$Duration', '$Category')";

        // Execute the SQL query
        $result = mysqli_query($connection, $sql);

        // Check for errors
        if (!$result) {
            // Error occurred, display error message
            $message = "Error: " . mysqli_error($connection);
        } else {
            // Query executed successfully
            $message = "Berjaya tambah/kemaskini.";
        }
    } else {
        // Action parameter is not set or not insert action
        $message = "Tiada tindakan diberikan atau tindakan bukanlah masukkan.";
    }
} else {
    // Invalid request method
    $message = "Metode permintaan tidak valid.";
}

// Display message and redirect back
//echo "<script>alert('$message'); window.history.back();</script>";
echo $message;
?>
