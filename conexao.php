<?php
$host='localhost';
$user='root';
$pass='';
$db='sistema_registro';
$conn=mysqli_connect($host,$user,$pass,$db);
if(!$conn){ die('Erro ao conectar ao BD'); }
?>