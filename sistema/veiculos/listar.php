<?php
require_once "../config/conexao.php";
require_once "../includes/auth.php";

$result = $conn->query("SELECT v.id_veiculo, v.placa, v.marca, v.modelo, v.ano, v.cor, c.nome as cliente_nome, c.id_cliente
                        FROM veiculos v
                        INNER JOIN clientes c ON v.id_cliente = c.id_cliente
                        ORDER BY v.placa");
$veiculos = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $veiculos[] = $row;
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Veículos - Oficina Mecânica</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header class="topbar">
        <strong>Oficina Mecânica</strong>
        <div>
            <?= htmlspecialchars($_SESSION["usuario_nome"]) ?> |
            <a href="../dashboard.php">Início</a> |
            <a href="../logout.php">Sair</a>
        </div>
    </header>
    <main class="container">
        <div class="page-title">
            <h1>Gerenciar Veículos</h1>
            <a class="button" href="cadastrar.php">Novo Veículo</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Placa</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Ano</th>
                        <th>Cor</th>
                        <th>Cliente</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($veiculos)): ?>
                        <tr><td colspan="8">Nenhum veículo cadastrado.</td></tr>
                    <?php else: ?>
                        <?php foreach ($veiculos as $v): ?>
                            <tr>
                                <td><?= $v["id_veiculo"] ?></td>
                                <td><?= htmlspecialchars($v["placa"]) ?></td>
                                <td><?= htmlspecialchars($v["marca"]) ?></td>
                                <td><?= htmlspecialchars($v["modelo"]) ?></td>
                                <td><?= htmlspecialchars($v["ano"] ?? "") ?></td>
                                <td><?= htmlspecialchars($v["cor"] ?? "") ?></td>
                                <td><?= htmlspecialchars($v["cliente_nome"]) ?></td>
                                <td>
                                    <a href="editar.php?id=<?= $v["id_veiculo"] ?>">Editar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="actions">
            <a class="button secondary" href="../dashboard.php">Voltar</a>
        </div>
    </main>
</body>
</html>
