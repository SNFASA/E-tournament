<?php
include 'connection.php';
include 'menu_judge.php';
$sql_check_all_zero = "SELECT * FROM presence WHERE Duration != 0";
$result_check_all_zero = $connection->query($sql_check_all_zero);
$sql_select_scores = "SELECT presence.PresenceID, students.Name AS nama, students.SportNumber AS nomor_sport, houses.HouseName AS rumah_sukan, presence.Duration AS Duration FROM presence JOIN students ON presence.SportNumber = students.SportNumber JOIN houses ON students.HouseID = houses.HouseID WHERE presence.Duration != 0";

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
    <h1>Skor peserta Sukan </h1>
    <div class="container">
            <div class="table">
            <table border="1">
                <tr>
                    <th>Nama</th>
                    <th>Nomor Sport</th>
                    <th>Rumah Sukan</th>
                    <th>Duration</th>
                    <th>Action</th>
                </tr>
                <?php 
                    if ($result_select_scores->num_rows > 0) {
                        while($row = $result_select_scores->fetch_assoc()) { 
                ?>
                <tr>
                    <td><?php echo $row['nama']; ?></td>
                    <td><?php echo $row['nomor_sport']; ?></td>
                    <td><?php echo $row['rumah_sukan']; ?></td>
                    <td><?php echo $row['Duration']; ?></td>
                    <td>
                        <a href='delete_time.php?id=<?php echo $row['PresenceID']; ?>'>Delete</a>
                        <button type="submit "onclick='openUpdateForm("<?php echo $row['PresenceID']; ?>", "<?php echo $row['Duration']; ?>")'>Update</button>
                    </td>
                </tr>
                <?php 
                }
                    } else {
                         echo "<tr><td colspan='5'>Tiada data yang ditemui</td></tr>";
                    }
                 ?>

            </table>
            </div>
            <div class="form">
    <h3 class="panjang">Form Tambah Skor</h3>
    <form class="panjang " action="time_process.php" method="POST">
        <label for="nama">Nama Peserta:</label><br>
        <select name="id" id="id">
            <!-- Pengisian opsi dengan data dari database -->
            <?php
            // Sambung ke pangkalan data
            include 'connection.php';

            $sql_select_peserta = "SELECT students.Name AS nama, presence.PresenceID AS id FROM presence JOIN students ON presence.SportNumber = students.SportNumber WHERE presence.Duration = 0 ";
            $result_select_peserta = $connection->query($sql_select_peserta);
            if ($result_select_peserta->num_rows > 0) {
                while($row = $result_select_peserta->fetch_assoc()) {
                    echo "<option value='" . $row['id'] . "'>" . $row['nama'] . "</option>";
                }
            } else {
                echo "<option value=''>Tidak ada peserta dengan skor kosong</option>";
            }
            ?>
        </select><br>

        <label for="score">Duration:</label><br>
        <input type="text" id="Duration" name="Duration"><br><br>
        <button type="submit" name="submit" value="Submit">Submit</button>
    </form>
</div>

    </div>

    <div class="popup-form" id="myForm">
    <h3 class="panjang">Form Tambah Skor</h3>
    <form class="panjang " action="time_process.php" method="POST">
        <label for="nama">Nama Peserta:</label><br>
        <select name="id" id="id">
            <!-- Pengisian opsi dengan data dari database -->
            <?php
            // Sambung ke pangkalan data
            include 'connection.php';

            $sql_select_peserta = "SELECT students.Name AS nama, presence.PresenceID AS id FROM presence JOIN students ON presence.SportNumber = students.SportNumber WHERE presence.Duration";
            $result_select_peserta = $connection->query($sql_select_peserta);
            if ($result_select_peserta->num_rows > 0) {
                while($row = $result_select_peserta->fetch_assoc()) {
                    echo "<option value='" . $row['id'] . "'>" . $row['nama'] . "</option>";
                }
            } else {
                echo "<option value=''>Tidak ada peserta dengan skor kosong</option>";
            }
            ?>
        </select><br>

        <label for="score">Duration:</label><br>
        <input type="text" id="Duration" name="Duration"><br><br>
        <input type="submit" name="submit" value="Submit">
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
            // Set value pada input score
            document.getElementById("Duration").value = Duration;
            // Tambahkan action pada form untuk mengupdate data
            document.getElementById("myForm").action = "time_process.php?id=" + presenceID;
            // Tampilkan form popup
            document.getElementById("myForm").style.display = "block";
        }
    </script>
</body>
</html>