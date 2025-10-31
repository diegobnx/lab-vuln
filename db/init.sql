CREATE DATABASE IF NOT EXISTS sqli CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sqli;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  senha VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO usuarios (nome, email, senha) VALUES
('Alice', 'alice@example.com', 'senha1'),
('Bob', 'bob@example.com', 'senha2'),
('Carol', 'carol@example.com', 'senha3');

-- Tabela escondida com flag para SQL Injection
CREATE TABLE IF NOT EXISTS flags (
  id INT AUTO_INCREMENT PRIMARY KEY,
  flag_name VARCHAR(255) NOT NULL,
  flag_value VARCHAR(255) NOT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO flags (flag_name, flag_value, description) VALUES
('SQL_INJECTION_FLAG', '{DMLAB}SQL_1nj3ct10n_M4st3r', 'Flag encontrada através de SQL Injection - Parabéns!');

-- Tabela de configurações do sistema (outra possível flag)
CREATE TABLE IF NOT EXISTS system_config (
  id INT AUTO_INCREMENT PRIMARY KEY,
  config_key VARCHAR(255) NOT NULL,
  config_value TEXT,
  is_secret BOOLEAN DEFAULT FALSE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO system_config (config_key, config_value, is_secret) VALUES
('app_name', 'Lab de Segurança Diego Marin', FALSE),
('admin_password', 'admin123', TRUE),
('secret_key', '{DMLAB}S3cr3t_K3y_F0und', TRUE),
('backup_location', '/var/backups/database.sql', TRUE);

-- Tabela de comentários para XSS Stored
CREATE TABLE IF NOT EXISTS comentarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  usuario_nome VARCHAR(255) NOT NULL,
  comentario TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Comentários de exemplo
INSERT INTO comentarios (usuario_id, usuario_nome, comentario) VALUES
(1, 'Alice', 'Olá! Este é meu primeiro comentário no sistema.'),
(2, 'Bob', 'Sistema muito interessante para aprender sobre segurança!'),
(3, 'Carol', 'Vou testar alguns payloads aqui: <script>console.log("XSS Test")</script>');


