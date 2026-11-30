<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}
require_once "config/conexao.php";

$total_tutores = $total_pets = $total_agendamentos = $agendados = 0;

$r = $conn->query("SELECT count(*) total FROM tutores");

if ($r) $total_tutores = $r->fetch_assoc()["total"];

$r = $conn->query("SELECT count(*) total FROM pets");

if ($r) $total_pets = $r->fetch_assoc()["total"];

$r = $conn->query("SELECT count(*) total FROM agendamentos");

if ($r) $total_agendamentos = $r->fetch_assoc()["total"];

$r = $conn->query("SELECT count(*) total FROM agendamentos WHERE status = 'Agendado'");
if ($r) $agendados = $r->fetch_assoc()["total"];

?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>SAEP - Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="topbar">
        <strong>SAEP - Clínica Veterinária</strong>
        <div>
            <?= htmlspecialchars($_SESSION["usuario_nome"]) ?>
            <a href="logout.php">Sair</a>
        </div>
    </header>
    <main class="container">
        <h1 style="margin-bottom: 6px;">Dashboard</h1>
        <p style="color:#64748b;">Bem-vindo, <strong><?= htmlspecialchars($_SESSION["usuario_nome"]) ?></strong>!</p>
        
        <div class="cards">
            <div class="card"><span>Tutores</span><strong><?= $total_tutores ?></strong></div>
            <div class="card"><span>Pets</span><strong><?= $total_pets ?></strong></div>
            <div class="card"><span>Agendamentos</span><strong><?= $total_agendamentos ?></strong></div>
            <div class="card"><span>Pendentes</span><strong><?= $agendados ?></strong></div>
        </div>

        <div class="actions">
            <a class="button" href="tutores/listar.php">Gerenciar Tutores</a>
            <a class="button" href="pets/listar.php">Gerenciar Pets</a>
            <a class="button" href="agendamentos/listar.php">Gerenciar Agendamentos</a>
        </div>
    </main>
</body>

</html>
