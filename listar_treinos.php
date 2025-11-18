<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit;
}
require 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];

$stmt = $mysqli->prepare("
    SELECT id, data_treino, tipo, duracao_min, exercicios, criado_em 
    FROM treinos 
    WHERE usuario_id = ? 
    ORDER BY data_treino DESC
");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Meus Treinos</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <h2>Meus Treinos</h2>
  <p>
    <a href="cadastro_treino.php">+ Novo treino</a> | 
    <a href="dashboard.php">Dashboard</a>
  </p>

  <?php if ($result->num_rows === 0): ?>
    <p>Nenhum treino cadastrado.</p>
  <?php else: ?>
    <table border="1" cellpadding="6">
      <thead>
        <tr>
          <th>Data</th>
          <th>Tipo</th>
          <th>Duração (min)</th>
          <th>Exercícios</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['data_treino']) ?></td>
          <td><?= htmlspecialchars($row['tipo']) ?></td>
          <td><?= htmlspecialchars($row['duracao_min']) ?></td>
          <td><?= nl2br(htmlspecialchars($row['exercicios'])) ?></td>
          <td>
            <a href="editar_treino.php?id=<?= $row['id'] ?>">Editar</a> |
            <a href="excluir_treino.php?id=<?= $row['id'] ?>" onclick="return confirm('Excluir esse treino?')">Excluir</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php endif; ?>

</body>
</html>

<?php
$stmt->close();