<?php 
include 'connection.php';
include 'menu_secretaries.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="table.css">
    <link rel="stylesheet" href="button.css">
    <link rel="stylesheet" href="menu.css">
    <link rel="stylesheet" href="form.css">
    <link rel="stylesheet" href="test.css">

    <title>E-Tournament</title>
</head>
<body>
    <H1>KEDUDUKAN RUMAH SUKAN</H1>
    <div class="parent">
        <div class="div3">
            <table>
                <thead>
                    <tr>
                        <th>Rumah Sukan</th>
                        <th><img src="assets/1st.png" alt="" srcset="" style="width: 50px;"></th>
                        <th><img src="assets/2nd.png" alt="" style="width: 50px;"></th>
                        <th><img src="assets/3rd.png" alt="" style="width: 50px;"></th>
                        <th>Jumlah Mata</th> 
                    </tr>
                </thead>
                <tbody>
                    <?php
           

                        // Dapatkan data dari pangkalan data
                        $sql = "SELECT * FROM Houses WHERE HouseID ";
                        $result = mysqli_query($connection, $sql);

                        // Paparkan data dalam jadual
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['HouseName'] . "</td>";
                                echo "<td>".$row['1st']."</td>";
                                echo "<td>".$row['2nd']."</td>";
                                echo "<td>".$row['3rd']."</td>";
                                echo "<td>".$row['TotalPoints']."</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>Tiada data yang ditemui</td></tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <center>
        <H1>SENARAI PEMENANG </H1>
        <div class="accordion">
            <div class="accordion-item">
             <div class="accordion-header">Acara lari 100m<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                   
                </div>
            </div>
            <div class="accordion-item">
             <div class="accordion-header">Acara lari 200m<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                   
                </div>
            </div>
            <div class="accordion-item">
             <div class="accordion-header">Acara lari 400m<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                    
                </div>
            </div>
            <div class="accordion-item">
             <div class="accordion-header">Acara lari 800m<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                    
                </div>
            </div>
            <div class="accordion-item">
             <div class="accordion-header">Acara lempar cakera<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                    
                </div>
            </div>
            <div class="accordion-item">
             <div class="accordion-header">Acara lompat jauh<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                   
                </div>
            </div>
            <div class="accordion-item">
             <div class="accordion-header">Acara lompat kijang<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                   
                </div>
            </div>
            <div class="accordion-item">
             <div class="accordion-header">Acara lompat tinggi<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                   
                </div>
            </div>
            <div class="accordion-item">
             <div class="accordion-header">Acara rejam lembing<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                   
                </div>
            </div>
            <div class="accordion-item">
             <div class="accordion-header">Acara lontar peluru<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                   
                </div>
            </div>
        </div>
       
    </center>
    <?php
                    include 'connection.php'; // Include database connection file

                    // Retrieve data from the database
                    $sql = "SELECT * FROM presence_table";
                    $result = mysqli_query($connection, $sql);

                    if (mysqli_num_rows($result) > 0) {
                    // Loop through each row
                        while ($row = mysqli_fetch_assoc($result)) {
                            // Store the data in variables
                            $presenceId = $row['presenceid'];
                            $sportNumber = $row['sportnumber'];
                            $matchId = $row['matchid'];
                            $distance = $row['distance'];
                            $duration = $row['duration'];
                            $score = $row['score'];

                        // Calculate top performers, update TotalPoints, and display winners (to be implemented)
                        }
                    } else {
                        echo "<p>No data found.</p>";
                    }

                    // Close database connection
                    mysqli_close($connection);
        ?>
         <?php
            // Inside the while loop, after calculating top performers

            // Update TotalPoints in the Houses table
            $sqlUpdate = "UPDATE Houses SET TotalPoints = TotalPoints + $score WHERE HouseID = $houseId";
            if (mysqli_query($connection, $sqlUpdate)) {
                echo "TotalPoints updated successfully for HouseID: $houseId";
            } else {
                echo "Error updating TotalPoints: " . mysqli_error($connection);
            }
        ?>
</body>
</html>