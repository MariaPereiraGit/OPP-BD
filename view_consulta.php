<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Produtos</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg p-4 rounded-4">
        <h2 class="text-center text-primary mb-4">📋 Produtos Cadastrados</h2>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Código</th>
                        <th>Produto</th>
                        <th>Validade</th>
                        <th>Preço (R$)</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if(isset($lista) && count($lista) > 0){
                    foreach($lista as $p){
                        echo "<tr>
                                <td>{$p['codigo']}</td>
                                <td>{$p['produto']}</td>
                                <td>{$p['data_validade']}</td>
                                <td>" . number_format($p['preco'], 2, ',', '.') . "</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' class='text-center text-muted'>Nenhum produto cadastrado.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>

        <div class="text-center mt-3">
            <a href="menu.php" class="btn btn-secondary btn-lg">⬅ Voltar ao Menu</a>
        </div>
    </div>
</div>

</body>
</html>
