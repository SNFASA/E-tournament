<?php
function connectDB() {
    $host = "localhost";
    $user = 'root';
    $password = '';
    $database ='e-tournament';

    try {
        $conn = new PDO("mysql:host=$host;dbname=$database", $user, $password);
        // Set mode error menjadi exception
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch(PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}

// Fungsi untuk melakukan sorting nilai Distance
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

// Fungsi untuk menghitung nilai Score dan mengupdate tabel presence
function calculateScore($presenceID, $score, $connection) {
    try {
        $stmt = $connection->prepare("UPDATE presence SET Score = :score WHERE PresenceID = :presenceID");
        $stmt->bindParam(':score', $score);
        $stmt->bindParam(':presenceID', $presenceID);
        $stmt->execute();
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Fungsi untuk menghitung Total Point dan mengupdate tabel House
function calculateTotalPoint($sportNumber, $connection) {
    try {
        $stmt = $connection->prepare("SELECT SUM(Score) AS TotalPoints FROM presence WHERE SportNumber = :sportNumber");
        $stmt->bindParam(':sportNumber', $sportNumber);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Dapatkan HouseID dari tabel students
        $stmt = $connection->prepare("SELECT HouseID FROM students WHERE SportNumber = :sportNumber");
        $stmt->bindParam(':sportNumber', $sportNumber);
        $stmt->execute();
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        $houseID = $student['HouseID'];

        // Update tabel House dengan Total Point yang dihitung
        $stmt = $connection->prepare("UPDATE houses SET TotalPoints = :totalPoints WHERE HouseID = :houseID");
        $stmt->bindParam(':totalPoints', $result['TotalPoints']);
        $stmt->bindParam(':houseID', $houseID);
        $stmt->execute();
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Array yang menyimpan nilai score berdasarkan ranking untuk setiap MatchID
// Array yang menyimpan nilai score berdasarkan ranking untuk setiap MatchID
$rankScore = array(
    1 => array( // MatchID = 1
        1 => 7, // Johan
        2 => 5, // Naib Johan
        3 => 3, // Ketiga
        4 => 1, // Keempat
    ),
    2 => array( // MatchID = 2
        1 => 7, // Johan
        2 => 5, // Naib Johan
        3 => 3, // Ketiga
        4 => 1, // Keempat
    ),
    3 => array( // MatchID = 3
        1 => 7, // Johan
        2 => 5, // Naib Johan
        3 => 3, // Ketiga
        4 => 1, // Keempat
    ),
    4 => array( // MatchID = 4
        1 => 7, // Johan
        2 => 5, // Naib Johan
        3 => 3, // Ketiga
        4 => 1, // Keempat
    ),
    5 => array( // MatchID = 5
        1 => 7, // Johan
        2 => 5, // Naib Johan
        3 => 3, // Ketiga
        4 => 1, // Keempat
    ),
    6 => array( // MatchID = 6
        1 => 7, // Johan
        2 => 5, // Naib Johan
        3 => 3, // Ketiga
        4 => 1, // Keempat
    ),
    7 => array( // MatchID = 7
        1 => 7, // Johan
        2 => 5, // Naib Johan
        3 => 3, // Ketiga
        4 => 1, // Keempat
    ),
    8 => array( // MatchID = 8
        1 => 7, // Johan
        2 => 5, // Naib Johan
        3 => 3, // Ketiga
        4 => 1, // Keempat
    ),
    9 => array( // MatchID = 9
        1 => 7, // Johan
        2 => 5, // Naib Johan
        3 => 3, // Ketiga
        4 => 1, // Keempat
    ),
    10 => array( // MatchID = 10
        1 => 7, // Johan
        2 => 5, // Naib Johan
        3 => 3, // Ketiga
        4 => 1, // Keempat
    ),
    11 => array( // MatchID = 11
        1 => 15, // Johan
        2 => 10, // Naib Johan
        3 => 7, // Ketiga
        4 => 5, // Keempat
    ),
    12 => array( // MatchID = 12
        1 => 10, // Johan
        2 => 7, // Naib Johan
        3 => 5, // Ketiga
        4 => 3, // Keempat
    ),
    13 => array( // MatchID = 13
        1 => 10, // Johan
        2 => 7, // Naib Johan
        3 => 5, // Ketiga
        4 => 3, // Keempat
    ),
    14 => array( // MatchID = 14
        1 => 10, // Johan
        2 => 7, // Naib Johan
        3 => 5, // Ketiga
        4 => 3, // Keempat
    ),
    15 => array( // MatchID = 15
        1 => 10, // Johan
        2 => 7, // Naib Johan
        3 => 5, // Ketiga
        4 => 3, // Keempat
    ),
    
);

$connection = connectDB(); //  perlu menulis kode untuk fungsi connectDB 
try {
    // Ambil data dari tabel presence
    $stmt = $connection->query("SELECT * FROM presence");
    $presences = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Sorting berdasarkan Distance
    $sortedByDistance = sortDistance($presences);
    $sortedByDuration = sortDuration($presences);

    // Proses data presences
    foreach ($presences as $key => $presence) {
        $presenceID = $presence['PresenceID'];
        $sportNumber = $presence['SportNumber'];
        $matchID = $presence['MatchID'];

        // Perhitungan Score berdasarkan peringkat untuk setiap MatchID
        if (isset($rankScore[$matchID])) {
            // Dapatkan peringkat untuk MatchID tertentu
            $scoreForMatchID = $rankScore[$matchID];

            // Ambil skor default jika tidak ada peringkat untuk MatchID ini
            $score = end($rankScore[$matchID]);

            // Menghitung dan menyimpan Score
            calculateScore($presenceID, $score, $connection);

            // Menghitung dan menyimpan Total Point
            calculateTotalPoint($sportNumber, $connection);
        }
    }
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

