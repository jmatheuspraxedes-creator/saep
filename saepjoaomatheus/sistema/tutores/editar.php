<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit;
}
require_once "../config/conexao.php";

$id = (int)($_GET["id"] ?? 0);
$erro = "";

$stmt = $conn->prepare("SELECT * FROM tutores WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$tutor = $stmt->get_result()->fetch_assoc();

if (!$tutor) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nome === "") {
        $erro = "Nome é obrigatório.";
    } else {
        $stmt = $conn->prepare("UPDATE tutores SET nome = ?, telefone = ?, email = ? WHERE id = ?");
        $stmt->bind_param("sssi", $nome, $telefone, $email, $id);
        if ($stmt->execute()) {
            header("Location: listar.php");
            exit;
        } else {
            $erro = "Erro ao atualizar.";
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Editar Tutor - SAEP</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header class="topbar">
        <strong>SAEP</strong>
        <div><a href="../logout.php">Sair</a></div>
    </header>
    <main class="container form-container">
        <h1>Editar Tutor</h1>
        <?php if ($erro): ?>
            <div class="alert error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <form method="post">
            <label>Nome</label>
            <input name="nome" value="<?= htmlspecialchars($tutor["nome"]) ?>" required>

            <label>Telefone</label>
            <input name="telefone" value="<?= htmlspecialchars($tutor["telefone"] ?? '') ?>">

            <label>E-mail</label>
            <input type="email" name="email" value="<?= htmlspecialchars($tutor["email"] ?? '') ?>">

            <p><small>O CPF não pode ser alterado (protegido pela LGPD).</small></p>

            <button>Salvar alterações</button>
            <a class="button secondary" href="listar.php">Cancelar</a>
        </form>
    </main>
</body>

</html>
