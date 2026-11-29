CREATE DATABASE IF NOT EXISTS farb_eco
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE farb_eco;

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
id INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(120) NOT NULL,
email VARCHAR(150) NOT NULL UNIQUE,
senha VARCHAR(255) NOT NULL,
criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de plantas
CREATE TABLE IF NOT EXISTS plantas (
id INT AUTO_INCREMENT PRIMARY KEY,
usuario_id INT NULL,
nome VARCHAR(100) NOT NULL,
umidade_minima INT NOT NULL,
criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
CONSTRAINT fk_plantas_usuario
FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
ON DELETE SET NULL
);

-- Tabela de leituras e eventos de irrigação
CREATE TABLE IF NOT EXISTS irrigacoes (
id INT AUTO_INCREMENT PRIMARY KEY,
planta_id INT NULL,
umidade_lida INT NULL,
acao VARCHAR(50) NOT NULL,
registrado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
CONSTRAINT fk_irrigacoes_planta
FOREIGN KEY (planta_id) REFERENCES plantas(id)
ON DELETE SET NULL
);