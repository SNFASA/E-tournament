<?php
// Include the database connection file
include 'connection.php';

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the 'submit' button is clicked in the form
    if (isset($_POST['submit'])) {
        // Retrieve the presence ID and score from the form
        $PresenceID = $_POST['id'];
        $Duration = $_POST['Duration'];
        
        // Quote the PresenceID to prevent SQL injection
        $quoted_PresenceID = $connection->real_escape_string($PresenceID);
        
        // Query to update the score
        $sql_update_score = "UPDATE presence SET Duration='$Duration' WHERE PresenceID='$quoted_PresenceID'";

        // Execute the query
        if ($connection->query($sql_update_score) === TRUE) {
            // If the update is successful, display a success message and navigate back
            echo "<script>alert('Berjaya Tambah'); window.history.back();</script>";
        } else {
            // If there's an error, display the error message
            echo "Error: " . $sql_update_score . "<br>" . $connection->error;
        }
    }
}

// Close the database connection
$connection->close();
?>
