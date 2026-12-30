<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Dados de conexão vêm de variáveis de ambiente (veja o README); os padrões servem para uso local
$host    = getenv('DB_HOST') ?: 'localhost';
$usuario = getenv('DB_USER') ?: 'root';
$senha   = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$db      = getenv('DB_NAME') ?: 'cherie';

global $pdo;

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // O detalhe do erro vai para o log do servidor, não para a tela
    error_log('Erro de conexão com o banco: ' . $e->getMessage());
    http_response_code(500);
    echo 'Não foi possível conectar ao banco de dados.';
    exit;
}
