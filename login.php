<?php
session_start();
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($email === '' || $senha === '') {
    echo "Preencha todos os campos. <a href='login.html'>Voltar</a>";
    exit;
}

$stmt = $mysqli->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
if (!$stmt) {
    echo "Erro no prepare: " . $mysqli->error;
    exit;
}

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
if ($result && $result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $id = $row['id'];
    $nome = $row['nome'];
    $hash = $row['senha'];

    if (password_verify($senha, $hash)) {

        $_SESSION['usuario_id'] = $id;
        $_SESSION['usuario_nome'] = $nome;
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Senha incorreta. <a href='login.html'>Voltar</a>";
        exit;
    }

} else {
    echo "Usuário não encontrado. <a href='register.html'>Registrar</a>";
    exit;
}

$stmt->close();