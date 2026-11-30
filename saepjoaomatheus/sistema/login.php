<?php
session_start();
require_once "config/conexao.php";
$erro = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = trim($_POST["login"] ?? "");
    $senha = trim($_POST["senha"] ?? "");
    $resultado = $conn->prepare("SELECT id, nome, login, senha FROM usuarios WHERE login = ? LIMIT 1");
    $resultado->bind_param("s", $login);
    $resultado->execute();
    $resultado = $resultado->get_result();
    if ($resultado->num_rows === 1) {
        $u = $resultado->fetch_assoc();
        if ($u["senha"] === $senha) {
            $_SESSION["usuario_id"] = $u["id"];
            $_SESSION["usuario_nome"] = $u["nome"];
            header("Location: dashboard.php");
            exit;
        }
    }
    $erro = "Login ou senha inválidos.";
}
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>SAEP - Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="login-page">
    <div class="login-card">
        <h1>SAEP</h1>
        <p>Sistema de Clínica Veterinária</p>
        <?php if ($erro): ?>
            <div class="alert error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <form method="post">
            <label>Login</label>
            <input type="text" name="login" required autofocus placeholder="Digite seu login">
            <label>Senha</label>
            <input type="password" name="senha" required placeholder="Digite sua senha">
            <button type="submit" class="button-login">Entrar</button>
        </form>
    </div>
</body>

</html>
