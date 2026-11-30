<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "oficina";
$porta = 3306; // Porta do dump (ajuste se necessário, ex: 3306)

$conn = new mysqli($host, $usuario, $senha, $banco, $porta);

if ($conn->connect_error) {
    // Tenta porta padrão se 3307 falhar
    $conn = new mysqli($host, $usuario, $senha, $banco, 3306);
    if ($conn->connect_error) {
        die("Falha na conexão: " . $conn->connect_error);
    }
}

$conn->set_charset("utf8mb4");


