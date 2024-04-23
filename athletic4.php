<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="table.css">
    <link rel="stylesheet" href="button.css">
    <link rel="stylesheet" href="menu.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tournament</title>
</head>
<body>
    <?php
         // Sambung ke pangkalan data
         include 'connection.php';
         include 'menu_teacher4.php';
    ?>
    <h1>SENARAI OLAHRAGAWAN RUMAH SUKAN ZAMRUD</h1>
    <div class="parent">
        <div class="div1"><h3>ZAMRUD</h3></div>
        <div class="div2"><?php
                //untuk count data dalam table 
                $sql = "SELECT * FROM students WHERE SportNumber LIKE 'Z%' AND MEMBERS = 'ATHLETIC' || 'athletic' || 'Olahragawan'";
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
            $sql = "SELECT * FROM students WHERE SportNumber LIKE 'Z%'  AND MEMBERS = 'ATHLETIC' || 'athletic' || 'Olahragawan'";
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
                    echo "<td><a href='delete_student4.php?id=" . $row['SportNumber'] . "'>Delete</a></td>"; 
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
    <center>
        <a href="insert_student5.php"><button class="addupdate" >UPDATE</button></a>
        <a href="matches.php"><button>PENYERTAAN</button></a>

    </center>
    
</div>
</body>
</html>
