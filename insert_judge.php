<?php
include("connection.php");

$message = ""; // Initialize message variable

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["action"])) {
        $action = $_POST["action"];

        if ($action == "insert") {
            // Retrieve form data
            $JudgeID = $_POST["JudgeID"];
            $JudgeName = $_POST["JudgeName"];
            $Password = $_POST["Password"];

            // Check if the TeacherID already exists
            $check_query = "SELECT * FROM Judges WHERE JudgeID = '$JudgeID'";
            $check_result = mysqli_query($connection, $check_query);

            if ($check_result && mysqli_num_rows($check_result) > 0) {
                // If the TeacherID already exists, update the record
                $sql = "UPDATE judges SET JudgeName='$JudgeName', Password='$Password' WHERE JudgeID='$JudgeID'";
            } else {
                // If the TeacherID does not exist, insert the record
                $sql = "INSERT INTO judges (JudgeID, JudgeName, Password) VALUES ('$JudgeID', '$JudgeName','$Password')";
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
