<?php
require_once "../config/conexao.php";
require_once "../includes/auth.php";

$result = $conn->query("SELECT a.id_agendamento, a.data_agendamento, a.descricao_servico, a.status,
                               c.nome as cliente_nome, c.telefone as cliente_telefone,
                               v.placa, v.marca, v.modelo
                        FROM agendamentos a
                        INNER JOIN clientes c ON a.id_cliente = c.id_cliente
                        INNER JOIN veiculos v ON a.id_veiculo = v.id_veiculo
                        ORDER BY a.data_agendamento ASC");
$agendamentos = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $agendamentos[] = $row;
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Agendamentos - Oficina Mecânica</title>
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
            <h1>Gerenciar Agendamentos</h1>
            <a class="button" href="cadastrar.php">Novo Agendamento</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Data/Hora</th>
                        <th>Cliente</th>
                        <th>Telefone</th>
                        <th>Veículo</th>
                        <th>Serviço</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($agendamentos)): ?>
                        <tr><td colspan="7">Nenhum agendamento cadastrado.</td></tr>
                    <?php else: ?>
                        <?php foreach ($agendamentos as $a): ?>
                            <tr>
                                <td><?= date("d/m/Y H:i", strtotime($a["data_agendamento"])) ?></td>
                                <td><?= htmlspecialchars($a["cliente_nome"]) ?></td>
                                <td><?= htmlspecialchars($a["cliente_telefone"] ?? "") ?></td>
                                <td><?= htmlspecialchars($a["placa"] . " - " . $a["marca"] . " " . $a["modelo"]) ?></td>
                                <td><?= htmlspecialchars($a["descricao_servico"]) ?></td>
                                <td><?= htmlspecialchars($a["status"]) ?></td>
                                <td>
                                    <a href="editar.php?id=<?= $a["id_agendamento"] ?>">Atualizar Data</a>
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
