<?php
include("connection.php");
include('menu_secretaries.php');

$sql_select_scores = "SELECT presence.PresenceID, students.Name AS nama, students.SportNumber AS nomor_sport, houses.HouseName AS rumah_sukan, presence.Duration AS Duration FROM presence JOIN students ON presence.SportNumber = students.SportNumber JOIN houses ON students.HouseID = houses.HouseID WHERE presence.Duration != 0 AND presence.MatchID = '16'";
$result_select_scores = $connection->query($sql_select_scores);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tournament</title>
    <link rel="stylesheet" href="test.css">
    <link rel="stylesheet" href="form.css">
    <link rel="stylesheet" href="button.css">
</head>
<body>
    <h1>Event Long run</h1>
    <div class="container">
        <div class="table">
            <table border="1">
                <tr>
                    <th>Name</th>
                    <th>SportNumber</th>
                    <th>Sports House</th>
                    <th>Duration</th>
                    <th>Action</th>
                </tr>
                <?php 
                include("connection.php");
                $sql_select_scores = "SELECT presence.PresenceID, students.Name AS nama, students.SportNumber AS nomor_sport, houses.HouseName AS rumah_sukan, presence.Duration AS Duration, presence.JudgeID, presence.Category FROM presence JOIN students ON presence.SportNumber = students.SportNumber JOIN houses ON students.HouseID = houses.HouseID WHERE presence.Duration != 0 AND presence.MatchID = '16'";
                $result_select_scores = $connection->query($sql_select_scores);

                if ($result_select_scores->num_rows > 0) {
                    while($row = $result_select_scores->fetch_assoc()) { 
                ?>
                <tr>
                    <td><?php echo $row['nama']; ?></td>
                    <td><?php echo $row['nomor_sport']; ?></td>
                    <td><?php echo $row['rumah_sukan']; ?></td>
                    <td><?php echo $row['Duration']; ?></td>
                    <td>
                        <a href='detele_rentasdesa.php?id=<?php echo $row['PresenceID']; ?>'>Delete</a>
                        <button type="button" onclick='openUpdateForm("<?php echo $row['PresenceID']; ?>", "<?php echo $row['Duration']; ?>", "<?php echo $row['JudgeID']; ?>", "<?php echo $row['Category']; ?>")'>Update</button>
                    </td>
                </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='5'>Data not found</td></tr>";
                }
                ?>
            </table>
        </div>
        <div class="form">
            <h3 class="panjang">Form insert Duration</h3>
            <form class="panjang " action="prorentasdesa.php" method="POST">
                <input type="hidden" name="action" value="insert">
                <input type="hidden" id="MatchID" name="MatchID" value="16">
                <label for="nama">Nama Peserta:</label><br>
                <select name="SportNumber" id="SportNumber">
                    <?php
                    $sql = "select * from students";
                    $data = mysqli_query($connection ,$sql);
                    while ($student = mysqli_fetch_array($data)) {
                        echo "<option value='".$student['SportNumber']."'>".$student['Name']."</option>";
                    }
                    ?>
                </select><br>
                <label for="score">Duration:</label><br>
                <input type="text" id="Duration" name="Duration"><br><br>
                <label for="JudgeID">Pengadil:</label><br>
                <select name="JudgeID" id="JudgeID">
                    <?php
                    $sql = "select * from judges";
                    $data = mysqli_query($connection ,$sql);
                    while ($judge = mysqli_fetch_array($data)) {
                        echo "<option value='".$judge['JudgeID']."'>".$judge['JudgeName']."</option>";
                    }
                    ?>
                </select><br>
                <label for="Category">Kategori:</label><br>
                <select name="Category" id="Category">
                    <option value="L18">L18</option>
                    <option value="P18">P18</option>
                    <option value="L15">L15</option>
                    <option value="P15">P15</option>
                    <option value="L14">L14</option>
                    <option value="P14">P14</option>
                </select>
                <button type="submit" name="submit" value="Submit">Submit</button>
            </form>
        </div>
    </div>

    <div class="popup-form" id="myForm">
        <h3 class="panjang">Form insert Duration</h3>
        <form class="panjang" action="dupro.php" method="POST">
        <input type="hidden" id="idToUpdate" name="id">
        <!-- Other form fields -->
        <label for="score">Distance:</label><br>
        <input type="text" id="score" name="Duration"><br><br>
        <button type="submit" name="submit" value="Submit">Submit</button>
    </form>
    <!-- Button to close the popup form -->
    <button type="button" class="btn cancel" onclick="closeForm()">Close</button>
</div>

    <script>
        // Function to open the popup form
        function openPopupForm() {
            document.getElementById("myForm").style.display = "block";
        }

        // Function to close the popup form
        function closeForm() {
            document.getElementById("myForm").style.display = "none";
        }

        // Function to open the update form with pre-filled data
        function openUpdateForm(presenceID, Duration) {
             // Set value of PresenceID to hidden input field
            document.getElementById("idToUpdate").value = presenceID;
            // Set value of Distance to input field
            document.getElementById("score").value = Duration;
            // Show the form
            document.getElementById("myForm").style.display = "block";
        }
    </script>
</body>
</html>
