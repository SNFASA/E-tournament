<?php
include("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["action"])) {
        $action = $_POST["action"];

        if ($action == "insert") {
            // Check if the SportNumber already exists
            $SportNumber = $_POST["SportNumber"];
            $check_query = "SELECT * FROM students WHERE SportNumber = '$SportNumber'";
            $check_result = mysqli_query($connection, $check_query);

            if ($check_result && mysqli_num_rows($check_result) > 0) {
                // If the SportNumber already exists, update the record
                $id = $SportNumber;
                $Name = $_POST["Name"];
                $ClassID = $_POST["ClassID"];
                $HouseID = $_POST["HouseID"];
                $Members = $_POST["Members"];

                $sql = "UPDATE students SET Name='$Name', ClassID='$ClassID', HouseID='$HouseID', Members='$Members' WHERE SportNumber='$id'";
                $result = mysqli_query($connection, $sql);
            } else {
                // If the SportNumber does not exist, insert the record
                $SportNumber = $_POST["SportNumber"];
                $Name = $_POST["Name"];
                $ClassID = $_POST["ClassID"];
                $HouseID = $_POST["HouseID"];
                $Members = $_POST["Members"];

                $sql = "INSERT INTO students (SportNumber, Name, ClassID, HouseID, Members) VALUES ('$SportNumber', '$Name', '$ClassID', '$HouseID', '$Members')";
                $result = mysqli_query($connection, $sql);
            }

            // Set message based on result
            $message = ($result) ? "Berjaya tambah/kemaskini." : "Tidak berjaya tambah/kemaskini.";
            echo "<script>alert('$message');</script>";

            // Redirect back to the insert_student.php page after processing
            header("Location: insert_student.php");
            exit();
        }
    } else {
        echo "<script>alert('Tiada tindakan diberikan.');</script>";
    }
} else {
    echo "Ralat: Permintaan tidak sah.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-Tournament</title>
    <link rel="stylesheet" href="form.css">
</head>
<body>
<div class="kandungan">
    <div id="berjaya" style="display:none">
        <h3 class="panjang">MESEJ</h3>
        <h2 class="mesej">Berjaya tambah/kemaskini.</h2>
    </div>

    <div id="tidak" style="display:none">
        <h3 class="panjang">MESEJ</h3>
        <h2 class="mesej">Tidak berjaya tambah/kemaskini.</h2>
    </div>
</div>

<script>
    // Check if the page contains a success or error message
    // and display the corresponding message
    window.onload = function() {
        if(document.getElementById('berjaya')) {
            alert('Berjaya tambah/kemaskini.');
        } else if(document.getElementById('tidak')) {
            alert('Tidak berjaya tambah/kemaskini.');
        }
    };
</script>

</body>
<footer class="footer">
SAD UTHM PROJECT GROUP1, All Rights Reserved
</footer>
</html>