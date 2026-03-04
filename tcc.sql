CREATE DATABASE tcc2;
USE tcc2;


CREATE TABLE psicopedagogo (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(300) NOT NULL,
    senha VARCHAR(400) NOT NULL,
    email VARCHAR(500) NOT NULL UNIQUE,
    genero CHAR(1) NOT NULL
);

CREATE TABLE paciente (
    idade INT,
    id_psico INT,
    psico_responsavel VARCHAR(400),
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(300) NOT NULL,
    email VARCHAR(400) NOT NULL UNIQUE,
    senha VARCHAR(500) NOT NULL,
    genero CHAR(1) NOT NULL,
    FOREIGN KEY (id_psico) REFERENCES psicopedagogo(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE atividades (
    tipo VARCHAR(100),
    horas TIME,
    data_ent DATE,
    id_atv INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_psico INT,
    id_paciente INT,
    FOREIGN KEY (id_psico) REFERENCES psicopedagogo(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_paciente) REFERENCES paciente(id) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE faz (
    id_paciente INT,
    id_atv INT,
    data DATE,
    hora REAL,
    id_faz INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    FOREIGN KEY (id_paciente) REFERENCES paciente(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_atv) REFERENCES atividades(id_atv) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE notificacoes_paciente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_paciente INT NOT NULL,
    mensagem TEXT NOT NULL,
    lida TINYINT(1) DEFAULT 0,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('lida', 'nao_lida') DEFAULT 'nao_lida',
    FOREIGN KEY (id_paciente) REFERENCES paciente(id)
);

CREATE TABLE notificacoes_psico (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_psico INT NOT NULL,
    mensagem TEXT NOT NULL,
    lida TINYINT(1) DEFAULT 0,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('lida', 'nao_lida') DEFAULT 'nao_lida',
    FOREIGN KEY (id_psico) REFERENCES psicopedagogo(id)
);


INSERT INTO atividades (tipo) VALUES
    ('caça palavras'),
    ('jogo da memoria'),
    ('resta um'),
    ('quebra cabeça');

ALTER TABLE atividades ADD COLUMN status ENUM('pendente', 'concluida') DEFAULT 'pendente';
ALTER TABLE notificacoes_paciente ADD COLUMN id_psico INT NOT NULL;
ALTER TABLE notificacoes_paciente ADD COLUMN data_leitura TIMESTAMP NULL DEFAULT NULL;
ALTER TABLE notificacoes_psico ADD COLUMN data_leitura TIMESTAMP NULL DEFAULT NULL;
ALTER TABLE notificacoes_paciente ADD COLUMN tipo ENUM('conclusao_tarefa', 'nova_tarefa', 'mensagem') DEFAULT 'mensagem';
ALTER TABLE notificacoes_psico ADD COLUMN tipo ENUM('conclusao_tarefa', 'nova_tarefa', 'mensagem') DEFAULT 'mensagem';
ALTER TABLE notificacoes_paciente ADD COLUMN id_referencia INT NULL;
ALTER TABLE notificacoes_psico ADD COLUMN id_referencia INT NULL;
ALTER TABLE notificacoes_paciente ADD COLUMN prioridade ENUM('baixa', 'media', 'alta') DEFAULT 'baixa';
ALTER TABLE notificacoes_psico ADD COLUMN prioridade ENUM('baixa', 'media', 'alta') DEFAULT 'baixa';
ALTER TABLE notificacoes_paciente MODIFY COLUMN status ENUM('lida', 'nao_lida', 'pendente', 'em_progresso', 'resolvida') DEFAULT 'nao_lida';
ALTER TABLE notificacoes_psico MODIFY COLUMN status ENUM('lida', 'nao_lida', 'pendente', 'em_progresso', 'resolvida') DEFAULT 'nao_lida';
ALTER TABLE notificacoes_paciente ADD COLUMN data_remocao TIMESTAMP NULL DEFAULT NULL;
ALTER TABLE notificacoes_psico ADD COLUMN data_remocao TIMESTAMP NULL DEFAULT NULL;

CREATE TABLE tipos_notificacao (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(255) NOT NULL
);

INSERT INTO tipos_notificacao (descricao) VALUES 
('conclusao_tarefa'),
('nova_tarefa'),
('mensagem');

CREATE TABLE mensagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_de INT,
    id_para INT,
    mensagem TEXT,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_de) REFERENCES psicopedagogo(id),
    FOREIGN KEY (id_para) REFERENCES psicopedagogo(id)
);