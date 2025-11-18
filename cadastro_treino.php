<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit;
}

require 'conexao.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_id = $_SESSION['usuario_id'];
    $data_treino = $_POST['data_treino'] ?? '';
    $tipo = trim($_POST['tipo'] ?? '');
    $duracao_min = intval($_POST['duracao_min'] ?? 0);
    $exercicios = trim($_POST['exercicios'] ?? '');

   
    if ($data_treino === '' || $tipo === '') {
        echo "Preencha data e tipo. <a href='cadastro_treino.php'>Voltar</a>";
        exit;
    }

  
    $stmt = $mysqli->prepare("
        INSERT INTO treinos (usuario_id, data_treino, tipo, duracao_min, exercicios)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->bind_param("issis", $usuario_id, $data_treino, $tipo, $duracao_min, $exercicios);

    if ($stmt->execute()) {
        header("Location: listar_treinos.php");
        exit;
    } else {
        echo "Erro: " . $mysqli->error;
    }

    $stmt->close();
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cadastrar Treino</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h2>Cadastrar Treino</h2>

  <form method="post" action="cadastro_treino.php">
    <label>Data do treino<br>
      <input type="date" name="data_treino" required>
    </label><br>

    <label>Tipo (ex: Peito / Costas / Perna)<br>
      <input name="tipo" required>
    </label><br>

    <label>Duração (min)<br>
      <input name="duracao_min" type="number" min="0">
    </label><br>

    <label>Exercícios<br>
      <textarea name="exercicios"></textarea>
    </label><br>

    <button type="submit">Salvar</button>
  </form>

  <p><a href="dashboard.php">Voltar</a></p>
</body>
</html>