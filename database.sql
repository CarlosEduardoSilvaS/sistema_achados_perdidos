-- =========================================================================
-- Banco de Dados: Sistema de Achados e Perdidos
-- Equipe: Emanuelle, Larissa e Carlos Eduardo Silva Santana
-- =========================================================================

CREATE DATABASE IF NOT EXISTS achados_perdidos
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE achados_perdidos;

-- Tabela de usuários para acesso à área restrita (login com cookies)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela de objetos encontrados e devolvidos
CREATE TABLE IF NOT EXISTS objetos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item VARCHAR(150) NOT NULL,
    local_encontrado VARCHAR(150) NOT NULL,
    data_encontro DATE NOT NULL,
    status ENUM('Aguardando dono', 'Devolvido') NOT NULL DEFAULT 'Aguardando dono',
    retirado_por VARCHAR(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Usuário padrão para testes iniciais
-- E-mail: admin@ifnmg.edu.br
-- Senha:  password
INSERT IGNORE INTO usuarios (nome, email, senha) VALUES
('Administrador', 'admin@ifnmg.edu.br', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Registros de exemplo para demonstração do sistema
INSERT INTO objetos (item, local_encontrado, data_encontro, status, retirado_por) VALUES
('Garrafa Térmica Azul', 'Biblioteca - 2º andar', CURDATE(), 'Aguardando dono', NULL),
('Chaveiro com 3 chaves', 'Pátio Central', DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Aguardando dono', NULL),
('Fone de Ouvido Bluetooth', 'Laboratório de Informática 03', DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'Aguardando dono', NULL),
('Caderno Universitário Preto', 'Sala B-12', DATE_SUB(CURDATE(), INTERVAL 5 DAY), 'Devolvido', 'Mariana Souza'),
('Carteirinha Estudantil', 'Cantina', DATE_SUB(CURDATE(), INTERVAL 7 DAY), 'Devolvido', 'Lucas Ferreira');
