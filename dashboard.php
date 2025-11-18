<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard - Treinos</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <div class="dashboard-container">
    <h1 class="dash-title">Bem-vindo, <?=htmlspecialchars($_SESSION['usuario_nome'])?>!</h1>

    <div class="dash-card">
      <h2>Sistema de Treinos</h2>
      <p>Gerencie seus treinos de forma rápida e simples.</p>

      <div class="dash-buttons">
        <a class="btn primary" href="cadastro_treino.php">Cadastrar Treino</a>
        <a class="btn secondary" href="listar_treinos.php">Meus Treinos</a>
        <a class="btn danger" href="logout.php">Sair</a>
      </div>
    </div>
  </div>

</body>
</html>