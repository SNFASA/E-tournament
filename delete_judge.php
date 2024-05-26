<?php
// Include database connection
include 'connection.php';

// Check if ID to delete is provided in the URL
if(isset($_GET['id'])) {
    // Sanitize the ID to prevent SQL injection
    $id_to_delete = mysqli_real_escape_string($connection, $_GET['id']);

    // Delete the record from the database
    $sql_delete_teacher = "DELETE FROM judges WHERE JudgeID = '$id_to_delete'";
    $result_delete_teacher = mysqli_query($connection, $sql_delete_teacher);
    $sql_delete_presence = "DELETE FROM presence WHERE JudgeID = '$id_to_delete'";
    $result_delete_presence = mysqli_query($connection, $sql_delete_presence);

    // Check if deletion was successful
    if($result_delete_teacher) {
        // Redirect back to the previous page
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    } else {
        // If deletion fails, display an error message
        echo "Error: Unable to delete record.";
    }
} else {
    // If ID is not provided in the URL, display an error message
    echo "Error: Teacher ID not specified.";
}
?>
