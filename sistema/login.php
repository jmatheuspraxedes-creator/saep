<?php
session_start();

if (isset($_SESSION["usuario_id"]) && isset($_SESSION["ultimo_acesso"])) {
    if (time() - $_SESSION["ultimo_acesso"] < 1800) {
        header("Location: dashboard.php");
        exit;
    }
}

require_once "config/conexao.php";

$erro = "";

if (isset($_GET["expirado"])) {
    $erro = "Sua sessão expirou. Faça login novamente.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    if (empty($email) || empty($senha)) {
        $erro = "Preencha todos os campos.";
    } else {
        $stmt = $conn->prepare("SELECT id_usuario, nome, email, senha FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $usuario = $resultado->fetch_assoc();
            // Senha em texto puro no banco (conforme dump) OU hash
            if ($senha === $usuario["senha"] || password_verify($senha, $usuario["senha"])) {
                $_SESSION["usuario_id"] = $usuario["id_usuario"];
                $_SESSION["usuario_nome"] = $usuario["nome"];
                $_SESSION["usuario_email"] = $usuario["email"];
                $_SESSION["ultimo_acesso"] = time();
                header("Location: dashboard.php");
                exit;
            } else {
                $erro = "E-mail ou senha incorretos.";
            }
        } else {
            $erro = "E-mail ou senha incorretos.";
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Oficina Mecânica</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-page">
        <div class="login-card">
            <h2>Oficina Mecânica</h2>
            <p style="color:#64748b;margin-bottom:20px;">Sistema de Gestão de Agendamentos</p>
            <?php if ($erro): ?>
                <div class="alert error"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>
            <form method="post">
                <label>E-mail</label>
                <input type="email" name="email" required placeholder="seu@email.com">
                <label>Senha</label>
                <input type="password" name="senha" required placeholder="Sua senha">
                <button type="submit" class="button-login">Entrar</button>
            </form>
        </div>
    </div>
</body>
</html>
