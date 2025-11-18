<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit;
}
require 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = intval($_GET['id'] ?? 0);

    if ($id <= 0) {
        echo "ID inválido.";
        exit;
    }

    $stmt = $mysqli->prepare("SELECT id, data_treino, tipo, duracao_min, exercicios FROM treinos WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $id, $usuario_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $treino = $res->fetch_assoc();

    if (!$treino) {
        echo "Treino não encontrado ou sem permissão.";
        exit;
    }

    $stmt->close();
}

elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = intval($_POST['id'] ?? 0);
    $data_treino = $_POST['data_treino'] ?? '';
    $tipo = trim($_POST['tipo'] ?? '');
    $duracao_min = intval($_POST['duracao_min'] ?? 0);
    $exercicios = trim($_POST['exercicios'] ?? '');

    if ($id <= 0 || $data_treino === '' || $tipo === '') {
        echo "Dados inválidos.";
        exit;
    }

    $stmt = $mysqli->prepare(
        "UPDATE treinos 
         SET data_treino = ?, tipo = ?, duracao_min = ?, exercicios = ? 
         WHERE id = ? AND usuario_id = ?"
    );

    $stmt->bind_param("siisii", $data_treino, $tipo, $duracao_min, $exercicios, $id, $usuario_id);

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
  <title>Editar Treino</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <h2>Editar Treino</h2>

  <form method="post" action="editar_treino.php">
    <input type="hidden" name="id" value="<?= htmlspecialchars($treino['id']) ?>">

    <label>Data do treino<br>
      <input type="date" name="data_treino" value="<?= htmlspecialchars($treino['data_treino']) ?>" required>
    </label><br>

    <label>Tipo<br>
      <input name="tipo" value="<?= htmlspecialchars($treino['tipo']) ?>" required>
    </label><br>

    <label>Duração (min)<br>
      <input name="duracao_min" type="number" min="0" value="<?= htmlspecialchars($treino['duracao_min']) ?>">
    </label><br>

    <label>Exercícios<br>
      <textarea name="exercicios"><?= htmlspecialchars($treino['exercicios']) ?></textarea>
    </label><br>

    <button type="submit">Salvar</button>
  </form>

  <p><a href="listar_treinos.php">Voltar</a></p>

</body>
</html>