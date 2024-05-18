<?php
include("connection.php");

$message = ""; // Initialize message variable

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["action"])) {
        $action = $_POST["action"];

        if ($action == "insert") {
            // Retrieve form data
            $TeacherID = $_POST["TeacherID"];
            $TeacherName = $_POST["TeacherName"];
            $HouseID = $_POST["HouseID"];
            $Password = $_POST["Password"];

            // Check if the TeacherID already exists
            $check_query = "SELECT * FROM houseteachers WHERE TeacherID = '$TeacherID'";
            $check_result = mysqli_query($connection, $check_query);

            if ($check_result && mysqli_num_rows($check_result) > 0) {
                // If the TeacherID already exists, update the record
                $sql = "UPDATE houseteachers SET TeacherName='$TeacherName', HouseID='$HouseID', Password='$Password' WHERE TeacherID='$TeacherID'";
            } else {
                // If the TeacherID does not exist, insert the record
                $sql = "INSERT INTO houseteachers (TeacherID, TeacherName, HouseID, Password) VALUES ('$TeacherID', '$TeacherName', '$HouseID', '$Password')";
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
