<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="form.css">
    <link rel="stylesheet" href="button.css">
    <link rel="stylesheet" href="menu.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <title>E-Tournament</title>
</head>
<body>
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
    <center>
        <div class="accordion">
            <div class="accordion-item">
             <div class="accordion-header">Section 1<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                    <p>This is the content of section 1.</p>
                </div>
            </div>
            <div class="accordion-item">
                <div class="accordion-header">Section 2<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                     <p>This is the content of section 2.</p>
                </div>
            </div>
            <div class="accordion-item">
                <div class="accordion-header">Section 3<i class="fas fa-chevron-down accordion-toggle-icon"></i></div>
                <div class="accordion-content">
                    <p>This is the content of section 3.</p>
                </div>
            </div>
        </div>
    </center>
<script>
  // JavaScript to handle accordion functionality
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
