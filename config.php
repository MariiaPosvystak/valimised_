<?php
$servernimi='localhost';
$kasutajanimi='Mariia';
$parool='qwerty';
$andmebaasinimi='mariia';
$connect=new mysqli($servernimi, $kasutajanimi, $parool, $andmebaasinimi);
$connect->set_charset("utf8");

?>
