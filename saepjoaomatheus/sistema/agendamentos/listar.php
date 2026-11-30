<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit;
}
require_once "../config/conexao.php";

$resultado = $conn->query("
    SELECT 
        a.*,
        t.nome AS tutor_nome,
        p.nome AS pet_nome,
        p.especie,
        p.raca
    FROM agendamentos a
    INNER JOIN tutores t ON t.id = a.id_tutor
    INNER JOIN pets p ON p.id = a.id_pet
    ORDER BY a.data_agendamento ASC
");
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Agendamentos - SAEP</title>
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
                <h1>Agendamentos</h1>
                
            </div>
            <a class="button" href="cadastrar.php">Novo Agendamento</a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Data/Hora</th>
                        <th>Pet</th>
                        <th>Espécie/Raça</th>
                        <th>Tutor</th>
                        <th>Motivo</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($a = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?= date("d/m/Y H:i", strtotime($a["data_agendamento"])) ?></td>
                            <td><?= htmlspecialchars($a["pet_nome"]) ?></td>
                            <td><?= htmlspecialchars($a["especie"] . " / " . ($a["raca"] ?? '-')) ?></td>
                            <td><?= htmlspecialchars($a["tutor_nome"]) ?></td>
                            <td><?= htmlspecialchars($a["motivo"] ?? '') ?></td>
                            <td><?= htmlspecialchars($a["status"]) ?></td>
                            <td>
                                <a href="editar.php?id=<?= $a["id"] ?>">Editar</a> |
                                <a href="excluir.php?id=<?= $a["id"] ?>" onclick="return confirmarExclusao()">Excluir</a>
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
