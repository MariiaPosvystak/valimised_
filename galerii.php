<?php
require("config.php");
global $connect;
if(isset($_REQUEST['lisa1punkt'])){
    $paring=$connect->prepare("Update valimised SET punktid=punktid+1 WHERE id=?");
    $paring->bind_param('i',$_REQUEST['lisa1punkt']);
    $paring->execute();
    header("Location:".$_SERVER['PHP_SELF']."?id="); //aadressiriba puhastab päring ja jääb faili nimi
    $connect->close();
}
if(isset($_REQUEST['minus1punkt'])){
    $paring=$connect->prepare("Update valimised SET punktid=punktid-1 WHERE id=?");
    $paring->bind_param('i',$_REQUEST['minus1punkt']);
    $paring->execute();
    header("Location:".$_SERVER['PHP_SELF']."?id=");
    $connect->close();
}
if(isset($_REQUEST['uue_komment_id'])){
    $paring=$connect->prepare("
Update valimised SET kommentaarid=concat(kommentaarid, ?) WHERE id=?");
    $komment2=$_REQUEST['uus_kommentaar']."\n";
    $paring->bind_param('si',$_REQUEST['uus_kommentaar'], $_REQUEST['uue_komment_id']);
    $paring->execute();
    header("Location:".$_SERVER['PHP_SELF']); //aadressiriba puhastab päring ja jääb faili nimi
}
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <title>Valimiste leht</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
<h1>Valimiste leht</h1>
<div id="menyy">
    <ul>
        <?php
        global $connect;
        $paring=$connect->prepare("Select Id, pilt from valimised");
        $paring->bind_result($id, $pilt);
        $paring->execute();

        while($paring->fetch()){
            echo "<li><a href='?id=$id'><img width='200px' src='$pilt' alt='pilt'></a></li>";
        }
        ?>
    </ul>
</div>
<div id="sisu">
    <?php
    global $connect;
    if(isset($_REQUEST['id'])){
        $paring=$connect->prepare("Select Id, president, pilt,lisamisaeg, kommentaarid, punktid from valimised where Id=?");
        $paring->bind_result($id,  $president, $pilt, $lisamisaeg, $kommentaarid, $punktid);
        $paring->bind_param("i", $_REQUEST['id']);
        $paring->execute();

        if($paring->fetch()){

            echo "<img width='200px' src='$pilt' alt='pilt'><br>";
            echo "<h2>".$president."</h2>";
            echo "<br><div>Punktid: ".htmlspecialchars($punktid);
            echo " <a href='?lisa1punkt=$id'> +1</a>";
            echo " <a href='?minus1punkt=$id'> -1</a><br>";
            echo "Lisamisaeg: ".htmlspecialchars($lisamisaeg)."<br>";
            echo "Kommentaarid: ".htmlspecialchars($kommentaarid)."</div>";
            echo "   
<form method='post' action=''>
<input type='hidden' name='uue_komment_id' value='$id'>
<label for='uus_kommentaar'></label>
<input type='text' name='uus_kommentaar' id='uus_kommentaar'>
<br><br>
<input type='submit' value='ok'>
</form></td>";
        }
    }
    ?>
</body>
</html>
