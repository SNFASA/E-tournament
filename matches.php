<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="form.css">
    <link rel="stylesheet" href="button.css">
    <link rel="stylesheet" href="menu.css">
    <title>E-Tournament</title>
</head>
<body>
    <?php
         // Sambung ke pangkalan data
         include 'connection.php';
         include 'menu_teacher1.php';
    ?>
    <div class="kandungan">
        <h3 class="panjang">Tambah / Kemaskini Pelajar</h3>
        <form class="panjang" action="matches2.php" method="POST">
            <table>
                <tr>
                    <td>
                        <select name="SportNumber">
                            <?php
                                $sql = "SELECT * FROM students WHERE SportNumber LIKE 'N%' AND  MEMBERS = 'ATHLETIC' || 'athletic' || 'Olahragawan'";
                                $result = mysqli_query($connection, $sql);
                                while ($students = mysqli_fetch_array($result)) {
                                    $selected = ($students['SportNumber'] == $student_data['SportNumber']) ? 'selected' : '';
                                    echo "<option value='$students[SportNumber]' $selected>$students[Name]</option>";
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>
                        <select name="ClassID">
                            <?php
                                $sql = "SELECT * FROM class";
                                $result = mysqli_query($connection, $sql);
                                while ($class = mysqli_fetch_array($result)) {
                                    $selected = ($class['ClassID'] == $student_data['ClassID']) ? 'selected' : '';
                                    echo "<option value='$class[ClassID]' $selected>$class[Classname]</option>";
                                }
                            ?>
                        </select>
                    </td>
                </tr>
            </table>
        </form>
</body>
</html>