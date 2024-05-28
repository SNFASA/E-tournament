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
            $message = "Successfully add/update.";
        }
    } else {
        // Action parameter is not set or not insert action
        $message = "No action given or action is not enter.";
    }
} else {
    // Invalid request method
    $message = "Invalid request method.";
}

// Display message and redirect back
echo "<script>alert('$message'); window.history.back();</script>";
//echo $message;
?>
