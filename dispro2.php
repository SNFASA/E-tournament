<?php
// Include the database connection file
include 'connection.php';

// Check if the request method is POST and if the submit button is clicked
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    // Retrieve the presence ID, duration, and match ID from the form
    $PresenceID = $_POST['id'];
    $Duration = $_POST['Duration'];
    $MatchID = $_POST['MatchID'];
    $Category = $_POST['$Category'];

    // Quote the PresenceID to prevent SQL injection
    $quoted_PresenceID = $connection->real_escape_string($PresenceID);

    // Query to update the duration for the selected presence ID
    $sql_update_duration = "UPDATE presence SET Duration ='$Duration' WHERE PresenceID='$quoted_PresenceID'";

    // Execute the query to update the duration
    if ($connection->query($sql_update_duration) === TRUE) {
        // If the update is successful, navigate back to the appropriate page
        if ($MatchID >= 12 && $MatchID <= 15) {
            // If MatchID is in the range 12-15, update the Duration for SportNumbers with the same MatchID and Category
            $sql_update_duration_category = "UPDATE presence p1
                                        JOIN presence p2 ON p1.SportNumber = p2.SportNumber
                                        SET p1.Duration = '$Duration'
                                        WHERE p2.MatchID = '$MatchID' AND p2.Category = '$Category";

            // Execute the query to update the duration for the matching category
            if ($connection->query($sql_update_duration_category) === TRUE) {
                // If the update is successful, display a success message and navigate back
                header("Location: {$_SERVER['HTTP_REFERER']}");
                exit();
            } else {
                // If there's an error, display the error message
                echo "Error updating duration: " . $connection->error;
            }
        } else {
            // If MatchID is not in the range 12-15, navigate back to the appropriate page
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
    } else {
        // If there's an error, display the error message
        echo "Error updating duration: " . $connection->error;
    }
}

// Close the database connection
$connection->close();
?>
