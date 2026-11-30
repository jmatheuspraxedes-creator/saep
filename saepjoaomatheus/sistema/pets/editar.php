<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit;
}
require_once "../config/conexao.php";

$id = (int)($_GET["id"] ?? 0);
$erro = "";

$resultado = $conn->prepare("SELECT * FROM pets WHERE id = ?");
$resultado->bind_param("i", $id);
$resultado->execute();
$pet = $resultado->get_result()->fetch_assoc();

if (!$pet) {
    header("Location: listar.php");
    exit;
}

$tutores = $conn->query("SELECT id, nome FROM tutores ORDER BY nome");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $especie = trim($_POST["especie"] ?? "");
    $raca = trim($_POST["raca"] ?? "");
    $data_nascimento = $_POST["data_nascimento"] ?? null;
    $id_tutor = (int)($_POST["id_tutor"] ?? 0);

    if ($nome === "" || $especie === "" || $id_tutor === 0) {
        $erro = "Nome, espécie e tutor são obrigatórios.";
    } else {
        $stmt = $conn->prepare("UPDATE pets SET nome = ?, especie = ?, raca = ?, data_nascimento = ?, id_tutor = ? WHERE id = ?");
        $stmt->bind_param("ssssii", $nome, $especie, $raca, $data_nascimento, $id_tutor, $id);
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
    <title>Editar Pet - SAEP</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header class="topbar">
        <strong>SAEP</strong>
        <div><a href="../logout.php">Sair</a></div>
    </header>
    <main class="container form-container">
        <h1>Editar Pet</h1>
        <?php if ($erro): ?>
            <div class="alert error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <form method="post">
            <label>Nome do Pet</label>
            <input name="nome" value="<?= htmlspecialchars($pet["nome"]) ?>" required>

            <label>Espécie</label>
            <select name="especie" required>
                <option value="Cão" <?= $pet["especie"] === "Cão" ? "selected" : "" ?>>Cão</option>
                <option value="Gato" <?= $pet["especie"] === "Gato" ? "selected" : "" ?>>Gato</option>
                <option value="Ave" <?= $pet["especie"] === "Ave" ? "selected" : "" ?>>Ave</option>
                <option value="Outro" <?= $pet["especie"] === "Outro" ? "selected" : "" ?>>Outro</option>
            </select>

            <label>Raça</label>
            <input name="raca" value="<?= htmlspecialchars($pet["raca"] ?? '') ?>">

            <label>Data de Nascimento</label>
            <input type="date" name="data_nascimento" value="<?= $pet["data_nascimento"] ?>">

            <label>Tutor</label>
            <select name="id_tutor" required>
                <?php while ($t = $tutores->fetch_assoc()): ?>
                    <option value="<?= $t["id"] ?>" <?= $t["id"] == $pet["id_tutor"] ? "selected" : "" ?>>
                        <?= htmlspecialchars($t["nome"]) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <button>Salvar alterações</button>
            <a class="button secondary" href="listar.php">Cancelar</a>
        </form>
    </main>
</body>

</html>
