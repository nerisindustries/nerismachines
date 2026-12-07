CREATE DATABASE IF NOT EXISTS conexao_automotiva;
USE conexao_automotiva;

CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    telefone VARCHAR(30),
    senha VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS administradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS carros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(160) NOT NULL,
    slug VARCHAR(80) NOT NULL UNIQUE,
    preco DECIMAL(12,2),
    descricao TEXT,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    carro_id INT,
    carro_nome VARCHAR(160) NOT NULL,
    preco_registrado DECIMAL(12,2),
    telefone VARCHAR(30) NOT NULL,
    observacoes TEXT,
    status ENUM('pendente', 'em_negociacao', 'concluido', 'cancelado') NOT NULL DEFAULT 'pendente',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (carro_id) REFERENCES carros(id) ON DELETE SET NULL
);

INSERT IGNORE INTO carros (nome, slug, preco, descricao, ativo) VALUES
('Ford Mustang Dark Horse', 'mustang', NULL, 'Ford Mustang Dark Horse', 1),
('Nissan GT-R R35 Nismo', 'gtr', NULL, 'Nissan GT-R R35 Nismo', 1),
('Dodge Challenger SRT Hellcat', 'challenger', NULL, 'Dodge Challenger SRT Hellcat', 1),
('Lamborghini Aventador LP 700-4', 'aventador', NULL, 'Lamborghini Aventador LP 700-4', 1),
('Volkswagen Voyage 1995', 'voyage', NULL, 'Volkswagen Voyage 1995', 1),
('Chevrolet Opala SS', 'opala', NULL, 'Chevrolet Opala SS', 1);
