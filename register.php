<?php
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.html');
    exit;
}

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($nome === '' || $email === '' || $senha === '') {
    echo "Preencha todos os campos. <a href='register.html'>Voltar</a>";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Email inválido. <a href='register.html'>Voltar</a>";
    exit;
}

$hash = password_hash($senha, PASSWORD_DEFAULT);

$stmt = $mysqli->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
if (!$stmt) {
    die("Erro no prepare: " . $mysqli->error);
}
$stmt->bind_param("sss", $nome, $email, $hash);

if ($stmt->execute()) {
    echo "Cadastrado com sucesso! <a href='login.html'>Entrar</a>";
} else {
    if ($mysqli->errno === 1062) {
        echo "Email já cadastrado. <a href='register.html'>Voltar</a>";
    } else {
        echo "Erro: " . $mysqli->error;
    }
}
$stmt->close();