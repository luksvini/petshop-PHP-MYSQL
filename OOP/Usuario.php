<?php

class Usuario
{
    // Confere e-mail e senha e, se estiverem corretos, inicia a sessão do usuário
    public function login($email, $senha)
    {
        global $pdo;

        $sql = $pdo->prepare("SELECT id_usuario, senha FROM clientes WHERE email = :email LIMIT 1");
        $sql->execute([':email' => $email]);
        $dado = $sql->fetch(PDO::FETCH_ASSOC);

        if (!$dado) {
            return false;
        }

        $hash = $dado['senha'];
        $valida = false;

        if (password_verify($senha, $hash)) {
            $valida = true;
        } elseif (preg_match('/^[a-f0-9]{32}$/i', $hash) && hash_equals(strtolower($hash), md5($senha))) {
            // Conta antiga com MD5: aceita uma última vez e troca por um hash seguro
            $valida = true;
            $novo = $pdo->prepare("UPDATE clientes SET senha = :senha WHERE id_usuario = :id");
            $novo->execute([':senha' => password_hash($senha, PASSWORD_DEFAULT), ':id' => $dado['id_usuario']]);
        }

        if (!$valida) {
            return false;
        }

        session_regenerate_id(true); // evita fixação de sessão
        $_SESSION['idUser'] = $dado['id_usuario'];
        return true;
    }

    public function logged($id)
    {
        global $pdo;

        $sql = $pdo->prepare("SELECT nome FROM clientes WHERE id_usuario = :id");
        $sql->execute([':id' => $id]);
        $dado = $sql->fetch(PDO::FETCH_ASSOC);

        return $dado ?: [];
    }
}
