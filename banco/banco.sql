SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

DROP DATABASE IF EXISTS petvet_web1;
CREATE DATABASE petvet_web1 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE petvet_web1;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tutores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    especie VARCHAR(50) NOT NULL,
    raca VARCHAR(100) NOT NULL,
    data_nascimento DATE NOT NULL,
    tutor_id INT NOT NULL,
    FOREIGN KEY (tutor_id) REFERENCES tutores(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE veterinarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    crmv VARCHAR(30) NOT NULL UNIQUE,
    especialidade VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE procedimentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    valor DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE consultas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pet_id INT NOT NULL,
    veterinario_id INT NOT NULL,
    data_hora DATETIME NOT NULL,
    descricao TEXT,
    status VARCHAR(30) NOT NULL,
    FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE CASCADE,
    FOREIGN KEY (veterinario_id) REFERENCES veterinarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE consulta_procedimentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    consulta_id INT NOT NULL,
    procedimento_id INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    FOREIGN KEY (consulta_id) REFERENCES consultas(id) ON DELETE CASCADE,
    FOREIGN KEY (procedimento_id) REFERENCES procedimentos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO usuarios (username, password) VALUES
('admin', '$2y$12$Y5X4ppZSy1j2ZUSwzXmLLOISeCI1sazQfyj.bluwpO96j7SZc9BeG');

INSERT INTO tutores (nome, telefone, email) VALUES
('Mariana Costa', '(81) 99999-1111', 'mariana.costa@email.com'),
('João Almeida', '(81) 98888-2222', 'joao.almeida@email.com'),
('Camila Santos', '(81) 97777-3333', 'camila.santos@email.com'),
('Pedro Oliveira', '(81) 96666-4444', 'pedro.oliveira@email.com');

INSERT INTO pets (nome, especie, raca, data_nascimento, tutor_id) VALUES
('Thor', 'Cachorro', 'Golden Retriever', '2020-05-10', 1),
('Mel', 'Gato', 'Siamês', '2021-03-18', 2),
('Luna', 'Cachorro', 'SRD', '2019-11-22', 3),
('Nina', 'Gato', 'Persa', '2022-01-05', 1),
('Bob', 'Cachorro', 'Poodle', '2018-08-14', 4);

INSERT INTO veterinarios (nome, crmv, especialidade) VALUES
('Dra. Ana Beatriz', 'CRMV-PE 1234', 'Clínica Geral'),
('Dr. Rafael Lima', 'CRMV-PE 5678', 'Dermatologia Veterinária'),
('Dra. Letícia Rocha', 'CRMV-PE 9012', 'Ortopedia Veterinária');

INSERT INTO procedimentos (nome, valor) VALUES
('Consulta clínica', 120.00),
('Vacinação', 90.00),
('Exame de sangue', 150.00),
('Curativo', 60.00),
('Retorno', 50.00),
('Ultrassom', 180.00);

INSERT INTO consultas (pet_id, veterinario_id, data_hora, descricao, status) VALUES
(1, 1, '2026-06-10 09:00:00', 'Consulta de rotina e vacinação anual.', 'Realizada'),
(2, 2, '2026-06-12 14:30:00', 'Avaliação de irritação na pele.', 'Realizada'),
(3, 3, '2026-06-15 10:00:00', 'Avaliação após queda durante passeio.', 'Agendada');

INSERT INTO consulta_procedimentos (consulta_id, procedimento_id, quantidade) VALUES
(1, 1, 1),
(1, 2, 1),
(2, 1, 1),
(2, 4, 2),
(3, 1, 1),
(3, 6, 1);
