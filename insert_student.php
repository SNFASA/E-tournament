<?php
include("connection.php");

$message = ""; // Initialize message variable

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["action"])) {
        $action = $_POST["action"];

        if ($action == "insert") {
            // Retrieve form data
            $SportNumber = $_POST["SportNumber"];
            $Name = $_POST["Name"];
            $ClassID = $_POST["ClassID"];
            $HouseID = $_POST["HouseID"];
            $Members = $_POST["Members"];

            // Check if the SportNumber already exists
            $check_query = "SELECT * FROM students WHERE SportNumber = '$SportNumber'";
            $check_result = mysqli_query($connection, $check_query);

            if ($check_result && mysqli_num_rows($check_result) > 0) {
                // If the SportNumber already exists, update the record
                $sql = "UPDATE students SET Name='$Name', ClassID='$ClassID', HouseID='$HouseID', Members='$Members' WHERE SportNumber='$SportNumber'";
            } else {
                // If the SportNumber does not exist, insert the record
                $sql = "INSERT INTO students (SportNumber, Name, ClassID, HouseID, Members) VALUES ('$SportNumber', '$Name', '$ClassID', '$HouseID', '$Members')";
            }

            // Execute the SQL query
            $result = mysqli_query($connection, $sql);

            // Set message based on result
            $message = ($result) ? "Berjaya tambah/kemaskini." : "Tidak berjaya tambah/kemaskini.";
        }
    } else {
        $message = "Tiada tindakan diberikan.";
    }
} else {
    $message = "Ralat: Permintaan tidak sah.";
}

// Display the message using JavaScript
echo "<script>alert('$message'); window.history.back();</script>";
?>
