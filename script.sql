-- Banco de Dados
CREATE DATABASE IF NOT EXISTS `curso_dev` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `curso_dev`;

-- Tabela de Leads
CREATE TABLE IF NOT EXISTS `leads` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nome` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `telefone` VARCHAR(20) NOT NULL,
    `objetivo` VARCHAR(50) NOT NULL,
    `data_cadastro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- lead de teste
INSERT INTO `leads` (`nome`, `email`, `telefone`, `objetivo`) 
VALUES ('Lead de Teste', 'teste@exemplo.com', '13999999999', 'primeiro_emprego');