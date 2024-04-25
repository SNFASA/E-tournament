<?php
include 'connection.php';

// Check if presence ID is provided in the URL
if(isset($_GET['id'])) {
    // Dapatkan PresenceID yang perlu dihapus dari URL
    $presence_id = $_GET['id'];

    // Validate presence ID to ensure it's a non-empty integer
    if(!empty($presence_id) && is_numeric($presence_id)) {
        // Sanitize the input
        $presence_id = mysqli_real_escape_string($connection, $presence_id);

        // Hapus rekod dari pangkalan data
        $sql = "DELETE FROM presence WHERE PresenceID = '$presence_id'";
        $result = mysqli_query($connection, $sql);

        if($result) {
            // Redirect semula ke laman senarai data
            header("Location: matches.php");
            exit();
        } else {
            // Handle errors if deletion fails
            echo "Ralat : $sql<br>".mysqli_error($connection);
        }
    } else {
        // Handle case where presence ID is not valid
        echo "Invalid presence ID.";
    }
} else {
    // Handle case where presence ID is not provided
    echo "Presence ID not provided.";
}
?>
