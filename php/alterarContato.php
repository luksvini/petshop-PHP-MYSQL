<?php

require_once "./conexaoPDO.php";
require_once "../OOP/Cliente.php";

// Só quem está logado altera, e apenas a própria conta (o id vem da sessão, não do formulário)
if (empty($_SESSION['idUser']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$nome  = trim($_POST['nome'] ?? '');
$senha = $_POST['senha'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $nome === '' || ($senha !== '' && strlen($senha) < 6)) {
    header('Location: ../index.php?page=Cadastro&alterado=false');
    exit;
}

$cliente = new Cliente();
$ok = $cliente->alterarContato($pdo, $_SESSION['idUser'], $nome, $email, $senha);

header('Location: ../index.php?page=Cadastro&alterado=' . ($ok ? 'true' : 'false'));
exit;
