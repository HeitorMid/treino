<?php
$mysqli = new mysqli("localhost", "root", "", "treinos_app");

if ($mysqli->connect_errno) {
    echo "Erro ao conectar: " . $mysqli->connect_error;
    exit;
}
?>