<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "conexao.php";

$sql = "SELECT codigo, nome FROM montadoras";
$resultado = $conn->query($sql);

if (!$resultado) {
    die("Erro no SELECT: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Automóveis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Cadastro de Automóveis</h4>
        </div>
        <div class="card-body">

            <?php if (isset($_GET['status'])): ?>
                <?php if ($_GET['status'] == 'ok'): ?>
                    <div class="alert alert-success">Automóvel cadastrado com sucesso!</div>
                <?php else: ?>
                    <div class="alert alert-danger">Erro ao cadastrar o automóvel.</div>
                <?php endif; ?>
            <?php endif; ?>

            <form method="POST" action="insere_automovel.php">

                <div class="mb-3">
                    <label class="form-label">Nome do carro:</label>
                    <input type="text" name="nome" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Placa:</label>
                    <input type="text" name="placa" class="form-control" maxlength="7" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Chassi:</label>
                    <input type="text" name="chassi" class="form-control" maxlength="17" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Montadora:</label>
                    <select name="montadora" class="form-select" required>
                        <option value="">Selecione</option>
                        <?php while ($m = $resultado->fetch_assoc()): ?>
                            <option value="<?php echo $m['codigo']; ?>">
                                <?php echo $m['nome']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100">Cadastrar</button>

            </form>
        </div>
    </div>
</div>

</body>
</html>
