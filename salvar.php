<?php
include 'conexao.php';
$n=$_POST['nome'];
$e=$_POST['empresa'];
$c=$_POST['cargo'];
$r=$_POST['registro_ponto'];
mysqli_query($conn,"INSERT INTO profissional(nome,empresa,cargo,registro_ponto)
VALUES('$n','$e','$c','$r')");
header('Location: index.php');
?>