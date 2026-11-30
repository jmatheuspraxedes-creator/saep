<?php
require_once "../config/conexao.php";
require_once "../includes/auth.php";

$id = intval($_GET["id"] ?? 0);
$erro = "";

if ($id <= 0) {
    header("Location: listar.php");
    exit;
}

$clientes = [];
$r = $conn->query("SELECT id_cliente, nome FROM clientes ORDER BY nome");
if ($r) {
    while ($row = $r->fetch_assoc()) {
        $clientes[] = $row;
    }
}

$stmt = $conn->prepare("SELECT * FROM veiculos WHERE id_veiculo = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$veiculo = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$veiculo) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_cliente = intval($_POST["id_cliente"] ?? 0);
    $placa = strtoupper(trim($_POST["placa"] ?? ""));
    $marca = trim($_POST["marca"] ?? "");
    $modelo = trim($_POST["modelo"] ?? "");
    $ano = intval($_POST["ano"] ?? 0);
    $cor = trim($_POST["cor"] ?? "");

    if ($id_cliente <= 0 || empty($placa) || empty($marca) || empty($modelo) || $ano <= 0) {
        $erro = "Cliente, placa, marca, modelo e ano são obrigatórios.";
    } else {
        $stmt = $conn->prepare("UPDATE veiculos SET id_cliente = ?, marca = ?, modelo = ?, ano = ?, placa = ?, cor = ? WHERE id_veiculo = ?");
        $stmt->bind_param("ississi", $id_cliente, $marca, $modelo, $ano, $placa, $cor, $id);
        if ($stmt->execute()) {
            header("Location: listar.php");
            exit;
        } else {
            $erro = "Erro ao atualizar veículo.";
        }
        $stmt->close();
    }
    $veiculo["id_cliente"] = $id_cliente;
    $veiculo["placa"] = $placa;
    $veiculo["marca"] = $marca;
    $veiculo["modelo"] = $modelo;
    $veiculo["ano"] = $ano;
    $veiculo["cor"] = $cor;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Editar Veículo - Oficina Mecânica</title>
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
        <h1>Editar Veículo</h1>
        <?php if ($erro): ?>
            <div class="alert error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <form method="post">
            <label>Cliente *</label>
            <select name="id_cliente" required>
                <option value="">Selecione o cliente</option>
                <?php foreach ($clientes as $c): ?>
                    <option value="<?= $c["id_cliente"] ?>" <?= $veiculo["id_cliente"] == $c["id_cliente"] ? "selected" : "" ?>>
                        <?= htmlspecialchars($c["nome"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label>Placa *</label>
            <input name="placa" required value="<?= htmlspecialchars($veiculo["placa"]) ?>">
            <label>Marca *</label>
            <input name="marca" required value="<?= htmlspecialchars($veiculo["marca"]) ?>">
            <label>Modelo *</label>
            <input name="modelo" required value="<?= htmlspecialchars($veiculo["modelo"]) ?>">
            <label>Ano *</label>
            <input type="number" name="ano" required min="1900" max="2030" value="<?= htmlspecialchars($veiculo["ano"] ?? "") ?>">
            <label>Cor</label>
            <input name="cor" value="<?= htmlspecialchars($veiculo["cor"] ?? "") ?>">
            <button type="submit">Salvar Alterações</button>
            <a class="button secondary" href="listar.php">Cancelar</a>
        </form>
    </main>
</body>
</html>
