<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base = (strpos($_SERVER["PHP_SELF"], "/clientes/") !== false || 
         strpos($_SERVER["PHP_SELF"], "/veiculos/") !== false || 
         strpos($_SERVER["PHP_SELF"], "/agendamentos/") !== false) ? "../" : "";

if (!isset($_SESSION["usuario_id"]) || !isset($_SESSION["ultimo_acesso"])) {
    header("Location: " . $base . "login.php");
    exit;
}

// Tempo de expiração: 30 minutos (1800 segundos)
if (time() - $_SESSION["ultimo_acesso"] > TEMPO_EXPIRACAO) {
    session_unset();
    session_destroy();
    header("Location: " . $base . "login.php?expirado=1");
    exit;
}

// Renova o tempo de acesso
$_SESSION["ultimo_acesso"] = time();
?>
