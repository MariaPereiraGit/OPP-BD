<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Produto</title>
    <!-- Bootstrap via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg p-4 rounded-4">
        <h2 class="text-center text-success mb-4">📦 Cadastro de Produto</h2>

        <form method="POST" action="controller_cadastro.php">
            <div class="mb-3">
                <label class="form-label">Código</label>
                <input type="text" name="codigo" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Produto</label>
                <input type="text" name="produto" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Data de Validade</label>
                <input type="text" name="data_validade" class="form-control" placeholder="dd/mm/aaaa" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Preço</label>
                <input type="number" step="0.01" name="preco" class="form-control" required>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-success btn-lg">💾 Salvar</button>
                <a href="menu.php" class="btn btn-secondary btn-lg">⬅ Voltar</a>
            </div>
        </form>

        <?php if(isset($msg)): ?>
            <div class="alert alert-info mt-3 text-center">
                <?= $msg ?>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
