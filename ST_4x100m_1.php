<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="form.css">
    <link rel="stylesheet" href="button.css">
    <link rel="stylesheet" href="menu.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        .popup-form {
            display: none;
            position: fixed;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            padding: 10px;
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
        .button-container {
            display: flex; /* Use flexbox layout */
            align-items: center; /* Align items vertically */
        }

        .button-container a,
        .button-container button {
             margin-right: 10px; /* Add some margin between the buttons */
        }

    </style>
    <title>E-Tournament</title>
</head>
<body>
    <?php
         // Sambung ke pangkalan data
         include 'connection.php';
         include 'menu_teacher1.php';
    ?>
    <div class="kandungan">
        <h3 class="panjang">Tambah Pelajar</h3>
        <form class="panjang" action="matches2.php" method="POST">
            <input type="hidden" name="MatchID" value="12">
            <table>
                <tr>
                    <td>
                        <select name="SportNumber">
                            <?php
                                $sql = "SELECT * FROM students WHERE SportNumber LIKE 'N%' AND Members = 'ATHLETIC' || 'athletic' || 'Olahragawan'";
                                $result = mysqli_query($connection, $sql);
                                while ($students = mysqli_fetch_array($result)) {
                                    $sportNumber = $students['SportNumber'];
                                    $query = "SELECT Name FROM students WHERE SportNumber = '$sportNumber'";
                                    $studentResult = mysqli_query($connection, $query);
                                    $student = mysqli_fetch_assoc($studentResult);
                                    $selected = ($students['SportNumber'] == $student_data['SportNumber']) ? 'selected' : '';
                                    echo "<option value='$students[SportNumber]' $selected>$student[Name]</option>";
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>
                        <select name="Category" id="Category">
                            <option value="L18">L18</option>
                            <option value="P18">P18</option>
                            <option value="L15">L15</option>
                            <option value="P15">P15</option>
                            <option value="L14">L14</option>
                            <option value="P14">P14</option>
                        </select>
                    </td>
                </tr>
            </table>
            <button type="submit">Submit</button>
        </form>
    </div>
    <center>
        <H1>ACARA LARI 4x100M</H1>
        <div class="accordion">
            <div class="accordion-item">
             <div class="accordion-header">Category L18<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                    <?php
                        include 'connection.php';
                        $sql = "SELECT * FROM presence WHERE  SportNumber LIKE 'N%' AND Category = 'L18' AND MatchID ='12'";
                        $result = mysqli_query($connection, $sql);
                        while ($presence = mysqli_fetch_array($result)) {
                            $sportNumber = $presence['SportNumber'];
                            $query = "SELECT Name FROM students WHERE SportNumber = '$sportNumber'";
                            $studentResult = mysqli_query($connection, $query);
                            $student = mysqli_fetch_assoc($studentResult);
                            echo "<div class='accordion-content'>";
                            echo "<div class='data-container'>";
                            echo "<p>Nama: " . $student['Name'] . "</p>";
                            echo "<p>SportNumber: " . $presence['SportNumber'] . "</p>";
                            echo "<div class='button-container'>";
                            echo "<a href='delete_presence.php?id=" . $presence['PresenceID'] . "'>Delete</a>";
                            echo "<button onclick='openUpdateForm(\"" . $presence['PresenceID'] . "\", \"" . $presence['SportNumber'] . "\", \"" . $presence['Category'] . "\")'>Update</button>";
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";
                        }
                    ?>    
                </div>
            </div>
            <div class="accordion-item">
             <div class="accordion-header">Category P18<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                    <?php
                        include 'connection.php';
                        $sql = "SELECT * FROM presence WHERE SportNumber LIKE 'N%' AND Category = 'P18' AND MatchID ='12'";
                        $result = mysqli_query($connection, $sql);
                        while ($presence = mysqli_fetch_array($result)) {
                            $sportNumber = $presence['SportNumber'];
                            $query = "SELECT Name FROM students WHERE SportNumber = '$sportNumber'";
                            $studentResult = mysqli_query($connection, $query);
                            $student = mysqli_fetch_assoc($studentResult);
                            echo "<div class='accordion-content'>";
                            echo "<div class='data-container'>";
                            echo "<p>Nama: " . $student['Name'] . "</p>";
                            echo "<p>SportNumber: " . $presence['SportNumber'] . "</p>";
                            echo "<div class='button-container'>";
                            echo "<a href='delete_presence.php?id=" . $presence['PresenceID'] . "'>Delete</a>";
                            echo "<button onclick='openUpdateForm(\"" . $presence['PresenceID'] . "\", \"" . $presence['SportNumber'] . "\", \"" . $presence['Category'] . "\")'>Update</button>";
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";
                        }
                    ?>    
                </div>
            </div>
            <div class="accordion-item">
             <div class="accordion-header">Category L15<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                    <?php
                        include 'connection.php';
                        $sql = "SELECT * FROM presence WHERE SportNumber LIKE 'N%' AND Category = 'L15' AND MatchID ='12'";
                        $result = mysqli_query($connection, $sql);
                        while ($presence = mysqli_fetch_array($result)) {
                            $sportNumber = $presence['SportNumber'];
                            $query = "SELECT Name FROM students WHERE SportNumber = '$sportNumber'";
                            $studentResult = mysqli_query($connection, $query);
                            $student = mysqli_fetch_assoc($studentResult);
                            echo "<div class='accordion-content'>";
                            echo "<div class='data-container'>";
                            echo "<p>Nama: " . $student['Name'] . "</p>";
                            echo "<p>SportNumber: " . $presence['SportNumber'] . "</p>";
                            echo "<div class='button-container'>";
                            echo "<a href='delete_presence.php?id=" . $presence['PresenceID'] . "'>Delete</a>";
                            echo "<button onclick='openUpdateForm(\"" . $presence['PresenceID'] . "\", \"" . $presence['SportNumber'] . "\", \"" . $presence['Category'] . "\")'>Update</button>";
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";
                        }
                    ?>    
                </div>
            </div>
            <div class="accordion-item">
             <div class="accordion-header">Category P15<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                    <?php
                        include 'connection.php';
                        $sql = "SELECT * FROM presence WHERE SportNumber LIKE 'N%' AND Category = 'P15' AND MatchID ='12'";
                        $result = mysqli_query($connection, $sql);
                        while ($presence = mysqli_fetch_array($result)) {
                            $sportNumber = $presence['SportNumber'];
                            $query = "SELECT Name FROM students WHERE SportNumber = '$sportNumber'";
                            $studentResult = mysqli_query($connection, $query);
                            $student = mysqli_fetch_assoc($studentResult);
                            echo "<div class='accordion-content'>";
                            echo "<div class='data-container'>";
                            echo "<p>Nama: " . $student['Name'] . "</p>";
                            echo "<p>SportNumber: " . $presence['SportNumber'] . "</p>";
                            echo "<div class='button-container'>";
                            echo "<a href='delete_presence.php?id=" . $presence['PresenceID'] . "'>Delete</a>";
                            echo "<button onclick='openUpdateForm(\"" . $presence['PresenceID'] . "\", \"" . $presence['SportNumber'] . "\", \"" . $presence['Category'] . "\")'>Update</button>";
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";
                        }
                    ?>    
                </div>
            </div>
            <div class="accordion-item">
             <div class="accordion-header">Category L14<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                    <?php
                        include 'connection.php';
                        $sql = "SELECT * FROM presence WHERE SportNumber LIKE 'N%' AND Category = 'L14' AND MatchID ='12'";
                        $result = mysqli_query($connection, $sql);
                        while ($presence = mysqli_fetch_array($result)) {
                            $sportNumber = $presence['SportNumber'];
                            $query = "SELECT Name FROM students WHERE SportNumber = '$sportNumber'";
                            $studentResult = mysqli_query($connection, $query);
                            $student = mysqli_fetch_assoc($studentResult);
                            echo "<div class='accordion-content'>";
                            echo "<div class='data-container'>";
                            echo "<p>Nama: " . $student['Name'] . "</p>";
                            echo "<p>SportNumber: " . $presence['SportNumber'] . "</p>";
                            echo "<div class='button-container'>";
                            echo "<a href='delete_presence.php?id=" . $presence['PresenceID'] . "'>Delete</a>";
                            echo "<button onclick='openUpdateForm(\"" . $presence['PresenceID'] . "\", \"" . $presence['SportNumber'] . "\", \"" . $presence['Category'] . "\")'>Update</button>";
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";
                        }
                    ?>    
                </div>
            </div>
            <div class="accordion-item">
             <div class="accordion-header">Category P14<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                    <?php
                        include 'connection.php';
                        $sql = "SELECT * FROM presence WHERE SportNumber LIKE 'N%' AND Category = 'P14' AND MatchID ='12'";
                        $result = mysqli_query($connection, $sql);
                        while ($presence = mysqli_fetch_array($result)) {
                            $sportNumber = $presence['SportNumber'];
                            $query = "SELECT Name FROM students WHERE SportNumber = '$sportNumber'";
                            $studentResult = mysqli_query($connection, $query);
                            $student = mysqli_fetch_assoc($studentResult);
                            echo "<div class='accordion-content'>";
                            echo "<div class='data-container'>";
                            echo "<p>Nama: " . $student['Name'] . "</p>";
                            echo "<p>SportNumber: " . $presence['SportNumber'] . "</p>";
                            echo "<div class='button-container'>";
                            echo "<a href='delete_presence.php?id=" . $presence['PresenceID'] . "'>Delete</a>";
                            echo "<button onclick='openUpdateForm(\"" . $presence['PresenceID'] . "\", \"" . $presence['SportNumber'] . "\", \"" . $presence['Category'] . "\")'>Update</button>";
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";
                        }
                    ?>    
                </div>
            </div>
        </div>
    </center>
    <div id="updateForm" class="popup-form">
        <div class="form-container">
            <h3>Update Data</h3>
            <!-- Form for updating data -->
            <form action="update_presence.php" method="POST">
                <!-- Input fields for data to be updated -->
                <input type="hidden" id="updatePresenceID" name="presence_id">
                <input type="text" id="updateSportNumber" name="sport_number" placeholder="Sport Number">
                <select id="updateCategory" name="Category">
                            <option value="L18">L18</option>
                            <option value="P18">P18</option>
                            <option value="L15">L15</option>
                            <option value="P15">P15</option>
                            <option value="L14">L14</option>
                            <option value="P14">P14</option>
                </select>
                <!-- Add more input fields as needed -->
                <button type="submit">Update</button>
            </form>
             <button type="button" class="btn cancel" onclick="closeUpdateForm()">Cancel</button>
        </div>
    </div>
<script>
  // JavaScript to handle accordion functionality
  const accordionItems = document.querySelectorAll('.accordion-item');

  accordionItems.forEach(item => {
    const header = item.querySelector('.accordion-header');
    header.addEventListener('click', () => {
      accordionItems.forEach(otherItem => {
        if (otherItem !== item) {
          otherItem.classList.remove('active');
        }
      });
      item.classList.toggle('active');
    });
  });

  // Function to display the update form
  function openUpdateForm(presenceID, sportNumber, category) {
    document.getElementById("updatePresenceID").value = presenceID;
    document.getElementById("updateSportNumber").value = sportNumber;
    document.getElementById("updateCategory").value = category;
    document.getElementById("updateForm").style.display = "block";
  }

  // Function to close the update form
  function closeUpdateForm() {
    document.getElementById("updateForm").style.display = "none";
  }
</script>
</body>
</html>
