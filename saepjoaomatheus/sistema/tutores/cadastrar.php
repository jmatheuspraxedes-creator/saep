<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit;
}
require_once "../config/conexao.php";

$erro = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $cpf = trim($_POST["cpf"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nome === "" || $cpf === "") {
        $erro = "Nome e CPF são obrigatórios.";
    } else {
        
        $stmt = $conn->prepare("INSERT INTO tutores (nome, cpf, telefone, email) VALUES (?, SHA2(?, 256), ?, ?)");
        $stmt->bind_param("ssss", $nome, $cpf, $telefone, $email);
        if ($stmt->execute()) {
            header("Location: listar.php");
            exit;
        } else {
            $erro = "Erro ao cadastrar. CPF pode já estar cadastrado.";
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Novo Tutor - SAEP</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header class="topbar">
        <strong>SAEP</strong>
        <div><a href="../logout.php">Sair</a></div>
    </header>
    <main class="container form-container">
        <h1>Novo Tutor</h1>
        <?php if ($erro): ?>
            <div class="alert error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <form method="post">
            <label>Nome</label>
            <input name="nome" required>

            <label>CPF</label>
            <input name="cpf" required placeholder="Somente números">

            <label>Telefone</label>
            <input name="telefone">

            <label>E-mail</label>
            <input type="email" name="email">

            <button>Salvar</button>
            <a class="button secondary" href="listar.php">Cancelar</a>
        </form>
    </main>
</body>

</html>
