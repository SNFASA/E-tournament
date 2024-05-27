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
        <h3 class="panjang">EXPORT DATA</h3>
        <form class="panjang" action="export2.php" method="post" enctype="multipart/form-data" class="import">
            <table>
                <tr>
                    <td>Table</td>
                    <td>
                        <select name="namatable">
                            <option value="students">students</option>
                            <option value="houses">Sports House</option>
                            <option value="class">Class</option>
                            <option value="houseteachers">Sports House for Teacher</option>
                            <option value="judges">Judge</option>
                            <option value="matches">Sporting events</option>
                            <option value="presence">Participation</option>
                            <option value="secretaries">Secretaries</opt>
                        </select>
                    </td>
                </tr>
            </table>
            <button class="import" type="submit">Import</button>

        </form>
    </div>
</body>
