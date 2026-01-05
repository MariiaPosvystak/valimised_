<?php
require ('funktsioonid.php');
//päringud funktsioonide otsimiseks failus funktsioonid.php
if(isset($_REQUEST['lisa1punkt'])){
    lisapunkt($_REQUEST['lisa1punkt']);
    header("Location:".$_SERVER['PHP_SELF']);
    exit();
}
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

