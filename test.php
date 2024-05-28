<div class="form">
    <h3 class="panjang">Masukkan Durasi</h3>
    <form class="panjang " action="dispro2.php" method="POST">
        <label for="id">ID Kehadiran:</label><br>
        <select name="id" id="id">
            <!-- Isi opsi dengan data dari database -->
            <?php
            // Sambungkan ke database
            include 'connection.php';

            // Query untuk memilih peserta dengan durasi 0 untuk Event  MatchID 12-15
            $sql_select_peserta = "SELECT students.Name AS nama, presence.PresenceID AS id 
                                   FROM presence 
                                   JOIN students ON presence.SportNumber = students.SportNumber 
                                   WHERE presence.Duration = 0 AND presence.MatchID BETWEEN 12 AND 15";

            $result_select_peserta = $connection->query($sql_select_peserta);
            if ($result_select_peserta->num_rows > 0) {
                while($row = $result_select_peserta->fetch_assoc()) {
                    echo "<option value='" . $row['id'] . "'>" . $row['nama'] . "</option>";
                }
            } else {
                echo "<option value=''>Tidak ada peserta dengan durasi 0</option>";
            }
            ?>
        </select><br>

        <label for="Duration">Durasi:</label><br>
        <input type="text" id="Duration" name="Duration"><br><br>
        <button type="submit" name="submit" value="Submit">Submit</button>
    </form>
</div>
<div class="popup-form" id="myForm">
    <h3 class="panjang">Form Distance</h3>
    <form class="panjang" action="update_distance_process.php" method="POST">
        <input type="hidden" id="idToUpdate" name="id">
        <!-- Kolom lainnya sesuai kebutuhan -->
        <label for="Distance">Distance:</label><br>
        <input type="text" id="Distance" name="Distance"><br><br>
        <button type="submit" name="submit" value="Submit">Submit</button>
    </form>
    <!-- Tombol untuk menutup popup form -->
    <button type="button" class="btn cancel" onclick="closeForm()">Close</button>
</div>
