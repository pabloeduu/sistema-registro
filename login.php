<?php session_start(); ?>
<!DOCTYPE html><html><head>
<meta charset='UTF-8'>
<link rel='stylesheet' href='assets/css/styles.css'>
<title>Login</title></head>
<body>
<div class='login-page'>
  <div class='login-card'>
    <h2>Login</h2>
    <form action='login_processa.php' method='POST'>
      <input class='input' type='text' name='usuario' placeholder='Usuário'>
      <input class='input' type='password' name='senha' placeholder='Senha'>
      <button class='btn btn-primary'>Entrar</button>
    </form>
  </div>
</div>
</body></html>