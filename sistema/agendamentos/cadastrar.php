<?php
require_once "../config/conexao.php";
require_once "../includes/auth.php";

$erro = "";

$clientes = [];
$r = $conn->query("SELECT id_cliente, nome FROM clientes ORDER BY nome");
if ($r) {
    while ($row = $r->fetch_assoc()) {
        $clientes[] = $row;
    }
}

$veiculos = [];
$r = $conn->query("SELECT v.id_veiculo, v.placa, v.marca, v.modelo, v.id_cliente, c.nome as cliente_nome 
                   FROM veiculos v INNER JOIN clientes c ON v.id_cliente = c.id_cliente ORDER BY v.placa");
if ($r) {
    while ($row = $r->fetch_assoc()) {
        $veiculos[] = $row;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_cliente = intval($_POST["id_cliente"] ?? 0);
    $id_veiculo = intval($_POST["id_veiculo"] ?? 0);
    $data_agendamento = trim($_POST["data_agendamento"] ?? "");
    $descricao_servico = trim($_POST["descricao_servico"] ?? "");
    $status = $_POST["status"] ?? "Pendente";
    $id_usuario = $_SESSION["usuario_id"];

    if ($id_cliente <= 0 || $id_veiculo <= 0 || empty($data_agendamento) || empty($descricao_servico)) {
        $erro = "Cliente, veículo, data e serviço são obrigatórios.";
    } else {
        $check = $conn->prepare("SELECT id_veiculo FROM veiculos WHERE id_veiculo = ? AND id_cliente = ?");
        $check->bind_param("ii", $id_veiculo, $id_cliente);
        $check->execute();
        if ($check->get_result()->num_rows === 0) {
            $erro = "O veículo selecionado não pertence ao cliente.";
        } else {
            $stmt = $conn->prepare("INSERT INTO agendamentos (id_cliente, id_veiculo, id_usuario, data_agendamento, descricao_servico, status) 
                                    VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiisss", $id_cliente, $id_veiculo, $id_usuario, $data_agendamento, $descricao_servico, $status);
            if ($stmt->execute()) {
                header("Location: listar.php");
                exit;
            } else {
                $erro = "Erro ao cadastrar agendamento.";
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Novo Agendamento - Oficina Mecânica</title>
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
        <h1>Novo Agendamento</h1>
        <?php if ($erro): ?>
            <div class="alert error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <form method="post">
            <label>Cliente *</label>
            <select name="id_cliente" id="id_cliente" required>
                <option value="">Selecione o cliente</option>
                <?php foreach ($clientes as $c): ?>
                    <option value="<?= $c["id_cliente"] ?>"><?= htmlspecialchars($c["nome"]) ?></option>
                <?php endforeach; ?>
            </select>
            <label>Veículo *</label>
            <select name="id_veiculo" id="id_veiculo" required>
                <option value="">Selecione o veículo</option>
                <?php foreach ($veiculos as $v): ?>
                    <option value="<?= $v["id_veiculo"] ?>" data-cliente="<?= $v["id_cliente"] ?>">
                        <?= htmlspecialchars($v["placa"] . " - " . $v["marca"] . " " . $v["modelo"] . " (" . $v["cliente_nome"] . ")") ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label>Data e Hora *</label>
            <input type="datetime-local" name="data_agendamento" required>
            <label>Serviço *</label>
            <input name="descricao_servico" required placeholder="Ex: Troca de óleo">
            <label>Status</label>
            <select name="status">
                <option selected>Pendente</option>
                <option>Confirmado</option>
                <option>Concluido</option>
                <option>Cancelado</option>
            </select>
            <button type="submit">Salvar Agendamento</button>
            <a class="button secondary" href="listar.php">Cancelar</a>
        </form>
    </main>
</body>
</html>
