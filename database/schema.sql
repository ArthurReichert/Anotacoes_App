-- Portal de Ações Sociais Comunitárias do Bairro Centro – Parobé
-- Script de criação do banco de dados

CREATE DATABASE IF NOT EXISTS portal_acoes_sociais CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE portal_acoes_sociais;

-- Tabela de organizadores (usuários administrativos)
CREATE TABLE IF NOT EXISTS organizadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    ativo BOOLEAN DEFAULT TRUE,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de eventos
CREATE TABLE IF NOT EXISTS eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT,
    data_evento DATE NOT NULL,
    hora_evento TIME NOT NULL,
    local_evento VARCHAR(255) NOT NULL,
    organizador_id INT NOT NULL,
    ativo BOOLEAN DEFAULT TRUE,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (organizador_id) REFERENCES organizadores(id) ON DELETE CASCADE,
    INDEX idx_data_evento (data_evento),
    INDEX idx_ativo (ativo)
);

-- Inserir um organizador padrão para testes
INSERT INTO organizadores (nome, email, senha) VALUES 
('Administrador', 'admin@portalacoes.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Senha padrão: password

-- Inserir alguns eventos de exemplo
INSERT INTO eventos (titulo, descricao, data_evento, hora_evento, local_evento, organizador_id) VALUES 
('Campanha de Doação de Alimentos', 'Arrecadação de alimentos não perecíveis para famílias carentes do bairro Centro.', '2024-11-15', '09:00:00', 'Praça Central de Parobé', 1),
('Mutirão de Limpeza', 'Ação voluntária para limpeza e revitalização da praça do bairro.', '2024-11-20', '08:00:00', 'Praça do Bairro Centro', 1),
('Reunião Mensal da Comunidade', 'Discussão sobre melhorias e próximas ações sociais da comunidade.', '2024-11-25', '19:00:00', 'Centro Comunitário', 1);

