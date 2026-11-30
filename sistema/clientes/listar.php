<?php
require_once "../config/conexao.php";
require_once "../includes/auth.php";

$busca = trim($_GET["busca"] ?? "");
$clientes = [];

if ($busca !== "") {
    $termo = "%" . $busca . "%";
    $stmt = $conn->prepare("SELECT id_cliente, nome, CAST(AES_DECRYPT(cpf, ?) AS CHAR) as cpf, telefone, email, endereco 
                            FROM clientes 
                            WHERE nome LIKE ? OR CAST(AES_DECRYPT(cpf, ?) AS CHAR) LIKE ? OR email LIKE ? OR telefone LIKE ?
                            ORDER BY nome");
    $stmt->bind_param("ssssss", $termo, $termo, $termo, $termo);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT id_cliente, nome, CAST(AES_DECRYPT(cpf) AS CHAR) as cpf, telefone, email, endereco 
                            FROM clientes ORDER BY nome");
}

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $clientes[] = $row;
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clientes - Oficina Mecânica</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header class="topbar">
        <strong>Oficina Mecânica</strong>
        <div>
            <?= htmlspecialchars($_SESSION["usuario_nome"]) ?> |
            <a href="../dashboard.php">Início</a> |
            <a href="../logout.php">Sair</a>
        </div>
    </header>
    <main class="container">
        <div class="page-title">
            <h1>Gerenciar Clientes</h1>
            <a class="button" href="cadastrar.php">Novo Cliente</a>
        </div>

        <form method="get" class="search-form">
            <input type="text" name="busca" placeholder="Buscar por nome, CPF, e-mail ou telefone..." value="<?= htmlspecialchars($busca) ?>">
            <button type="submit">Buscar</button>
            <?php if ($busca !== ""): ?>
                <a class="button secondary" href="listar.php">Limpar</a>
            <?php endif; ?>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Telefone</th>
                        <th>E-mail</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($clientes)): ?>
                        <tr><td colspan="6">Nenhum cliente encontrado.</td></tr>
                    <?php else: ?>
                        <?php foreach ($clientes as $c): ?>
                            <tr>
                                <td><?= $c["id_cliente"] ?></td>
                                <td><?= htmlspecialchars($c["nome"]) ?></td>
                                <td><?= htmlspecialchars($c["cpf"] ?? "") ?></td>
                                <td><?= htmlspecialchars($c["telefone"] ?? "") ?></td>
                                <td><?= htmlspecialchars($c["email"] ?? "") ?></td>
                                <td>
                                    <a href="editar.php?id=<?= $c["id_cliente"] ?>">Editar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="actions">
            <a class="button secondary" href="../dashboard.php">Voltar</a>
        </div>
    </main>
</body>
</html>