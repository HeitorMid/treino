<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit;
}
require 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo "ID inválido.";
    exit;
}

$stmt = $mysqli->prepare("DELETE FROM treinos WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $id, $usuario_id);

if ($stmt->execute()) {
    header("Location: listar_treinos.php");
    exit;
} else {
    echo "Erro: " . $mysqli->error;
}

$stmt->close();