<?php

require_once "conexaoPDO.php";
require_once "../OOP/Usuario.php";

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($email !== '' && $senha !== '') {
    $user = new Usuario();

    // As consultas usam parâmetros (prepared statements), então não é preciso addslashes
    if ($user->login($email, $senha)) {
        header("Location: ../index.php");
        exit;
    }
}

header("Location: login.php");
exit;
