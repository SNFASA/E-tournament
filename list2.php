<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="table.css">
    <link rel="stylesheet" href="button.css">
    <link rel="stylesheet" href="menu.css">
    <link rel="stylesheet" href="form.css">
    <style>
            /* Style the popup form */
            .popup-form {
    display: none;
    position: fixed;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    background-color: white;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    z-index: 1;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    justify-content: center;
    text-align: center;
}

.popup-form h3 {
    font-size: 18px;
    font-weight: bold;
    text-align: center;
}

.popup-form .form-container {
    font-family: Verdana, Geneva, Tahoma, sans-serif;
    font-weight: bold;
    font-size: 10px;
    text-align: center;
    color: #1B262C;
    padding: 20px;
    border-radius: 0px 0px 10px 10px;
    margin: 0px auto;
    background-color:whitesmoke;
}

.popup-form input[type="text"],
.popup-form input[type="password"],
.popup-form select {
    width: 200px;
    padding: 5px;
    margin: 5px;
    justify-content: center;
}

.popup-form table {
    font-family: Verdana, Geneva, Tahoma, sans-serif;
    font-family: 12px;
}

.popup-form .btn.cancel {
    float: right;
    cursor: pointer;
}

    </style>
    <title>E-Tournament</title>
</head>
<body>
    <?php
         // Sambung ke pangkalan data
         include 'connection.php';
         include 'menu_teacher2.php';
    ?>
    <h1>SENARAI PELAJAR RUMAH SUKAN</h1>
    <div class="parent">
        <div class="div1"><h3>Topez</h3></div>
        <div class="div2"><?php
                //untuk count data dalam table 
                $sql = "SELECT * FROM students WHERE SportNumber LIKE 'T%' AND MEMBERS != 'Teacher'";
                $result = mysqli_query($connection, $sql);
                $num_rows = mysqli_num_rows($result);
                echo "<div class='Total'>TOTAL: " . $num_rows . "</div>";
                ?> 
        </div> <!-- Menggunakan konten yang sama dengan .div1 -->
        <div class="div3">
            <table>
            <table >
            <thead>
                <tr>
                <th>SportNumber</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Members</th>
                <th>Action</th> <!-- Add Action column for delete button -->
                </tr>
            </thead>
            <tbody>
                <?php
           

            // Dapatkan data dari pangkalan data
            $sql = "SELECT * FROM students WHERE SportNumber LIKE 'T%'";
            $result = mysqli_query($connection, $sql);

            // Paparkan data dalam jadual
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['SportNumber'] . "</td>";
                    echo "<td>" . $row["Name"] . "</td>";
                    
                    // Get Class Name based on Class ID
                    $classID = $row['ClassID'];
                    $sql_class = "SELECT ClassName FROM class WHERE ClassID = $classID";
                    $result_class = mysqli_query($connection, $sql_class);
                    $classRow = mysqli_fetch_assoc($result_class);
                    $className = $classRow['ClassName'];

                    echo "<td>" . $className . "</td>"; // Display Class Name
                    echo "<td>" . $row["Members"] . "</td>";
                    echo "<td><a href='delete_student2.php?id=" . $row['SportNumber'] . "'>Delete</a></td>"; 
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Tiada data yang ditemui</td></tr>";
            }
            ?>
            </tbody>
        </table>
            </table>
        </div>
    </div>
    <!-- Popup form -->
    <?php
        include("connection.php");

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
        
        // Periksa apakah harus menampilkan popup secara otomatis
        $show_popup = isset($_GET['show_popup']) && $_GET['show_popup'] === 'true';
    ?>
    <div class="popup-form" id="myForm">
        <h3>UPDATE / INSERT STUDENT</h3>
        <form class="form-container" action="insert_student.php" method="POST">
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
        <!-- Button to close the popup form -->
        <button type="button" class="btn cancel" onclick="closeForm()">Close</button>
    </div>
    <center><button onclick="openPopupForm()">ADD / Upadate</button></center>
    
</div>
</body>
<script>
    // Function to open the popup form
    function openPopupForm() {
        document.getElementById("myForm").style.display = "block";
    }

    // Function to close the popup form
    function closeForm() {
        document.getElementById("myForm").style.display = "none";
    }
</script>
</html>
