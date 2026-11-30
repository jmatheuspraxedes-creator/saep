<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit;
}
require_once "../config/conexao.php";

$tutores = $conn->query("SELECT id, nome FROM tutores ORDER BY nome");

$erro = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $especie = trim($_POST["especie"] ?? "");
    $raca = trim($_POST["raca"] ?? "");
    $data_nascimento = $_POST["data_nascimento"] ?? null;
    $id_tutor = (int)($_POST["id_tutor"] ?? 0);

    if ($nome === "" || $especie === "" || $id_tutor === 0) {
        $erro = "Nome, espécie e tutor são obrigatórios.";
    } else {
        $s = $conn->prepare("INSERT INTO pets (nome, especie, raca, data_nascimento, id_tutor) VALUES (?, ?, ?, ?, ?)");
        $s->bind_param("ssssi", $nome, $especie, $raca, $data_nascimento, $id_tutor);
        if ($s->execute()) {
            header("Location: listar.php");
            exit;
        } else {
            $erro = "Erro ao cadastrar pet.";
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Novo Pet - SAEP</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header class="topbar">
        <strong>SAEP</strong>
        <div><a href="../logout.php">Sair</a></div>
    </header>
    <main class="container form-container">
        <h1>Novo Pet</h1>
        <?php if ($erro): ?>
            <div class="alert error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <form method="post">
            <label>Nome do Pet</label>
            <input name="nome" required>

            <label>Espécie</label>
            <select name="especie" required>
                <option value="">Selecione</option>
                <option>Cão</option>
                <option>Gato</option>
                <option>Ave</option>
                <option>Outro</option>
            </select>

            <label>Raça</label>
            <input name="raca">

            <label>Data de Nascimento</label>
            <input type="date" name="data_nascimento">

            <label>Tutor *</label>
            <select name="id_tutor" required>
                <option value="">Selecione o tutor</option>
                <?php while ($t = $tutores->fetch_assoc()): ?>
                    <option value="<?= $t["id"] ?>"><?= htmlspecialchars($t["nome"]) ?></option>
                <?php endwhile; ?>
            </select>

            <button>Salvar</button>
            <a class="button secondary" href="listar.php">Cancelar</a>
        </form>
    </main>
</body>

</html>
