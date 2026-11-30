<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit;
}
require_once "../config/conexao.php";

$id = (int)($_GET["id"] ?? 0);

if ($id > 0) {
    
    $stmt = $conn->prepare("SELECT count(*) AS total FROM agendamentos WHERE id_pet = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()["total"];

    if ($total > 0) {
        header("Location: listar.php?erro=nao_pode_excluir");
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM pets WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: listar.php");
exit;
