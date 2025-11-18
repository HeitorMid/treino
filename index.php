<?php
session_start();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Sistema de Treinos</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <header>
    <h1>Sistema de Treinos</h1>
    <nav>
      <?php if(isset($_SESSION['usuario_id'])): ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Sair (<?= htmlspecialchars($_SESSION['usuario_nome']) ?>)</a>
      <?php else: ?>
        <a href="login.html">Login</a>
        <a href="register.html">Registrar</a>
      <?php endif; ?>
    </nav>
  </header>

  <main>
    <h2>Bem-vindo!</h2>
    <p>Aqui você pode registrar os seus treinos.</p>

    <?php if (!isset($_SESSION['usuario_id'])): ?>
      <p>
        <a href="register.html">Crie uma conta</a> ou 
        <a href="login.html">faça login</a>.
      </p>
    <?php endif; ?>
  </main>

</body>
</html>