<?php
require_once "config/conexao.php";
require_once "includes/auth.php";

$totalClientes = $totalVeiculos = $totalAgendamentos = $agendamentosHoje = 0;

$r = $conn->query("SELECT COUNT(*) as total FROM clientes");
if ($r) $totalClientes = $r->fetch_assoc()["total"];

$r = $conn->query("SELECT COUNT(*) as total FROM veiculos");
if ($r) $totalVeiculos = $r->fetch_assoc()["total"];

$r = $conn->query("SELECT COUNT(*) as total FROM agendamentos");
if ($r) $totalAgendamentos = $r->fetch_assoc()["total"];

$r = $conn->query("SELECT COUNT(*) as total FROM agendamentos WHERE DATE(data_agendamento) = CURDATE()");
if ($r) $agendamentosHoje = $r->fetch_assoc()["total"];
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Oficina Mecânica</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="topbar">
        <strong>Oficina Mecânica</strong>
        <div>
            <?= htmlspecialchars($_SESSION["usuario_nome"]) ?> |
            <a href="logout.php">Sair</a>
        </div>
    </header>
    <main class="container">
        <h1>Painel Principal</h1>
        <p>Bem-vindo ao sistema de gestão da oficina.</p>
        <div class="cards">
            <div class="card"><span>Clientes</span><strong><?= $totalClientes ?></strong></div>
            <div class="card"><span>Veículos</span><strong><?= $totalVeiculos ?></strong></div>
            <div class="card"><span>Agendamentos</span><strong><?= $totalAgendamentos ?></strong></div>
            <div class="card"><span>Hoje</span><strong><?= $agendamentosHoje ?></strong></div>
        </div>
        <div class="actions">
            <a class="button" href="clientes/listar.php">Gerenciar Clientes</a>
            <a class="button" href="veiculos/listar.php">Gerenciar Veículos</a>
            <a class="button" href="agendamentos/listar.php">Gerenciar Agendamentos</a>
        </div>
    </main>
</body>
</html>
