<?php
include 'connection.php';

if(isset($_POST['submit'])) {
    // Terima nilai dari form
    $HouseID = $_POST['HouseID'];
    $category = $_POST['Category'];
    $ranking = $_POST['Ranking'];

    //determaned  awalan SportNumber berdasarkan HouseID
    $prefix = '';
    switch ($HouseID) {
        case 1:
            $prefix = 'N';
            break;
        case 2:
            $prefix = 'T';
            break;
        case 3:
            $prefix = 'D';
            break;
        case 4:
            $prefix = 'Z';
            break;
        default:
            // Jika HouseID tidak valid
            echo "HouseID tidak valid.";
            exit; 
    }

    // Dapatkan semua SportNumber yang sesuai dengan awalan yang diberikan
    $sql_sport_numbers = "SELECT SportNumber FROM students WHERE SportNumber LIKE '$prefix%'";
    $result_sport_numbers = $connection->query($sql_sport_numbers);

    if ($result_sport_numbers->num_rows > 0) {
        while($row_sport_number = $result_sport_numbers->fetch_assoc()) {
            $sportNumber = $row_sport_number['SportNumber'];

            // Dapatkan PresenceID yang sesuai dengan SportNumber dan Category
            $sql_presence_id = "SELECT PresenceID FROM presence WHERE SportNumber = '$sportNumber' AND Category = '$category' AND MatchID = '11'";
            $result_presence_id = $connection->query($sql_presence_id);

            if ($result_presence_id->num_rows > 0) {
                // Perbarui Ranking untuk setiap PresenceID yang sesuai
                while($row_presence = $result_presence_id->fetch_assoc()) {
                    $presenceID = $row_presence['PresenceID'];
                    $sql_update_ranking = "UPDATE presence SET Ranking = '$ranking' WHERE PresenceID = '$presenceID'";
                    if ($connection->query($sql_update_ranking) === TRUE) {
                       // echo "Ranking berhasil diperbarui.";
                    } else {
                        echo "Error: " . $sql_update_ranking . "<br>" . $connection->error;
                    }
                }
            } else {
                echo "Tidak ada data PresenceID yang sesuai dengan SportNumber dan Category yang diberikan.";
            }
        }
    } else {
        echo "SportNumber tidak ditemukan.";
    }
    header("Location: {$_SERVER['HTTP_REFERER']}");
    exit();
}
?>
