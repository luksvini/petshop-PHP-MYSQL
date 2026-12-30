<?php

class Cliente
{
    public $id;
    public $nome;
    public $email;
    public $senha;

    // Cadastra o cliente (a senha deve chegar aqui já com hash). Retorna true/false
    public function adicionarPDO($conexao)
    {
        $sql = "INSERT INTO clientes (email, nome, senha) VALUES (:email, :nome, :senha)";
        $stmt = $conexao->prepare($sql);

        try {
            return $stmt->execute([
                ':email' => $this->email,
                ':nome'  => $this->nome,
                ':senha' => $this->senha,
            ]);
        } catch (PDOException $e) {
            // 23000 = e-mail já cadastrado (índice único)
            if ($e->getCode() === '23000') {
                return false;
            }
            throw $e;
        }
    }

    // Lista os clientes sem expor a coluna de senha
    public function listarContatos($conexao)
    {
        $rs = $conexao->query("SELECT id_usuario, email, nome FROM clientes");
        return $rs->fetchAll(PDO::FETCH_OBJ);
    }

    public function exibeContato($conexao, $id)
    {
        $stmt = $conexao->prepare("SELECT id_usuario, email, nome FROM clientes WHERE id_usuario = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Atualiza nome e e-mail; a senha só muda se for informada. Retorna true/false
    public function alterarContato($conexao, $id, $nome, $email, $senha)
    {
        $sql = "UPDATE clientes SET nome = :nome, email = :email";
        $parametros = [':nome' => $nome, ':email' => $email];

        if ($senha !== "") {
            $sql .= ", senha = :senha";
            $parametros[':senha'] = password_hash($senha, PASSWORD_DEFAULT);
        }

        $sql .= " WHERE id_usuario = :id";
        $parametros[':id'] = $id;

        try {
            return $conexao->prepare($sql)->execute($parametros);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return false;
            }
            throw $e;
        }
    }
}
