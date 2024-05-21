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

$connection = connectDB(); // perlu menulis kode untuk fungsi connectDB 
try {
    // Ambil data dari tabel presence
    $stmt = $connection->query("SELECT * FROM presence");
    $presences = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Proses data presences
    foreach ($presences as $presence) {
        $presenceID = $presence['PresenceID'];
        $sportNumber = $presence['SportNumber'];
        $matchID = $presence['MatchID'];

        // Perhitungan Score berdasarkan peringkat untuk setiap MatchID
        switch ($matchID) {
            case 1:
                $score = 10; // Johan
                break;
            case 2:
                $score = 7; // Naib Johan
                break;
            case 3:
                $score = 5; // Ketiga
                break;
            case 4:
                $score = 3; // Keempat
                break;
            // tambahkan kasus lain jika ada
            default:
                $score = 0; // peringkat yang tidak ada di atas
                break;
        }

        // Menghitung dan menyimpan Score
        calculateScore($presenceID, $score, $connection);

        // Menghitung dan menyimpan Total Point
        calculateTotalPoint($sportNumber, $connection);
    }
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
