<?php
include 'menu_secretaries.php';

function connectDB() {
    $host = "localhost";
    $user = 'root';
    $password = '';
    $database = 'e-tournament';

    try {
        $conn = new PDO("mysql:host=$host;dbname=$database", $user, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}

$connection = connectDB();

function sortDuration($array) {
    usort($array, function($a, $b) {
        return $b['Duration'] <=> $a['Duration'];  // Urutan menurun untuk Duration
    });
    return $array;
}

function calculateScore($presenceID, $score, $ranking, $connection) {
    try {
        $stmt = $connection->prepare("UPDATE presence SET Score = :score, Ranking = :ranking WHERE PresenceID = :presenceID");
        $stmt->bindParam(':score', $score);
        $stmt->bindParam(':ranking', $ranking);
        $stmt->bindParam(':presenceID', $presenceID);
        $stmt->execute();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

function calculateTotalPoint($houseID, $connection) {
    try {
        // Hitung total nilai (Score) hanya untuk MatchID antara 1 dan 15
        $stmt = $connection->prepare("SELECT SUM(p.Score) AS TotalPoints FROM presence p JOIN students s ON p.SportNumber = s.SportNumber WHERE s.HouseID = :houseID AND p.MatchID = 16");
        $stmt->bindParam(':houseID', $houseID);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Update total nilai (TotalPoints) pada tabel houses
        $stmt = $connection->prepare("UPDATE houses SET TotalPoints = :totalPoints WHERE HouseID = :houseID");
        $stmt->bindParam(':totalPoints', $result['TotalPoints']);
        $stmt->bindParam(':houseID', $houseID);
        $stmt->execute();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}


$rankScore = array(
    16 => array(
        1 => 41,
        2 => 39,
        3 => 37,
        4 => 35,
        5 => 33,
        6 => 31,
        7 => 29,
        8 => 27,
        9 => 25,
        10 => 23,
        11 => 21,
        12 => 20,
        13 => 19,
        14 => 18,
        15 => 17,
        16 => 16,
        17 => 15,
        18 => 14,
        19 => 13,
        20 => 12,
        21 => 11,
        22 => 10,
        23 => 9,
        24 => 8,
        25 => 7,
        26 => 6,
        27 => 5,
        28 => 4,
        29 => 3,
        30 => 2,
        31 => 1 // 2 minit seterusnya
    )
);

try {
    // Mulai blok try
    // Ambil semua kategori yang unik
    $stmt = $connection->query("SELECT DISTINCT Category FROM presence WHERE MatchID = 16");
    $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

    // Loop melalui setiap kategori
    foreach ($categories as $category) {
        try {
            // Eksekusi kueri UPDATE untuk menghitung peringkat hanya untuk MatchID = 16 dan kategori tertentu
            $stmt = $connection->prepare("
                SET @rank = 0;
                UPDATE presence p1
                JOIN (
                    SELECT PresenceID, @rank := @rank + 1 AS NewRank
                    FROM presence
                    WHERE MatchID = 16 AND Category = :category
                    ORDER BY Duration DESC  -- Urutkan berdasarkan durasi turun
                ) AS ranked_data
                ON p1.PresenceID = ranked_data.PresenceID
                SET p1.Ranking = ranked_data.NewRank
                WHERE p1.MatchID = 16 AND p1.Category = :category;  -- Hanya update entri untuk MatchID = 16 dan kategori tertentu
            ");
            $stmt->bindParam(':category', $category);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    // Mendapatkan semua data kehadiran untuk MatchID = 16
    $stmt = $connection->prepare("SELECT * FROM presence WHERE MatchID = 16");
    $stmt->execute();
    $presences = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Mendapatkan skor dari array $rankScore untuk MatchID = 16
    $scoreArray = isset($rankScore[16]) ? $rankScore[16] : array();

    // Menghitung dan memperbarui skor berdasarkan array $rankScore
    foreach ($presences as $index => $presence) {
        $presenceID = $presence['PresenceID'];
        $ranking = $presence['Ranking'];
        $score = isset($scoreArray[$ranking]) ? $scoreArray[$ranking] : 0;
        calculateScore($presenceID, $score, $ranking, $connection);
    }

    // Menghitung dan memperbarui TotalPoints untuk setiap rumah sukan
    $stmt = $connection->query("SELECT DISTINCT HouseID FROM students");
    $houseIDs = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($houseIDs as $houseID) {
        calculateTotalPoint($houseID, $connection);
    }

    // Akhir blok try
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="form.css">
    <link rel="stylesheet" href="button.css">
    <link rel="stylesheet" href="menu.css">
    <link rel="stylesheet" href="table.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <title>E-Tournament</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        /* CSS untuk ikon peringkat */
        .rank-icon {
            width: 20px;
            height: auto;
        }
    </style>
</head>
<body>

    
<h1>SPORTS HOUSE RANKING</h1>
<div class="parent">
    <div class="div3">
        <table>
            <thead>
                <tr>
                    <th>Sports House</th>
                    <th><img src="assets/1st.png" alt="" style="width: 50px;"></th>
                    <th><img src="assets/2nd.png" alt="" style="width: 50px;"></th>
                    <th><img src="assets/3rd.png" alt="" style="width: 50px;"></th>
                    <th>Total point</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    // Calculate the number of 1st, 2nd, and 3rd positions for each HouseID
                    $houseRanks = [];
                    $sql = "SELECT s.HouseID, p.Ranking, COUNT(*) AS count FROM presence p JOIN students s ON p.SportNumber = s.SportNumber WHERE p.MatchID = 16 GROUP BY s.HouseID, p.Ranking";
                    $result = $connection->query($sql);
                    
                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        $houseID = $row['HouseID'];
                        $ranking = $row['Ranking'];
                        $count = $row['count'];
                        if (!isset($houseRanks[$houseID])) {
                            $houseRanks[$houseID] = ['1st' => 0, '2nd' => 0, '3rd' => 0];
                        }
                        if ($ranking == 1) {
                            $houseRanks[$houseID]['1st'] += $count;
                        } elseif ($ranking == 2) {
                            $houseRanks[$houseID]['2nd'] += $count;
                        } elseif ($ranking == 3) {
                            $houseRanks[$houseID]['3rd'] += $count;
                        }
                    }

                    // Retrieve the total points for each house and display the standings
                    $sql = "SELECT * FROM houses ORDER BY TotalPoints DESC";
                    $result = $connection->query($sql);

                    if ($result->rowCount() > 0) {
                        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            $houseID = $row['HouseID'];
                            echo "<tr>";
                            echo "<td>" . $row['HouseName'] . "</td>";
                            echo "<td>" . (isset($houseRanks[$houseID]['1st']) ? $houseRanks[$houseID]['1st'] : 0) . "</td>";
                            echo "<td>" . (isset($houseRanks[$houseID]['2nd']) ? $houseRanks[$houseID]['2nd'] : 0) . "</td>";
                            echo "<td>" . (isset($houseRanks[$houseID]['3rd']) ? $houseRanks[$houseID]['3rd'] : 0) . "</td>";
                            echo "<td>" . $row['TotalPoints'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No data available</td></tr>";
                    }
                ?>
            </tbody>
        </table>
    </div>
</div>


<center>
    <h1>List of winners</h1>
    <?php
  try {
      $stmt = $connection->query("SELECT * FROM presence");
      $presences = $stmt->fetchAll(PDO::FETCH_ASSOC);
  
      $categories = array("L18", "P18", "L15", "P15", "L14", "P14");
  
      foreach ($categories as $category) {
          ?>
          <div class="accordion">
              <div class="accordion-item">
                  <div class="accordion-header"><?php echo $category; ?><i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                  <div class="accordion-content">
                      <table>
                          <thead>
                              <tr>
                                  <th>Ranking</th>
                                  <th>SportNumber</th>
                                  <th>Name</th>
                                  <th>Category</th>
                              </tr>
                          </thead>
                          <tbody>
                          <?php
                          // Prepare SQL query for the current category
                          $sql = "SELECT * FROM presence WHERE MatchID = 16 AND Category = :category AND Ranking <= 10 ORDER BY Ranking ASC";
                          $stmt = $connection->prepare($sql);
                          $stmt->bindParam(':category', $category);
                          $stmt->execute();
  
                          // Loop through the winners for the current category and display them in the table
                          while ($presence = $stmt->fetch(PDO::FETCH_ASSOC)) {
                              $sportNumber = $presence['SportNumber'];
                              $query = "SELECT Name FROM students WHERE SportNumber = '$sportNumber'";
                              $studentResult = $connection->query($query);
                              $student = $studentResult->fetch(PDO::FETCH_ASSOC);
                              ?>
                              <tr>
                                  <td>
                                      <?php
                                      if ($presence['Ranking'] == 1) {
                                          echo '<img src="assets/1st.png" alt="1st" style="width: 20px;">';
                                      } elseif ($presence['Ranking'] == 2) {
                                          echo '<img src="assets/2nd.png" alt="2nd" style="width: 20px;">';
                                      } elseif ($presence['Ranking'] == 3) {
                                          echo '<img src="assets/3rd.png" alt="3rd" style="width: 20px;">';
                                      } else {
                                          echo $presence['Ranking'];
                                      }
                                      ?>
                                  </td>
                                  <td><?php echo $presence['SportNumber']; ?></td>
                                  <td><?php echo $student['Name']; ?></td>
                                  <td><?php echo $presence['Category']; ?></td>
                              </tr>
                              <?php
                          }
                          ?>
                          </tbody>
                      </table>
                  </div>
              </div>
          </div>
          <?php
      }
  } catch (PDOException $e) {
      echo "Error: " . $e->getMessage();
  }
  ?>
  
   

</center>


<script>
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
</script>

</body>
</html>
