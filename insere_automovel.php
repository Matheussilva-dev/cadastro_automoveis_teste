<?php
include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome      = $_POST["nome"];
    $placa     = $_POST["placa"];
    $chassi    = $_POST["chassi"];
    $montadora = $_POST["montadora"];

    $sql = "INSERT INTO automoveis (nome, placa, chassi, montadora)
            VALUES ('$nome', '$placa', '$chassi', $montadora)";

    if ($conn->query($sql)) {
        header("Location: index.php?status=ok");
    } else {
        header("Location: index.php?status=erro");
    }

    $conn->close();
    exit;

} else {
    echo "Acesso inválido.";
}
?>
