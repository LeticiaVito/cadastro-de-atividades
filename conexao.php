<?php
// conexao.php
$host = "localhost";
$user = "root";
$pass = "Senai@118";//informe a senha super secreta :)
$db   = "prova_02"; //ajuste aqui conforme o nome do seu banco criado no Workbench

$conn = new mysqli($host, $user, $pass, $db);

// Verifica se deu erro
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Força charset UTF-8 (importante para acentos)
$conn->set_charset("utf8");
?>