<?php
// Include the database connection
include 'connection.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $presenceID = $_POST['presence_id'];
    $sportNumber = $_POST['sport_number'];
    $category = $_POST['Category'];

    // Check if PresenceID already exists
    $sql_check = "SELECT * FROM presence WHERE PresenceID = '$presenceID'";
    $result_check = mysqli_query($connection, $sql_check);

    if (mysqli_num_rows($result_check) > 0) {
        // PresenceID exists, proceed with update
        // Prepare and execute SQL query to update data
        $sql = "UPDATE presence SET SportNumber = '$sportNumber', Category = '$category' WHERE PresenceID = '$presenceID'";

        if (mysqli_query($connection, $sql)) {
            // Data updated successfully
            echo "Data updated successfully.";
            // Redirect back to the previous page
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        } else {
            // Error updating data
            echo "Error updating data: " . mysqli_error($connection);
        }
    } else {
        // PresenceID does not exist, provide error message
        echo "PresenceID not found.";
    }

    // Close database connection
    mysqli_close($connection);
} else {
    // If the form is not submitted, redirect back to the previous page
    header("Location: {$_SERVER['HTTP_REFERER']}");
    exit();
}
?>
