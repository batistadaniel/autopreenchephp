CREATE DATABASE escola;
USE escola;

CREATE TABLE alunos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(20) NOT NULL UNIQUE,
    nome VARCHAR(100) NOT NULL,
    turma VARCHAR(50) NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO alunos (matricula, nome, turma) VALUES
('2025001', 'Ana Souza', '1A'),
('2025002', 'Carlos Pereira', '1B'),
('2025003', 'Mariana Lima', '2A'),
('2025004', 'João Oliveira', '2B');
