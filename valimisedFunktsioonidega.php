<?php
require ('funktsioonid.php');
//kustuta
if(isset($_REQUEST['kustuta'])){
    kustutaPresident($_REQUEST['kustuta']);
    header("Location:".$_SERVER['PHP_SELF']);
    exit();
}
//päringud funktsioonide otsimiseks failus funktsioonid.php
if(isset($_REQUEST['lisa1punkt'])){
    lisapunkt($_REQUEST['lisa1punkt']);
    header("Location:".$_SERVER['PHP_SELF']);
    exit();
}
if(isset($_REQUEST['minus1punkt'])){
    minuspunkt($_REQUEST['minus1punkt']);
    header("Location:".$_SERVER['PHP_SELF']);
    exit();
}
//päring  lisapresident funktsiooni otsimiseks
if(isset($_REQUEST['presidentiNimi']) && !empty($_REQUEST['presidentiNimi'])){
    lisapresident($_REQUEST['presidentiNimi'], $_REQUEST['pilt'], $_REQUEST['punktid']);
    header("Location:".$_SERVER['PHP_SELF']);
    exit();
}
if(isset($_REQUEST['uue_komment_id'])){
    lisapresident($_REQUEST['uue_komment_id']);
    header("Location:".$_SERVER['PHP_SELF']);
    exit();
}
if(isset($_REQUEST['naita'])){
    lisapresident($_REQUEST['naita']));
    header("Location:".$_SERVER['PHP_SELF']);
    exit();
}
if(isset($_REQUEST['peida'])){
    lisapresident($_REQUEST['peida']));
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
        <th>-1 punkt</th>
        <th>Haldus </th>
        <th>Staatus</th>
        <th>Kommentaarid</th>
        <th>Kustuta</th>
    </tr>
    <?php
    naitaTabel();
    ?>
</table>
<table>
    <tr>
        <th>Nimi</th>
        <th>Punktid</th>
        <th>+1 punkt</th>
        <th>Staatus</th>
    </tr>
    <?php
    naita_peidaTabel();
    ?>
</table>
<h2>Lisa oma presidendi</h2>
<form action="?" method="post">
    <label for="presidentiNimi">President nimi: </label>
    <input type="text" name="presidentiNimi" id="presidentiNimi">
    <br><br>
    <label for="pilt">President pilt: </label>
    <textarea name="pilt" id="pilt"></textarea>
    <br><br>
    <label for="punktid">Punktid: </label>
    <input type="number" id="punktid">
    <input type="submit" value="Lisa">
</form>
</body>
</html>

