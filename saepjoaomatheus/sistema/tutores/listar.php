<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit;
}
require_once "../config/conexao.php";

$termo = trim($_GET["busca"] ?? "");
$erro = $_GET["erro"] ?? "";

if ($termo !== "") {
    $like = "%" . $termo . "%";
    $stmt = $conn->prepare("SELECT * FROM tutores WHERE nome LIKE ? OR email LIKE ? OR telefone LIKE ? ORDER BY nome");
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $resultado = $conn->query("SELECT * FROM tutores ORDER BY nome");
}
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Tutores - SAEP</title>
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
                <h1>Tutores</h1>
            
            </div>
            <a class="button" href="cadastrar.php">Novo Tutor</a>
        </div>

        <?php if ($erro === "nao_pode_excluir"): ?>
            <div class="alert error">Não é possível excluir este tutor porque ele possui pets cadastrados.</div>
        <?php endif; ?>

        <form method="get" class="search-box">
            <input type="text" name="busca" placeholder="Buscar por nome, e-mail ou telefone..." value="<?= htmlspecialchars($termo) ?>">
            <button type="submit">Buscar</button>
            <?php if ($termo): ?>
                <a class="button secondary" href="listar.php">Limpar</a>
            <?php endif; ?>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Telefone</th>
                        <th>E-mail</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado->num_rows === 0): ?>
                        <tr><td colspan="5">Nenhum tutor encontrado.</td></tr>
                    <?php else: ?>
                        <?php while ($t = $resultado->fetch_assoc()): ?>
                            <tr>
                                <td><?= $t["id"] ?></td>
                                <td><?= htmlspecialchars($t["nome"]) ?></td>
                                <td><?= htmlspecialchars($t["telefone"] ?? '') ?></td>
                                <td><?= htmlspecialchars($t["email"] ?? '') ?></td>
                                <td>
                                    <a href="editar.php?id=<?= $t["id"] ?>">Editar</a> |
                                    <a href="excluir.php?id=<?= $t["id"] ?>" onclick="return confirmarExclusao()">Excluir</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
    <script src="../js/script.js"></script>
</body>

</html>
