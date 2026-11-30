-- ============================================================
-- SAEP - Sistema de Clínica Veterinária
-- Script de criação e população
-- ============================================================

CREATE DATABASE IF NOT EXISTS saep_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE saep_db;

DROP TABLE IF EXISTS agendamentos;
DROP TABLE IF EXISTS pets;
DROP TABLE IF EXISTS tutores;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    login VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE tutores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    cpf VARCHAR(64) NOT NULL UNIQUE,
    telefone VARCHAR(20),
    email VARCHAR(120)
);

CREATE TABLE pets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(80) NOT NULL,
    especie VARCHAR(50) NOT NULL,
    raca VARCHAR(60),
    data_nascimento DATE,
    id_tutor INT NOT NULL,
    CONSTRAINT fk_pets_tutor FOREIGN KEY (id_tutor) REFERENCES tutores(id) ON UPDATE CASCADE
);

CREATE TABLE agendamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    data_agendamento DATETIME NOT NULL,
    motivo VARCHAR(255),
    observacoes TEXT,
    status ENUM('Agendado','Confirmado','Realizado','Cancelado') NOT NULL DEFAULT 'Agendado',
    id_pet INT NOT NULL,
    id_tutor INT NOT NULL,
    CONSTRAINT fk_agendamentos_pet FOREIGN KEY (id_pet) REFERENCES pets(id) ON UPDATE CASCADE,
    CONSTRAINT fk_agendamentos_tutor FOREIGN KEY (id_tutor) REFERENCES tutores(id) ON UPDATE CASCADE
);

-- Usuários (senha em texto simples para facilitar teste: 123456)
INSERT INTO usuarios (nome, login, senha) VALUES
('Administrador', 'admin', '123456'),
('Maria Oliveira', 'maria', '123456'),
('João Santos', 'joao', '123456');

-- Tutores (CPF armazenado com hash SHA-256 para atender LGPD)
-- CPF de exemplo: 12345678900 -> hash
INSERT INTO tutores (nome, cpf, telefone, email) VALUES
('Ana Clara Mendes', SHA2('12345678900', 256), '(11) 98765-4321', 'ana.mendes@email.com'),
('Carlos Eduardo Lima', SHA2('23456789011', 256), '(11) 91234-5678', 'carlos.lima@email.com'),
('Fernanda Souza Costa', SHA2('34567890122', 256), '(11) 99876-5432', 'fernanda.costa@email.com'),
('Roberto Almeida', SHA2('45678901233', 256), '(11) 97654-3210', 'roberto.almeida@email.com');

-- Pets
INSERT INTO pets (nome, especie, raca, data_nascimento, id_tutor) VALUES
('Thor', 'Cão', 'Labrador', '2020-03-15', 1),
('Mia', 'Gato', 'Siamês', '2021-07-22', 1),
('Rex', 'Cão', 'Bulldog', '2019-11-08', 2),
('Luna', 'Gato', 'Persa', '2022-01-30', 3),
('Buddy', 'Cão', 'Golden Retriever', '2018-05-12', 3),
('Nina', 'Gato', 'Maine Coon', '2020-09-05', 4);

-- Agendamentos
INSERT INTO agendamentos (data_agendamento, motivo, observacoes, status, id_pet, id_tutor) VALUES
('2026-11-25 09:00:00', 'Consulta de rotina', 'Vacina antirrábica', 'Confirmado', 1, 1),
('2026-11-25 14:30:00', 'Retorno pós-cirurgia', 'Remoção de pontos', 'Agendado', 3, 2),
('2026-11-26 10:15:00', 'Vacinação', 'V8 + Giárdia', 'Agendado', 4, 3),
('2026-11-27 16:00:00', 'Exame de sangue', 'Check-up anual', 'Agendado', 2, 1),
('2026-11-28 11:00:00', 'Consulta dermatológica', 'Queda de pelo excessiva', 'Agendado', 5, 3),
('2026-11-30 08:45:00', 'Castração', 'Pré-operatório ok', 'Confirmado', 6, 4);
