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

function sortDistance($array) {
    usort($array, function($a, $b) {
        return $b['Distance'] <=> $a['Distance'];  // Urutan menurun untuk Distance
    });
    return $array;
}

function sortDuration($array) {
    usort($array, function($a, $b) {
        return $a['Duration'] <=> $b['Duration'];  // Urutan naik untuk Duration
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
        $stmt = $connection->prepare("SELECT SUM(p.Score) AS TotalPoints FROM presence p JOIN students s ON p.SportNumber = s.SportNumber WHERE s.HouseID = :houseID AND p.MatchID BETWEEN 1 AND 15");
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
    1 => array(1 => 7, 2 => 5, 3 => 3, 4 => 1),
    2 => array(1 => 7, 2 => 5, 3 => 3, 4 => 1),
    3 => array(1 => 7, 2 => 5, 3 => 3, 4 => 1),
    4 => array(1 => 7, 2 => 5, 3 => 3, 4 => 1),
    5 => array(1 => 7, 2 => 5, 3 => 3, 4 => 1),
    6 => array(1 => 7, 2 => 5, 3 => 3, 4 => 1),
    7 => array(1 => 7, 2 => 5, 3 => 3, 4 => 1),
    8 => array(1 => 7, 2 => 5, 3 => 3, 4 => 1),
    9 => array(1 => 7, 2 => 5, 3 => 3, 4 => 1),
    10 => array(1 => 7, 2 => 5, 3 => 3, 4 => 1),
    11 => array(1 => 15, 2 => 10, 3 => 7, 4 => 5),
    12 => array(1 => 10, 2 => 7, 3 => 5, 4 => 3),
    13 => array(1 => 10, 2 => 7, 3 => 5, 4 => 3),
    14 => array(1 => 10, 2 => 7, 3 => 5, 4 => 3),
    15 => array(1 => 10, 2 => 7, 3 => 5, 4 => 3),
);

try {
    // Mulai blok try
    for ($i = 1; $i <= 15; $i++) {
        // Loop untuk setiap MatchID dari 1 hingga 15

        // Eksekusi kueri UPDATE untuk menghitung peringkat
        if ($i >= 1 && $i <= 4) {
            // Sorting berdasarkan Duration untuk MatchID 1-4
            $stmt = $connection->prepare("UPDATE presence p1
                JOIN (
                    SELECT PresenceID, DENSE_RANK() OVER (ORDER BY Duration ASC) AS NewRank
                    FROM presence
                    WHERE MatchID = :matchID
                ) AS ranked_data
                ON p1.PresenceID = ranked_data.PresenceID
                SET p1.Ranking = ranked_data.NewRank;
            ");
        } elseif ($i >= 12 && $i <= 15) {
            // Sorting berdasarkan DENSE_RANK untuk MatchID 12-15
            $stmt = $connection->prepare("UPDATE presence p1
                JOIN (
                    SELECT PresenceID, DENSE_RANK() OVER (ORDER BY Duration ASC) AS NewRank
                    FROM presence
                    WHERE MatchID = :matchID
                ) AS ranked_data
                ON p1.PresenceID = ranked_data.PresenceID
                SET p1.Ranking = ranked_data.NewRank;
            ");
        } else {
            // Sorting berdasarkan Distance untuk MatchID 5-11
            $stmt = $connection->prepare("UPDATE presence p1
                JOIN (
                    SELECT PresenceID, Distance,
                           @curRank := IF(@prevVal = Distance, @curRank, @incRank) AS NewRank,
                           @incRank := @incRank + 1,
                           @prevVal := Distance
                    FROM presence
                    JOIN (SELECT @curRank :=0, @prevVal := NULL, @incRank := 1) r
                    WHERE MatchID = :matchID
                    ORDER BY Distance DESC
                ) AS ranked_data
                ON p1.PresenceID = ranked_data.PresenceID
                SET p1.Ranking = ranked_data.NewRank;
            ");
        }

        $stmt->bindParam(':matchID', $i);
        $stmt->execute();

        // Mendapatkan skor dari array $rankScore
        $scoreArray = isset($rankScore[$i]) ? $rankScore[$i] : array();

        // Mendapatkan semua data kehadiran untuk pertandingan saat ini
        $stmt = $connection->prepare("SELECT * FROM presence WHERE MatchID = :matchID");
        $stmt->bindParam(':matchID', $i);
        $stmt->execute();
        $presences = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

        // Tambahkan pesan echo untuk mengetahui apakah query dijalankan tanpa kesalahan
        //echo "UPDATE success for MatchID: $i<br>";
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
                    // Mengira jumlah 1st, 2nd, dan 3rd bagi setiap HouseID
                    $houseRanks = [];
                    $sql = "SELECT s.HouseID, p.Ranking, COUNT(*) AS count FROM presence p JOIN students s ON p.SportNumber = s.SportNumber GROUP BY s.HouseID, p.Ranking";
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

        $events = array(
            1 => "Event  100m",
            2 => "Event  200m",
            3 => "Event  400m",
            4 => "Event  800m",
            5 => "Event High jump",
            6 => "Event   Long jump",
            7 => "Event Triple jump",
            8 => "Event Throw Discus",
            9 => "Event  Bullet-Throwing",
            10 => "Event   Jevelin",
            11 => "Event  Tug of War",
            12 => "Event  4x100m",
            13 => "Event  4x200m",
            14 => "Event  4x400m",
            15 => "Event  4x800m",
        );

        foreach ($events as $matchID => $eventName) {
            ?>
            <div class="accordion">
                <div class="accordion-item">
                    <div class="accordion-header"><?php echo $eventName; ?><i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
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
                                $sql = "SELECT * FROM presence WHERE MatchID = :matchID AND Ranking <= " . (($matchID <= 10) ? 3 : 3)." ORDER BY Ranking ASC";
                                $stmt = $connection->prepare($sql);
                                $stmt->bindParam(':matchID', $matchID);
                                $stmt->execute();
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
                                    $count++;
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
