<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="table.css">
    <link rel="stylesheet" href="button.css">
    <link rel="stylesheet" href="menu.css">
    <link rel="stylesheet" href="form.css">
    <style>
        /* Your CSS styles */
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
            margin: 10px 5px 10px 0 ;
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
            background-color: whitesmoke;
        }

        .popup-form input[type="text"],
        .popup-form input[type="password"],
        .popup-form select {
            width: 200px;
            padding: 5px;
            margin: 10px 5px 10px 0 ;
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
    // Include database connection
    include 'connection.php';
    include 'menu_secretaries.php';

    // Fetch data from database
    $sql = "SELECT * FROM houseteachers"; // Corrected SQL query
    $result = mysqli_query($connection, $sql);
        echo "<h1>SENARAI GURU RUMAH SUKAN</h1>";
    // Display fetched data in a table
    if (mysqli_num_rows($result) > 0) {

        echo "<div class='parent'>";
        echo "<div class='div3'>";
        echo "<table>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>Teacher ID</th>";
        echo "<th>Nama</th>";
        echo "<th>Rumah Sukan</th>";
        echo "<th>Password</th>";
        echo "<th>Action</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['TeacherID'] . "</td>";
            echo "<td>" . $row["TeacherName"] . "</td>";
            
            // Fetch House Name based on House ID
            $HouseID = $row['HouseID'];
            $sql_house = "SELECT HouseName FROM Houses WHERE HouseID = $HouseID";
            $result_house = mysqli_query($connection, $sql_house);
            $houseRow = mysqli_fetch_assoc($result_house);
            $houseName = $houseRow['HouseName'];

            echo "<td>" . $houseName . "</td>"; // Display House Name
            echo "<td>" . $row["Password"] . "</td>";
            echo "<td><a href='delete_teacher.php?id=" . $row['TeacherID'] . "'>Delete</a></td>";
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
        echo "</div>"; // Closing div for div3
        echo "</div>";
    } else {
        echo "Tiada data yang ditemui";
    }
?>

    
    <!-- Popup form -->
    <div class="popup-form" id="myForm">
        <h3>UPDATE / INSERT Guru</h3>
        <form class="form-container" action="insert_teacher.php" method="POST">
            <input type="hidden" name="action" value="insert">
            <table>
                <tr>
                    <td><input type="text" name="TeacherID" placeholder="Teacher ID" pattern="[A-Z0-9]{4}" required></td>
                </tr>
                <tr>
                    <td><input type="text" name="TeacherName" placeholder="Name"></td>
                </tr>
                <tr>
                    <td>
                        <select name="HouseID">
                            <?php
                                $sql_houses = "SELECT * FROM Houses";
                                $result_houses = mysqli_query($connection, $sql_houses);
                                while ($house = mysqli_fetch_assoc($result_houses)) {
                                    echo "<option value='" . $house['HouseID'] . "'>" . $house['HouseName'] . "</option>";
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><input type="text" name="Password" placeholder="Password" pattern="[A-Z0-9]{4}" required></td>
                </tr>
            </table>
            <button type="submit" class="btn tambah">TAMBAH</button>
           
        </form>
        <button type="button" class="btn cancel" onclick="closeForm()">Cancel</button>
    </div>
    
    <!-- Button to open the popup form -->
    <center><button class="btn" onclick="openForm()">ADD / Update</button></center>

    <!-- JavaScript to handle popup form -->
    <script>
        function openForm() {
            document.getElementById("myForm").style.display = "block";
        }

        function closeForm() {
            document.getElementById("myForm").style.display = "none";
        }
    </script>
</body>
</html>
