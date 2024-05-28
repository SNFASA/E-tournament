<?php
    include('connection.php');

    // Periksa apakah semua input tersedia
    if(isset($_POST["TeacherID"], $_POST["TeacherName"], $_POST["HouseID"], $_POST["Password"])) {
        // Ambil nilai dari form
        $TeacherID = $_POST["TeacherID"];
        $TeacherName = $_POST["TeacherName"];
        $HouseID = $_POST["HouseID"];
        $Password = $_POST["Password"];

        // Periksa apakah nilai HouseID adalah angka
        if(is_numeric($HouseID)) {
            // Lakukan query SQL untuk menyisipkan data
            $sql = "INSERT INTO houseteachers (TeacherID, TeacherName, HouseID, Password) VALUES ('$TeacherID', '$TeacherName', '$HouseID', '$Password')";
            $result = mysqli_query($connection, $sql);
            
            // Periksa apakah query berhasil dijalankan
            if ($result) {
                // Jika berhasil, tampilkan pesan sukses
                echo "<script>alert('Successful signup')</script>";
            } else {
                // Jika gagal, tampilkan pesan error
                echo "Error: " . $sql . "<br>" . mysqli_error($connection);
            }
        } else {
            // Jika HouseID bukan angka, tampilkan pesan error
            echo "HouseID must be a number.";
        }
    } else {
        // Jika tidak semua input tersedia, tampilkan pesan error
        echo "All inputs must be filled in.";
    }
    
    // Redirect kembali ke halaman awal setelah proses selesai
    echo "<script>window.location='index.php'</script>";
?>
