<?php
require ('funktsioonid.php');
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <title>Valimiste leht</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
<h1>Tabel Valimised kirjutatud funktsioonide abil</h1>
<table>
    <tr>
        <th>Nimi</th>
        <th>Punktid</th>
        <th>+1 punkt</th>
    </tr>
    <?php
    naitaTabel();
    ?>
</table>
</body>
</html>

