<?php
include 'connection.php';
include 'menu_secretaries.php';
$sql_check_all_zero = "SELECT * FROM presence WHERE Ranking != 0";
$result_check_all_zero = $connection->query($sql_check_all_zero);
$sql_select_scores = "SELECT presence.PresenceID, students.Name AS nama, students.SportNumber AS nomor_sport, houses.HouseName AS rumah_sukan, presence.Ranking AS Ranking FROM presence JOIN students ON presence.SportNumber = students.SportNumber JOIN houses ON students.HouseID = houses.HouseID WHERE presence.Ranking != 0 AND presence.MatchID = '11'";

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
    <h1>Acara Tarik Tali</h1>
    <div class="container">
        <div class="table">
            <table border="1">
                <tr>
                    <th>Nama</th>
                    <th>Nomor Sport</th>
                    <th>Rumah Sukan</th>
                    <th>Ranking</th>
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
                    <td><?php echo $row['Ranking']; ?></td>
                    <td>
                        <a href='delete_tali.php?id=<?php echo $row['PresenceID']; ?>'>Delete</a>
                        <!-- Perbarui onclick function dengan menambahkan 'Category' dan 'Ranking' sebagai parameter -->
                        <button type="button" onclick="openUpdateForm('<?php echo $row['PresenceID']; ?>', '<?php echo $row['Ranking']; ?>')">Update</button>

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
            <h3 class="panjang">Form  Ranking</h3>
            <form class="panjang " action="protali.php" method="POST">
                <label for="nama">Rumah Sukan:</label><br>
                <select name="HouseID" id="HouseID"> <!-- Mengubah id menjadi HouseID -->
                    <!-- Pengisian opsi dengan data dari database -->
                    <?php
                    include 'connection.php';

                    $sql_select_houses = "SELECT * FROM houses";
                    $result_select_houses = $connection->query($sql_select_houses);
                    
                    if ($result_select_houses->num_rows > 0) {
                        while($row = $result_select_houses->fetch_assoc()) {
                            echo "<option value='" . $row['HouseID'] . "'>" . $row['HouseName'] . "</option>";
                        }
                    } else {
                        echo "<option value=''>Tidak ada rumah sukan yang tersedia</option>";
                    }
                    ?>
                </select><br>
                
                <label for="Category">Kategori:</label><br>
                <select name="Category" id="Category">
                    <option value="LELAKI">LELAKI</option>
                    <option value="PEREMPUAN">PEREMPUAN</option>
                </select><br>
                <label for="Ranking">Ranking:</label><br> <!-- Mengubah id menjadi Ranking -->
                <select name="Ranking" id="Ranking">
                    <option value="1">Johan</option>
                    <option value="2">Naib Johan</option>
                    <option value="3">Ketiga</option>
                    <option value="4">Keempat</option>
                </select><br>
                <button type="submit" name="submit" value="Submit">Submit</button>
            </form>
        </div>
    </div>

    <!-- Perbaiki popup form -->
    <div class="popup-form" id="myForm">
        <h3 class="panjang">Form Ranking</h3>
        <form class="panjang" action="update_tali.php" method="POST">
        <input type="hidden" id="idToUpdateMain" name="idToUpdate">
            <!-- Other form fields -->
            <label for="Ranking">Ranking:</label><br> <!-- Mengubah id menjadi Ranking -->
            <select name="Ranking" id="Ranking">
                <option value="1">Johan</option>
                <option value="2">Naib Johan</option>
                <option value="3">Ketiga</option>
                <option value="4">Keempat</option>
            </select><br>
            <button type="submit" name="submit" value="Submit">Submit</button>
        </form>
        <!-- Button to close the popup form -->
        <button type="button" class="btn cancel" onclick="closeForm()">Close</button>
    </div>

    <script>
        // Function to open the popup form
        function openUpdateForm(presenceID, Ranking) {
            console.log("Opening update form for PresenceID: " + presenceID);
            // Set value of PresenceID to hidden input field
            document.getElementById("idToUpdateMain").value = presenceID;
            // Set value of Ranking to input field
            document.getElementById("Ranking").value = Ranking;
            // Show the form
            document.getElementById("myForm").style.display = "block";
}


        // Function to close the popup form
        function closeForm() {
            document.getElementById("myForm").style.display = "none";
        }
    </script>
</body>
</html>
