<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="form.css">
    <link rel="stylesheet" href="button.css">
    <link rel="stylesheet" href="menu.css">
    <title>E-Tournament</title>
</head>
<body>
    <?php
        include("connection.php");
        include('menu_teacher1.php');

        // Periksa apakah kita sedang dalam mode update atau insert
        $action = isset($_GET['action']) ? $_GET['action'] : 'insert';
        $id_to_update = isset($_GET['id']) ? $_GET['id'] : ''; // ID dari catatan yang akan diperbarui

        // Ambil data pelajar jika kita sedang dalam mode update
        $student_data = [];
        if ($action == 'update' && $id_to_update) {
            $query = "SELECT * FROM students WHERE SportNumber = '$id_to_update'";
            $result = mysqli_query($connection, $query);
            if ($result && mysqli_num_rows($result) > 0) {
                $student_data = mysqli_fetch_assoc($result);
            }
        }
    ?>
    <div class="kandungan">
        <h3 class="panjang">Tambah / Kemaskini Pelajar</h3>
        <form class="panjang" action="insert_student2.php" method="POST">
            <input type="hidden" name="action" value="<?php echo $action; ?>">
            <input type="hidden" name="id" value="<?php echo $id_to_update; ?>"> <!-- Bidang tersembunyi untuk ID pelajar -->
            <table>
                <tr>
                    <td><input type="text" name="SportNumber" placeholder="Sport Number" value="<?php echo isset($student_data['SportNumber']) ? $student_data['SportNumber'] : ''; ?>" pattern="[A-Z0-9]{4}" oninvalid="this.setCustomValidity('Sila masukkan 4 aksara')" oninput="this.setCustomValidity('')" required></td>
                </tr>
                <tr>
                    <td><input type="text" name="Name" placeholder="Name" value="<?php echo isset($student_data['Name']) ? $student_data['Name'] : ''; ?>"></td>
                </tr>
                <tr>
                    <td>
                        <select name="ClassID">
                            <?php
                                $sql = "SELECT * FROM class";
                                $result = mysqli_query($connection, $sql);
                                while ($class = mysqli_fetch_array($result)) {
                                    $selected = ($class['ClassID'] == $student_data['ClassID']) ? 'selected' : '';
                                    echo "<option value='$class[ClassID]' $selected>$class[Classname]</option>";
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>
                        <select name="HouseID">
                            <?php
                                $sql = "SELECT * FROM houses";
                                $result = mysqli_query($connection, $sql);
                                while ($house = mysqli_fetch_array($result)) {
                                    $selected = ($house['HouseID'] == $student_data['HouseID']) ? 'selected' : '';
                                    echo "<option value='$house[HouseID]' $selected>$house[HouseName]</option>";
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>
                        <select name="Members">
                            <option value="Members" >Members</option>
                            <option value="athletic">Athletic</option>
                        </select>
                    </td>
                </tr>
            </table>
            <button class="tambah" type="submit" name="insert"><?php echo ($action == 'update') ? 'KEMASKINI' : 'TAMBAH'; ?></button>
<?php if ($action == 'update') : ?>
    <button class="kemaskini" type="submit" name="update">UPDATE</button>
<?php endif; ?>



        </form>
        <br>
        <center><button onclick="goBack()">Kembali</button></center>
    </div>
  

<script>
    function goBack() {
        window.history.back();
    }
</script>

</body>
<footer class="footer">
SAD UTHM PROJECT GROUP1, All Rights Reserved
</footer>
</html>