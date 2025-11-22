<?php
session_start();
include 'conexao.php';

$u=$_POST['usuario'];
$s=md5($_POST['senha']);

$sql=mysqli_query($conn,"SELECT * FROM usuarios WHERE usuario='$u' AND senha='$s'");
if(mysqli_num_rows($sql)>0){
  $_SESSION['logado']=true;
  header('Location: index.php');
}else{
  echo 'Login inválido';
}
?>