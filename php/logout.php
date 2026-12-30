<?php

session_start();

// Encerra a sessão
$_SESSION = [];
session_destroy();

// Volta para a página anterior (se o navegador informou) ou para a Home
$destino = $_SERVER['HTTP_REFERER'] ?? '../index.php';
header("Location: " . $destino);
exit;
