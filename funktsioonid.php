<?php
require ("config.php");
global $connect;

//+1 punkt
function lisapunkt($id) {
    global $connect;
    $paring=$connect->prepare("Update valimised SET punktid=punktid+1 WHERE id=?");
    $paring->bind_param('i',$id);
    $paring->execute(); //aadressiriba puhastab päring ja jääb faili nimi
    $connect->close();
}
function minuspunkt($id) {
    global $connect;
    $paring=$connect->prepare("Update valimised SET punktid=punktid-1 WHERE id=?");
    $paring->bind_param('i',$id);
    $paring->execute();
    $connect->close();
}
function naitaTabel() {
    global $connect;
    $paring=$connect->prepare("Select id, president, pilt, punktid, lisamisaeg, kommentaarid  from valimised where avalik=1 or avalik=0");
    $paring->bind_result($id,$president, $pilt, $punktid, $lisamisaeg, $kommentaarid);
    $paring->execute();
    while($paring->fetch()){
        echo "<tr>";
        echo "<td>{$president}</td>";
        echo "<td>{$punktid}</td>";
        echo "<td><a href='?lisa1punkt={$id}'> +1 punkt</a></td>";
        echo "<td><a href='?minus1punkt={$id}'> -1 punkt</a></td>";
        echo "<td><a href='?kustuta={$id}'> kustuta</a></td>";
        echo "</tr>";
    }
}
//Uue presidenti lisamine INSERT
function lisapresident($presidentNimi, $pilt, $punktid) {
    global $connect;
    $paring=$connect->prepare("INSERT INTO valimised(president, pilt, punktid, lisamisaeg)
    VALUES(?,?,?,NOW()) ");
    $paring->bind_param('ssi',$presidentNimi, $pilt, $punktid);
    $paring->execute();
    $connect->close();
}
//Kustutamine
function kustutaPresident($id) {
    global $connect;
    $paring=$connect->prepare("Delete from valimised where id=?");
    $paring->bind_param('i',$id);
    $paring->execute();
    $connect->close();
}