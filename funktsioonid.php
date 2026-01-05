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
    global $tekst;
    global $seisund;
    global $tekstLehel;
    $paring=$connect->prepare("Select id, president, pilt, punktid, lisamisaeg, kommentaarid  from valimised where avalik=1 or avalik=0");
    $paring->bind_result($id,$president, $pilt, $punktid, $lisamisaeg, $kommentaarid, $avalik);
    $paring->execute();
    while($paring->fetch()){
        echo "<tr>";
        echo "<td>{$president}</td>";
        echo "<td>{$punktid}</td>";
        echo "<td><a href='?lisa1punkt={$id}'> +1 punkt</a></td>";
        echo "<td><a href='?minus1punkt={$id}'> -1 punkt</a></td>";
        $tekst="Näita";
        $seisund="naita";
        $tekstLehel="Peidetud";
        if($avalik==1){
            $tekstLehel='Näidatud';
            $seisund='peida';
            $tekst='Peida';
        }
        echo "<td><a href='?minus1punkt={$id}'> -1 punkt</a></td>";
        echo "<td><a href='?kustuta={$id}'> kustuta</a></td>";
        echo "<td>{$kommentaarid}</td>";
        echo "<td>
<form method='post' action=''>
<input type='hidden' name='uue_komment_id' value='{$id}'>
<label for='uus_kommentaar'></label>
<input type='text' name='uus_kommentaar' id='uus_kommentaar'>
<br><br>
<input type='submit' value='ok'>
</form></td>";
        echo "</tr>";
    }
}
function naita_peidaTabel() {
    global $connect;
    $paring=$connect->prepare("Select id, president, pilt, punktid, lisamisaeg, kommentaarid  from valimised where avalik=1");
    $paring->bind_result($id,$president, $pilt, $punktid, $lisamisaeg, $kommentaarid);
    $paring->execute();
    while($paring->fetch()){
        echo "<tr>";
        echo "<td>{$president}</td>";
        echo "<td>{$punktid}</td>";
        echo "<td><a href='?lisa1punkt={$id}'> +1 punkt</a></td>";
        $tekst="Näita";
        $seisund="naita";
        $tekstLehel="Peidetud";
        if($avalik==1){
            $tekstLehel='Näidatud';
            $seisund='peida';
            $tekst='Peida';
        }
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
//Lisa kommentaar
function LisaKommentaar($id){
    global $connect;
    $paring=$connect->prepare("
Update valimised SET kommentaarid=concat(kommentaarid, ?) WHERE id=?");
    $paring->bind_param('i',$id);
    $paring->execute();
    $connect->close();
}
//Näitamine
function naita($id)
{
    global $connect;
    $paring=$connect->prepare("Update valimised SET avalik=1 WHERE id=?");
    $paring->bind_param('i',$id);
    $paring->execute();
}
//Peida
function peida($id){
    global $connect;
    $paring=$connect->prepare("Update valimised SET avalik=0 WHERE id=?");
    $paring->bind_param('i',$id);
    $paring->execute();
}