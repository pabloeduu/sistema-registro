<?php
session_start();
if(!isset($_SESSION['logado'])){ header('Location: login.php'); exit; }
include 'conexao.php';
?>
<!DOCTYPE html><html><head>
<meta charset='UTF-8'>
<link rel='stylesheet' href='assets/css/styles.css'>
<title>Sistema</title>
</head><body>
<div class='app-container'>
<div class='main-card'>
<div class='topbar'>
 <h2>Sistema de Registro</h2>
 <a href='logout.php' class='btn-logout'>Sair</a>
</div>

<div class='form-card'>
<form action='salvar.php' method='POST'>
 <input class='input' name='nome' placeholder='Nome'>
 <input class='input' name='empresa' placeholder='Empresa'>
 <input class='input' name='cargo' placeholder='Cargo'>
 <input class='input' name='registro_ponto' placeholder='Registro'>
 <button class='btn btn-primary'>Salvar</button>
</form>
</div>

<div class='table-wrap'>
<table class='styled'>
<thead><tr><th>Nome</th><th>Empresa</th><th>Cargo</th><th>Registro</th><th>Ação</th></tr></thead>
<tbody>
<?php
$sql=mysqli_query($conn,"SELECT * FROM profissional");
while($d=mysqli_fetch_assoc($sql)){
  echo "<tr>
        <td>{$d['nome']}</td>
        <td>{$d['empresa']}</td>
        <td>{$d['cargo']}</td>
        <td>{$d['registro_ponto']}</td>
        <td><a class='btn btn-ghost' href='excluir.php?id={$d['id']}'>Excluir</a></td>
        </tr>";
}
?>
</tbody></table></div>
</div></div>
</body></html>