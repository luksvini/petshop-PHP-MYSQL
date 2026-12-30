<?php

require_once "./conexaoPDO.php";
require_once "../OOP/Cliente.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cadastro.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$nome  = trim($_POST['nome'] ?? '');
$senha = $_POST['senha'] ?? '';

// Validação no servidor (a do JavaScript pode ser contornada)
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $nome === '' || mb_strlen($nome) > 250 || strlen($senha) < 6) {
    header("Location: cadastro.php?erro=dados");
    exit;
}

$cliente = new Cliente();
$cliente->email = $email;
$cliente->nome  = $nome;
$cliente->senha = password_hash($senha, PASSWORD_DEFAULT);

if ($cliente->adicionarPDO($pdo)) {
    header("Location: ../index.php?success=1");
} else {
    header("Location: cadastro.php?erro=email");
}
exit;
