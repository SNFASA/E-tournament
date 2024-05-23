<?php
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

function sortDistance($array) {
    usort($array, function($a, $b) {
        return $a['Distance'] <=> $b['Distance'];
    });
    return $array;
}

function sortDuration($array) {
    usort($array, function($a, $b) {
        return $a['Duration'] <=> $b['Duration'];
    });
    return $array;
}

function calculateScore($presenceID, $score, $connection) {
    try {
        $stmt = $connection->prepare("UPDATE presence SET Score = :score WHERE PresenceID = :presenceID");
        $stmt->bindParam(':score', $score);
        $stmt->bindParam(':presenceID', $presenceID);
        $stmt->execute();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

function calculateTotalPoint($sportNumber, $connection) {
    try {
        $stmt = $connection->prepare("SELECT SUM(Score) AS TotalPoints FROM presence WHERE SportNumber = :sportNumber");
        $stmt->bindParam(':sportNumber', $sportNumber);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt = $connection->prepare("SELECT HouseID FROM students WHERE SportNumber = :sportNumber");
        $stmt->bindParam(':sportNumber', $sportNumber);
        $stmt->execute();
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        $houseID = $student['HouseID'];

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

$connection = connectDB();

try {
    $stmt = $connection->query("SELECT * FROM presence");
    $presences = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $sortedByDistance = sortDistance($presences);
    $sortedByDuration = sortDuration($presences);

    foreach ($presences as $key => $presence) {
        $presenceID = $presence['PresenceID'];
        $sportNumber = $presence['SportNumber'];
        $matchID = $presence['MatchID'];

        if (isset($rankScore[$matchID])) {
            $scoreForMatchID = $rankScore[$matchID];

            $sortedArray = in_array($matchID, [5, 6, 8, 9]) ? $sortedByDistance : $sortedByDuration;

            foreach ($sortedArray as $index => $sortedPresence) {
                if ($sortedPresence['PresenceID'] == $presenceID) {
                    $ranking = $index + 1;
                    $score = isset($scoreForMatchID[$ranking]) ? $scoreForMatchID[$ranking] : 1;
                    break;
                }
            }

            calculateScore($presenceID, $score, $connection);
            calculateTotalPoint($sportNumber, $connection);
        }
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
