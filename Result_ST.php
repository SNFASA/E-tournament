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
        return $b['Duration'] <=> $a['Duration'];  // Urutan menurun  untuk Duration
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
        $stmt = $connection->prepare("SELECT SUM(p.Score) AS TotalPoints FROM presence p JOIN students s ON p.SportNumber = s.SportNumber WHERE s.HouseID = :houseID");
        $stmt->bindParam(':houseID', $houseID);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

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
    $stmt = $connection->query("SELECT * FROM presence");
    $presences = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Kumpulkan mengikut MatchID
    $groupedPresences = [];
    foreach ($presences as $presence) {
        $matchID = $presence['MatchID'];
        if (!isset($groupedPresences[$matchID])) {
            $groupedPresences[$matchID] = [];
        }
        $groupedPresences[$matchID][] = $presence;
    }

    foreach ($groupedPresences as $matchID => $presences) {
        // Sorting berdasarkan MatchID
        if (in_array($matchID, [5, 6, 8, 9])) {
            $sortedArray = sortDistance($presences);
        } else {
            $sortedArray = sortDuration($presences);
        }

        $scoreForMatchID = isset($rankScore[$matchID]) ? $rankScore[$matchID] : [];

        foreach ($sortedArray as $index => $presence) {
            $presenceID = $presence['PresenceID'];
            $sportNumber = $presence['SportNumber'];
            $ranking = $index + 1;
            $score = isset($scoreForMatchID[$ranking]) ? $scoreForMatchID[$ranking] : 1;

            calculateScore($presenceID, $score, $ranking, $connection);

            $stmt = $connection->prepare("SELECT HouseID FROM students WHERE SportNumber = :sportNumber");
            $stmt->bindParam(':sportNumber', $sportNumber);
            $stmt->execute();
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
            $houseID = $student['HouseID'];

            calculateTotalPoint($houseID, $connection);
        }
    }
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
        }

        /* CSS untuk ikon peringkat */
        .rank-icon {
            width: 20px;
            height: auto;
        }
    </style>
</head>
<body>

    
<h1>KEDUDUKAN RUMAH SUKAN</h1>
<div class="parent">
    <div class="div3">
        <table>
            <thead>
                <tr>
                    <th>Rumah Sukan</th>
                    <th><img src="assets/1st.png" alt="" style="width: 50px;"></th>
                    <th><img src="assets/2nd.png" alt="" style="width: 50px;"></th>
                    <th><img src="assets/3rd.png" alt="" style="width: 50px;"></th>
                    <th>Jumlah Mata</th>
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
<h1>Senarai pemenang </h1>
<?php
try {
    $stmt = $connection->query("SELECT * FROM presence");
    $presences = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $events = array(
        1 => "Acara 100m" ,
        2 => "Acara 200m",
        3 => "Acara 400m" ,
        4 => "Acara 800m" ,
        5 => "Acara Lompat tinggi",
        6 => "Acara Lompat Jauh" ,
        7 => "Lompat Kijang",
        8 => "Acara Lempar Cakera",
        9 => "Acara Lontar Peluru" ,
        10 => "Acara Rejam Lembing",
        11 => "Acara Tarik Tali",
        12 => "Acara 4x100m",
        13 => "Acara 4x200m",
        14 => "Acara 4x400m",
        15 => "Acara 4x800m",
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
                            <th>Sport Number</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM presence WHERE MatchID = :matchID ORDER BY Ranking LIMIT 3 ";
                        $stmt = $connection->prepare($sql);
                        $stmt->bindParam(':matchID', $matchID);
                        $stmt->execute();
                        $count = 1;
                        while ($presence = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $sportNumber = $presence['SportNumber'];
                            $query = "SELECT Name FROM students WHERE SportNumber = '$sportNumber'";
                            $studentResult = $connection->query($query);
                            $student = $studentResult->fetch(PDO::FETCH_ASSOC);
                            ?>
                            <tr>
                                <td>
                                    <?php
                                    if ($count == 1) {
                                        echo '<img src="assets/1st.png" alt="1st" style="width: 20px;">';
                                    } elseif ($count == 2) {
                                        echo '<img src="assets/2nd.png" alt="2nd" style="width: 20px;">';
                                    } elseif ($count == 3) {
                                        echo '<img src="assets/3rd.png" alt="3rd" style="width: 20px;">';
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
    
        <?php
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
</div>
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
