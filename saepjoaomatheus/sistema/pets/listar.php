<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit;
}
require_once "../config/conexao.php";

$erro = $_GET["erro"] ?? "";

$resultado = $conn->query("
    SELECT p.*, t.nome AS tutor_nome 
    FROM pets p 
    INNER JOIN tutores t ON t.id = p.id_tutor 
    ORDER BY p.nome
");
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Pets - SAEP</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header class="topbar">
        <strong>SAEP</strong>
        <div>
            <a href="../dashboard.php">Dashboard</a> | 
            <a href="../logout.php">Sair</a>
        </div>
    </header>
    <main class="container">
        <div class="page-title">
            <div>
                <h1>Pets</h1>
            </div>
            <a class="button" href="cadastrar.php">Novo Pet</a>
        </div>

        <?php if ($erro === "nao_pode_excluir"): ?>
            <div class="alert error">Não é possível excluir este pet porque ele possui agendamentos cadastrados.</div>
        <?php endif; ?>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Espécie</th>
                        <th>Raça</th>
                        <th>Nascimento</th>
                        <th>Tutor</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($p = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?= $p["id"] ?></td>
                            <td><?= htmlspecialchars($p["nome"]) ?></td>
                            <td><?= htmlspecialchars($p["especie"]) ?></td>
                            <td><?= htmlspecialchars($p["raca"] ?? '') ?></td>
                            <td><?= $p["data_nascimento"] ? date("d/m/Y", strtotime($p["data_nascimento"])) : '-' ?></td>
                            <td><?= htmlspecialchars($p["tutor_nome"]) ?></td>
                            <td>
                                <a href="editar.php?id=<?= $p["id"] ?>">Editar</a> |
                                <a href="excluir.php?id=<?= $p["id"] ?>" onclick="return confirmarExclusao()">Excluir</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
    <script src="../js/script.js"></script>
</body>

</html>
