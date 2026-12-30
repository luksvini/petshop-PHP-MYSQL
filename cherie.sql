CREATE DATABASE IF NOT EXISTS cherie CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE cherie;

CREATE TABLE IF NOT EXISTS clientes (
    id_usuario INTEGER AUTO_INCREMENT NOT NULL,
    email VARCHAR(250) NOT NULL,
    nome VARCHAR(250) NOT NULL,
    senha VARCHAR(255) NOT NULL, -- hash gerado por password_hash()
    PRIMARY KEY (id_usuario),
    UNIQUE KEY uq_clientes_email (email)
);
