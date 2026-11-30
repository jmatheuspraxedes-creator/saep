<?php
require_once "../config/conexao.php";
require_once "../includes/auth.php";

$id = intval($_GET["id"] ?? 0);
$erro = "";


if ($id <= 0) {
    header("Location: listar.php");
    exit;
}

$stmt = $conn->prepare("SELECT id_cliente, nome, CAST(AES_DECRYPT(cpf, ?) AS CHAR) as cpf, telefone, email, endereco FROM clientes WHERE id_cliente = ?");
$stmt->bind_param("si", $id);
$stmt->execute();
$cliente = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$cliente) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $cpf = trim($_POST["cpf"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $endereco = trim($_POST["endereco"] ?? "");

    if (empty($nome) || empty($cpf)) {
        $erro = "Nome e CPF são obrigatórios.";
    } else {
        $stmt = $conn->prepare("UPDATE clientes SET nome = ?, cpf = AES_ENCRYPT(?, ?), telefone = ?, email = ?, endereco = ? WHERE id_cliente = ?");
        $stmt->bind_param("ssssssi", $nome, $cpf, $telefone, $email, $endereco, $id);
        if ($stmt->execute()) {
            header("Location: listar.php");
            exit;
        } else {
            $erro = "Erro ao atualizar cliente.";
        }
        $stmt->close();
    }
    $cliente["nome"] = $nome;
    $cliente["cpf"] = $cpf;
    $cliente["telefone"] = $telefone;
    $cliente["email"] = $email;
    $cliente["endereco"] = $endereco;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Editar Cliente - Oficina Mecânica</title>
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
        <h1>Editar Cliente</h1>
        <?php if ($erro): ?>
            <div class="alert error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <form method="post">
            <label>Nome *</label>
            <input name="nome" required value="<?= htmlspecialchars($cliente["nome"]) ?>">
            <label>CPF *</label>
            <input name="cpf" required value="<?= htmlspecialchars($cliente["cpf"] ?? "") ?>">
            <label>Telefone</label>
            <input name="telefone" value="<?= htmlspecialchars($cliente["telefone"] ?? "") ?>">
            <label>E-mail</label>
            <input type="email" name="email" value="<?= htmlspecialchars($cliente["email"] ?? "") ?>">
            <label>Endereço</label>
            <input name="endereco" value="<?= htmlspecialchars($cliente["endereco"] ?? "") ?>">
            <button type="submit">Salvar Alterações</button>
            <a class="button secondary" href="listar.php">Cancelar</a>
        </form>
    </main>
</body>
</html>
