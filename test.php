<link rel="stylesheet" href="form.css">
<?php
         // Sambung ke pangkalan data
         include 'connection.php';
         include 'menu_teacher1.php';
    ?>
<div class="kandungan">
        <h3 class="panjang">Tambah Pelajar</h3>
        <form class="panjang" action="matches2.php" method="POST">
            <input type="hidden" name="MatchID" value="1"> <!-- Ini adalah field tersembunyi yang akan tetap mengirimkan MatchID = 1 -->
            <table>
                <tr>
                    <td>
                        <select name="SportNumber">
                            <?php
                                $sql = "SELECT * FROM students WHERE SportNumber LIKE 'N%' AND Members = 'ATHLETIC' || 'athletic' || 'Olahragawan'";
                                $result = mysqli_query($connection, $sql);
                                while ($students = mysqli_fetch_array($result)) {
                                    $sportNumber = $students['SportNumber'];
                                    // Ambil nama siswa dari tabel 'students' berdasarkan 'SportNumber'
                                    $query = "SELECT Name FROM students WHERE SportNumber = '$sportNumber'";
                                    $studentResult = mysqli_query($connection, $query); 
                                    $student = mysqli_fetch_assoc($studentResult);
                                    // Menampilkan nama siswa dalam dropdown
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