<?php
include('connection.php');
include('menu_secretaries.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $namajadual = $_POST['namatable'];
    $namafail = $_FILES['namafail']['name'];

    if (empty($namajadual) || empty($namafail)) {
        // Validasi jika ada data yang kosong
        echo "<script>alert('Nama tabel atau file tidak boleh kosong.'); window.history.back();</script>";
        exit();
    }

    $fail = fopen($namafail , "r");
    if (!$fail) {
        // Penanganan kesalahan jika gagal membuka file
       // echo "<script>alert('Gagal membuka file.'); window.history.back();</script>";
        exit();
    }

    $Berjaya = false; // Inisialisasi variabel

    while (!feof($fail)) {
        $medan = explode(",", fgets($fail));

        switch ($namajadual) {
            case "students":
                $sql = "INSERT INTO students (SportNumber, Name,ClassID, HouseID, Members) VALUES (?, ?, ?, ?,?)";
                break;
            case "Houses":
                $sql = "INSERT INTO houses (HouseID, HouseName, TotalPoints) VALUES (?, ?, ?)";
                break;
            case "Class":
                $sql = "INSERT INTO class (ClassID, Classname) VALUES (?, ?)";
                break;
            case "houseteachers":
                $sql = "INSERT INTO houseteachers (TeacherID, TeacherName, Password, HouseID) VALUES (?, ?, ?, ?)";
                break;
            case "judges":
                $sql = "INSERT INTO judges (JudgeID, JudgeName, Password) VALUES (?, ?, ?)";
                break;
            case "matches":
                $sql = "INSERT INTO matches (MatchID, MatchName) VALUES (?, ?)";
                break;
            case "presence":
                $sql = "INSERT INTO presence (PresenceID, SportNumber, MatchID, JudgeID, Score, Distance, Time, Category) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                break;
            case "secretaries":
                $sql = "INSERT INTO secretaries (SecretaryID, SecretaryName, Password) VALUES (?, ?, ?)";
                break;
            default:
                echo "<script>alert('Data table tidak wujud.'); window.history.back();</script>";
                exit(); // Keluar dari skrip jika nama tabel tidak valid
        }

        $stmt = $connection->prepare($sql);
        if (!$stmt) {
            // Penanganan kesalahan jika gagal mempersiapkan pernyataan
            echo "<script>alert('Gagal mempersiapkan pernyataan SQL.');; window.history.back();</script>";
            exit();
        }

        // Bind parameters untuk prepared statement
        $stmt->bind_param("ssss", $medan[0], $medan[1], $medan[2], $medan[3]);

        if ($stmt->execute()) {
            $Berjaya = true;
        } else {
            $Berjaya = false;
            break; // Keluar dari loop jika ada kesalahan
        }

        $stmt->close();
    }

    fclose($fail);

    if ($Berjaya) {
        echo "<script>alert('Berjaya import data.');; window.history.back();</script>";
    } else {
        echo "<script>alert('Tidak berjaya import data.');; window.history.back();</script>";
    }
}
?>
