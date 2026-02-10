<?php
$host    = "localhost";
$usuario = "root";
$senha   = "";
$banco   = "prova_pratica";

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>
