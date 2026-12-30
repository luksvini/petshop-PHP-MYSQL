# Chérie Petco 🐾

Loja de pet shop em PHP (PDO) e MySQL, com cadastro, login, listagem de produtos e carrinho.

> Projeto em desenvolvimento.

## Como executar

1. Crie o banco rodando o arquivo `cherie.sql` no MySQL.
2. Defina os dados de conexão por variáveis de ambiente (padrões: `localhost`, usuário `root`, senha vazia, banco `cherie`):
   `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`.
3. Na pasta do projeto: `php -S localhost:8000` e acesse `http://localhost:8000`.

### Já tinha o banco antigo?

Rode antes (a tabela agora se chama `clientes`, a senha usa hash e o e-mail é único):

```sql
ALTER TABLE clientes MODIFY senha VARCHAR(255) NOT NULL;
ALTER TABLE clientes ADD UNIQUE KEY uq_clientes_email (email);
```

Contas antigas com senha em MD5 continuam entrando e são convertidas para hash seguro no primeiro login.

## Boas práticas aplicadas

- Consultas com *prepared statements* (PDO) e sem `addslashes`.
- Senhas com `password_hash` / `password_verify` (antes MD5).
- Saída escapada com `htmlspecialchars` (proteção contra XSS).
- Validação dos dados também no servidor; alteração de dados apenas da conta logada.
- Erros de banco registrados no log, sem exibir detalhes ao usuário.

## Melhorias futuras

- Token CSRF nos formulários.
- Produtos e carrinho vindos do banco de dados (hoje são fixos no código).
