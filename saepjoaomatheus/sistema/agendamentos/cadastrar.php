<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit;
}
require_once "../config/conexao.php";

$pets = $conn->query("
    SELECT p.id, p.nome, t.nome AS tutor_nome, t.id AS id_tutor
    FROM pets p
    INNER JOIN tutores t ON t.id = p.id_tutor
    ORDER BY p.nome
");

$erro = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data_agendamento = $_POST["data_agendamento"] ?? "";
    $motivo = trim($_POST["motivo"] ?? "");
    $observacoes = trim($_POST["observacoes"] ?? "");
    $status = $_POST["status"] ?? "Agendado";
    $id_pet = (int)($_POST["id_pet"] ?? 0);

    
    $stmt = $conn->prepare("SELECT id_tutor FROM pets WHERE id = ?");
    $stmt->bind_param("i", $id_pet);
    $stmt->execute();
    $pet = $stmt->get_result()->fetch_assoc();
    $id_tutor = $pet ? $pet["id_tutor"] : 0;

    if ($data_agendamento === "" || $id_pet === 0 || $id_tutor === 0) {
        $erro = "Data e Pet são obrigatórios.";
    } else {
        $stmt = $conn->prepare("INSERT INTO agendamentos (data_agendamento, motivo, observacoes, status, id_pet, id_tutor) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssii", $data_agendamento, $motivo, $observacoes, $status, $id_pet, $id_tutor);
        if ($stmt->execute()) {
            header("Location: listar.php");
            exit;
        } else {
            $erro = "Erro ao cadastrar agendamento.";
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Novo Agendamento - SAEP</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header class="topbar">
        <strong>SAEP</strong>
        <div><a href="../logout.php">Sair</a></div>
    </header>
    <main class="container form-container">
        <h1>Novo Agendamento</h1>
        <?php if ($erro): ?>
            <div class="alert error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <form method="post">
            <label>Data e Hora</label>
            <input type="datetime-local" name="data_agendamento" required>

            <label>Pet</label>
            <select name="id_pet" required>
                <option value="">Selecione o pet</option>
                <?php while ($p = $pets->fetch_assoc()): ?>
                    <option value="<?= $p["id"] ?>">
                        <?= htmlspecialchars($p["nome"] . " (Tutor: " . $p["tutor_nome"] . ")") ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Motivo</label>
            <input name="motivo">

            <label>Observações</label>
            <textarea name="observacoes" rows="3"></textarea>

            <label>Status</label>
            <select name="status">
                <option selected>Agendado</option>
                <option>Confirmado</option>
                <option>Realizado</option>
                <option>Cancelado</option>
            </select>

            <button>Salvar</button>
            <a class="button secondary" href="listar.php">Cancelar</a>
        </form>
    </main>
</body>

</html>
