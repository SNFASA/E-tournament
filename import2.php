<?php
include('menu_secretaries.php');
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tournament</title>
    <link rel="stylesheet" href="test.css">
    <link rel="stylesheet" href="form.css">
    <link rel="stylesheet" href="button.css">
</head>
<body> 
    <div class="kandungan">
        <h3 class="panjang">IMPORT DATA</h3>
        <form class="panjang" action="import.php" method="post" enctype="multipart/form-data" class="import">
            <table>
                <tr>
                    <td>Jadual</td>
                    <td>
                        <select name="namatable">
                            <option value="students">Students</option>
                            <option value="houses">Sports House</option>
                            <option value="class">Class</option>
                            <option value="houseteachers">Sport House for Teacher</option>
                            <option value="judges">Judge</option>
                            <option value="matches">Sporting events</option>
                            <option value="presence">Participation</option>
                            <option value="secretaries">Secretaries</opt>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Nama Fail</td>
                    <td><input type="file" name="namafail" accept=".xlsx, .xls , .CSV"></td>
            </table>
            <button class="import" type="submit">Import</button>

        </form>
    </div>
</body>
