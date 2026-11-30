<?php
require_once "../config/conexao.php";
require_once "../includes/auth.php";

$id = intval($_GET["id"] ?? 0);
$erro = "";

if ($id <= 0) {
    header("Location: listar.php");
    exit;
}

$stmt = $conn->prepare("SELECT a.*, c.nome as cliente_nome, v.placa, v.marca, v.modelo
                        FROM agendamentos a
                        INNER JOIN clientes c ON a.id_cliente = c.id_cliente
                        INNER JOIN veiculos v ON a.id_veiculo = v.id_veiculo
                        WHERE a.id_agendamento = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$agendamento = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$agendamento) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data_agendamento = trim($_POST["data_agendamento"] ?? "");
    $status = $_POST["status"] ?? $agendamento["status"];
    $descricao_servico = trim($_POST["descricao_servico"] ?? $agendamento["descricao_servico"]);

    if (empty($data_agendamento)) {
        $erro = "A data do agendamento é obrigatória.";
    } else {
        $stmt = $conn->prepare("UPDATE agendamentos SET data_agendamento = ?, status = ?, descricao_servico = ? WHERE id_agendamento = ?");
        $stmt->bind_param("sssi", $data_agendamento, $status, $descricao_servico, $id);
        if ($stmt->execute()) {
            header("Location: listar.php");
            exit;
        } else {
            $erro = "Erro ao atualizar agendamento.";
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Atualizar Agendamento - Oficina Mecânica</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header class="topbar">
        <strong>Oficina Mecânica</strong>
        <div>
            <?= htmlspecialchars($_SESSION["usuario_nome"]) ?> |
            <a href="../logout.php">Sair</a>
        </div>
    </header>
    <main class="container form-container">
        <h1>Atualizar Agendamento</h1>
        <?php if ($erro): ?>
            <div class="alert error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        
        <p><strong>Cliente:</strong> <?= htmlspecialchars($agendamento["cliente_nome"]) ?></p>
        <p><strong>Veículo:</strong> <?= htmlspecialchars($agendamento["placa"] . " - " . $agendamento["marca"] . " " . $agendamento["modelo"]) ?></p>
        
        <form method="post">
            <label>Data e Hora *</label>
            <input type="datetime-local" name="data_agendamento" required 
                   value="<?= date("Y-m-d\TH:i", strtotime($agendamento["data_agendamento"])) ?>">
            <label>Serviço</label>
            <input name="descricao_servico" value="<?= htmlspecialchars($agendamento["descricao_servico"]) ?>">
            <label>Status</label>
            <select name="status">
                <?php
                $statusList = ["Pendente", "Confirmado", "Concluido", "Cancelado"];
                foreach ($statusList as $s) {
                    $sel = ($agendamento["status"] === $s) ? "selected" : "";
                    echo "<option $sel>$s</option>";
                }
                ?>
            </select>
            <button type="submit">Salvar Alterações</button>
            <a class="button secondary" href="listar.php">Cancelar</a>
        </form>
    </main>
</body>
</html>
