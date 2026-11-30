<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit;
}
require_once "../config/conexao.php";

$id = (int)($_GET["id"] ?? 0);
$erro = "";

$stmt = $conn->prepare("
    SELECT a.*, p.nome AS pet_nome, t.nome AS tutor_nome
    FROM agendamentos a
    INNER JOIN pets p ON p.id = a.id_pet
    INNER JOIN tutores t ON t.id = a.id_tutor
    WHERE a.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$ag = $stmt->get_result()->fetch_assoc();

if (!$ag) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data_agendamento = $_POST["data_agendamento"] ?? "";
    $status = $_POST["status"] ?? $ag["status"];

    if ($data_agendamento === "") {
        $erro = "Data é obrigatória.";
    } else {
        $stmt = $conn->prepare("UPDATE agendamentos SET data_agendamento = ?, status = ? WHERE id = ?");
        $stmt->bind_param("ssi", $data_agendamento, $status, $id);
        if ($stmt->execute()) {
            header("Location: listar.php");
            exit;
        } else {
            $erro = "Erro ao atualizar.";
        }
    }
}


$data_formatada = date("Y-m-d\TH:i", strtotime($ag["data_agendamento"]));
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Editar Agendamento - SAEP</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header class="topbar">
        <strong>SAEP</strong>
        <div><a href="../logout.php">Sair</a></div>
    </header>
    <main class="container form-container">
        <h1>Editar Agendamento</h1>
        <p>
            <strong>Pet:</strong> <?= htmlspecialchars($ag["pet_nome"]) ?> <br>
            <strong>Tutor:</strong> <?= htmlspecialchars($ag["tutor_nome"]) ?>
        </p>

        <?php if ($erro): ?>
            <div class="alert error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <label>Data e Hora do Agendamento</label>
            <input type="datetime-local" name="data_agendamento" value="<?= $data_formatada ?>" required>

            <label>Status</label>
            <select name="status">
                <option <?= $ag["status"] === "Agendado" ? "selected" : "" ?>>Agendado</option>
                <option <?= $ag["status"] === "Confirmado" ? "selected" : "" ?>>Confirmado</option>
                <option <?= $ag["status"] === "Realizado" ? "selected" : "" ?>>Realizado</option>
                <option <?= $ag["status"] === "Cancelado" ? "selected" : "" ?>>Cancelado</option>
            </select>

            <button>Salvar alterações</button>
            <a class="button secondary" href="listar.php">Cancelar</a>
        </form>
    </main>
</body>

</html>
