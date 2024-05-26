<?php
include 'connection.php';

// Check if presence ID is provided in the URL
if(isset($_GET['id'])) {
    // Dapatkan PresenceID yang perlu dihapus dari URL
    $presence = $_GET['id'];

    // Validate presence ID to ensure it's a non-empty string
    if(!empty($presence)) {
        // Hapus rekod dari pangkalan data
        $sql = "DELETE FROM presence WHERE PresenceID = '$presence'";
        $result = mysqli_query($connection, $sql);

        if($result) {
            // Redirect semula ke laman senarai data
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        } else {
            // Handle errors if deletion fails
            echo "Ralat : " . mysqli_error($connection);
        }
    } else {
        // Handle case where presence ID is not valid
        echo "Presence ID tidak valid.";
    }
} else {
    // Handle case where presence ID is not provided
    echo "Presence ID tidak diberikan.";
}
?>