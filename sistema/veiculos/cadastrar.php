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
        $stmt = $conn->prepare("INSERT INTO veiculos (id_cliente, marca, modelo, ano, placa, cor) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ississ", $id_cliente, $marca, $modelo, $ano, $placa, $cor);
        if ($stmt->execute()) {
            header("Location: listar.php");
            exit;
        } else {
            $erro = "Erro ao cadastrar veículo. Verifique se a placa já existe.";
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Novo Veículo - Oficina Mecânica</title>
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
        <h1>Novo Veículo</h1>
        <?php if ($erro): ?>
            <div class="alert error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <form method="post">
            <label>Cliente *</label>
            <select name="id_cliente" required>
                <option value="">Selecione o cliente</option>
                <?php foreach ($clientes as $c): ?>
                    <option value="<?= $c["id_cliente"] ?>" <?= (isset($_POST["id_cliente"]) && $_POST["id_cliente"] == $c["id_cliente"]) ? "selected" : "" ?>>
                        <?= htmlspecialchars($c["nome"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label>Placa *</label>
            <input name="placa" required placeholder="ABC1234" value="<?= htmlspecialchars($_POST["placa"] ?? "") ?>">
            <label>Marca *</label>
            <input name="marca" required value="<?= htmlspecialchars($_POST["marca"] ?? "") ?>">
            <label>Modelo *</label>
            <input name="modelo" required value="<?= htmlspecialchars($_POST["modelo"] ?? "") ?>">
            <label>Ano *</label>
            <input type="number" name="ano" required min="1900" max="2030" value="<?= htmlspecialchars($_POST["ano"] ?? "") ?>">
            <label>Cor</label>
            <input name="cor" value="<?= htmlspecialchars($_POST["cor"] ?? "") ?>">
            <button type="submit">Salvar Veículo</button>
            <a class="button secondary" href="listar.php">Cancelar</a>
        </form>
    </main>
</body>
</html>
