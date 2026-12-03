
-- MedConecta - Schema do banco de dados
-- Importar pelo phpMyAdmin

CREATE DATABASE IF NOT EXISTS medconecta
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE medconecta;

-- Usuários/pacientes

CREATE TABLE IF NOT EXISTS pacientes (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome            VARCHAR(150) NOT NULL,
  cpf             CHAR(11) NOT NULL UNIQUE,
  data_nascimento DATE NOT NULL,
  email           VARCHAR(180) NOT NULL UNIQUE,
  telefone        VARCHAR(15) NOT NULL,
  senha_hash      VARCHAR(255) NOT NULL,
  lgpd_aceite     TINYINT(1) NOT NULL DEFAULT 0,

  perfil ENUM(
    'paciente',
    'profissional',
    'cuidador',
    'administrador'
  ) NOT NULL DEFAULT 'paciente',

  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Consultas agendadas

CREATE TABLE IF NOT EXISTS consultas (
  id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  paciente_id      INT UNSIGNED NOT NULL,
  medico           VARCHAR(120) NOT NULL,
  especialidade    VARCHAR(100) NOT NULL,
  local            VARCHAR(150) NOT NULL
                   DEFAULT 'MedConecta - Telemedicina',
  data_hora        DATETIME NOT NULL,

  status ENUM(
    'agendada',
    'realizada',
    'cancelada'
  ) NOT NULL DEFAULT 'agendada',

  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_consultas_paciente
    FOREIGN KEY (paciente_id)
    REFERENCES pacientes(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

-- Documentos médicos

CREATE TABLE IF NOT EXISTS documentos (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  paciente_id    INT UNSIGNED NOT NULL,
  tipo           VARCHAR(60) NOT NULL,
  titulo         VARCHAR(200) NOT NULL,
  especialidade  VARCHAR(100) NULL,
  profissional   VARCHAR(150) NULL,
  medicamentos   TEXT NULL,
  arquivo_path   VARCHAR(255) NULL,
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_documentos_paciente
    FOREIGN KEY (paciente_id)
    REFERENCES pacientes(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

-- Mensagens de contato

CREATE TABLE IF NOT EXISTS contatos (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome        VARCHAR(150) NOT NULL,
  email       VARCHAR(180) NOT NULL,
  assunto     VARCHAR(200) NOT NULL,
  mensagem    TEXT NOT NULL,
  lido        TINYINT(1) NOT NULL DEFAULT 0,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Logs de auditoria

CREATE TABLE IF NOT EXISTS logs (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tipo         VARCHAR(60) NOT NULL,
  mensagem     TEXT NOT NULL,
  paciente_id  INT UNSIGNED NULL,
  ip           VARCHAR(45) NULL,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_logs_paciente
    FOREIGN KEY (paciente_id)
    REFERENCES pacientes(id)
    ON DELETE SET NULL
) ENGINE=InnoDB;

-- Convênios

CREATE TABLE IF NOT EXISTS convenios (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome        VARCHAR(150) NOT NULL UNIQUE,
  descricao   VARCHAR(255) NULL,
  ativo       TINYINT(1) NOT NULL DEFAULT 1,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Convênios iniciais para demonstração

INSERT IGNORE INTO convenios (nome, descricao) VALUES
  ('Particular', 'Atendimento particular'),
  ('Unimed', 'Convênio Unimed'),
  ('Amil', 'Convênio Amil');

-- Execute no phpMyAdmin se o banco já existia antes da v2
USE medconecta;

CREATE TABLE IF NOT EXISTS especialidades (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  descricao VARCHAR(500) NOT NULL,
  icone VARCHAR(40) NOT NULL DEFAULT 'stethoscope',
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_especialidades_nome (nome)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS exames (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  paciente_id INT UNSIGNED NOT NULL,
  nome VARCHAR(200) NOT NULL,
  data_exame DATE NOT NULL,
  tipo VARCHAR(100) NOT NULL,
  status ENUM('pendente','disponivel','cancelado') NOT NULL DEFAULT 'pendente',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_exames_paciente FOREIGN KEY (paciente_id)
    REFERENCES pacientes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO especialidades (nome, descricao, icone) VALUES
('Clínico Geral', 'Atendimento integral e preventivo para todas as idades.', 'clinico'),
('Pediatria', 'Cuidado especializado para bebês, crianças e adolescentes.', 'pediatria'),
('Cardiologia', 'Saúde do coração e sistema circulatório.', 'cardio'),
('Ginecologia', 'Saúde da mulher em todas as fases da vida.', 'gineco'),
('Psicologia', 'Apoio emocional e saúde mental.', 'psico'),
('Ortopedia', 'Ossos, articulações e recuperação musculoesquelética.', 'ortopedia');


-- Locais de atendimento para RF06/RF07.
-- Execute depois de database/schema.sql.

CREATE TABLE IF NOT EXISTS locais_atendimento (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    tipo ENUM('Clinica', 'Hospital', 'Laboratorio') NOT NULL,
    endereco VARCHAR(255) NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    UNIQUE KEY uq_local_nome_endereco (nome, endereco)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS local_plano_saude (
    local_id INT UNSIGNED NOT NULL,
    plano_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (local_id, plano_id),
    CONSTRAINT fk_local_plano_local
        FOREIGN KEY (local_id)
        REFERENCES locais_atendimento(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_local_plano_convenio
        FOREIGN KEY (plano_id)
        REFERENCES convenios(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dados de demonstração sem alterar os convênios existentes.
INSERT IGNORE INTO convenios (nome, descricao) VALUES
    ('Bradesco Saúde', 'Convênio Bradesco Saúde'),
    ('SulAmérica', 'Convênio SulAmérica');

INSERT IGNORE INTO locais_atendimento
    (nome, tipo, endereco, latitude, longitude)
VALUES
    ('Clínica Vida Saúde', 'Clinica', 'Rua das Flores, 123', -15.793889, -47.882778),
    ('Hospital Central', 'Hospital', 'Avenida Principal, 500', -15.800000, -47.890000);

INSERT IGNORE INTO local_plano_saude (local_id, plano_id)
SELECT l.id, c.id
FROM locais_atendimento AS l
JOIN convenios AS c
WHERE
    (l.nome = 'Clínica Vida Saúde'
     AND l.endereco = 'Rua das Flores, 123'
     AND c.nome IN ('Unimed', 'Bradesco Saúde'))
    OR
    (l.nome = 'Hospital Central'
     AND l.endereco = 'Avenida Principal, 500'
     AND c.nome IN ('Bradesco Saúde', 'SulAmérica'));

-- Execute depois de database/migration_locais.sql.
-- Terceiro local de demonstração, sem convênio vinculado, para validar RF06 e RF07.
-- Nome e endereço são fictícios; substitua por dados reais antes de uso fora da apresentação.
INSERT IGNORE INTO locais_atendimento
    (nome, tipo, endereco, latitude, longitude)
VALUES
    ('Laboratório Demonstrativo', 'Laboratorio',
     'Endereço fictício para demonstração, Brasília - DF', -15.81000000, -47.90000000);


-- MedConecta: migracao para MariaDB 10.4 (XAMPP). Use apenas o banco de testes.
USE medconecta;
ALTER TABLE consultas ADD COLUMN IF NOT EXISTS profissional_id INT UNSIGNED NULL,
 ADD COLUMN IF NOT EXISTS especialidade_id INT UNSIGNED NULL,
 ADD COLUMN IF NOT EXISTS medico VARCHAR(120) NOT NULL DEFAULT '',
 ADD COLUMN IF NOT EXISTS especialidade VARCHAR(100) NOT NULL DEFAULT '',
 MODIFY medico VARCHAR(120) NOT NULL DEFAULT '',
 MODIFY especialidade VARCHAR(100) NOT NULL DEFAULT '';
ALTER TABLE documentos ADD COLUMN IF NOT EXISTS data_documento DATE NULL;
CREATE TABLE IF NOT EXISTS profissional_especialidades (
 profissional_id INT UNSIGNED NOT NULL, especialidade_id INT UNSIGNED NOT NULL,
 PRIMARY KEY(profissional_id, especialidade_id),
 FOREIGN KEY(profissional_id) REFERENCES pacientes(id) ON DELETE CASCADE,
 FOREIGN KEY(especialidade_id) REFERENCES especialidades(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS conversas (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, consulta_id INT UNSIGNED NOT NULL UNIQUE,
 paciente_id INT UNSIGNED NOT NULL, profissional_id INT UNSIGNED NOT NULL,
 inicio_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, fim_em DATETIME NULL,
 status ENUM('ativa','encerrada') NOT NULL DEFAULT 'ativa', created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(consulta_id) REFERENCES consultas(id) ON DELETE CASCADE,
 FOREIGN KEY(paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE,
 FOREIGN KEY(profissional_id) REFERENCES pacientes(id) ON DELETE CASCADE,
 INDEX(paciente_id), INDEX(profissional_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS mensagens_chat (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, conversa_id INT UNSIGNED NOT NULL,
 remetente_id INT UNSIGNED NOT NULL, mensagem TEXT NOT NULL, enviada_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(conversa_id) REFERENCES conversas(id) ON DELETE CASCADE,
 FOREIGN KEY(remetente_id) REFERENCES pacientes(id) ON DELETE CASCADE, INDEX(conversa_id,enviada_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
ALTER TABLE mensagens_chat ADD COLUMN IF NOT EXISTS anexo_nome VARCHAR(255) NULL,
 ADD COLUMN IF NOT EXISTS anexo_arquivo VARCHAR(255) NULL,
 ADD COLUMN IF NOT EXISTS anexo_mime VARCHAR(100) NULL,
 ADD COLUMN IF NOT EXISTS anexo_tamanho INT UNSIGNED NULL;
CREATE TABLE IF NOT EXISTS prontuarios (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, paciente_id INT UNSIGNED NOT NULL UNIQUE,
 historico_clinico TEXT NULL, alergias TEXT NULL, medicamentos TEXT NULL,
 atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS prontuario_alteracoes (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, prontuario_id INT UNSIGNED NOT NULL,
 responsavel_id INT UNSIGNED NOT NULL, alterado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
 historico_clinico_anterior TEXT NULL, alergias_anteriores TEXT NULL, medicamentos_anteriores TEXT NULL,
 historico_clinico_novo TEXT NULL, alergias_novas TEXT NULL, medicamentos_novos TEXT NULL,
 FOREIGN KEY(prontuario_id) REFERENCES prontuarios(id) ON DELETE CASCADE,
 FOREIGN KEY(responsavel_id) REFERENCES pacientes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS autorizacoes_prontuario (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, paciente_id INT UNSIGNED NOT NULL, profissional_id INT UNSIGNED NOT NULL,
 UNIQUE KEY(paciente_id,profissional_id), FOREIGN KEY(paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE,
 FOREIGN KEY(profissional_id) REFERENCES pacientes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS vinculos_cuidador (
 paciente_id INT UNSIGNED NOT NULL, cuidador_id INT UNSIGNED NOT NULL,
 autorizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(paciente_id,cuidador_id), FOREIGN KEY(paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE,
 FOREIGN KEY(cuidador_id) REFERENCES pacientes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS mc_notificacoes (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, usuario_id INT UNSIGNED NOT NULL,
 conversa_id INT UNSIGNED NULL, consulta_id INT UNSIGNED NULL, mensagem_id BIGINT UNSIGNED NULL,
 categoria VARCHAR(32) NOT NULL, chave VARCHAR(160) NULL, criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 lida_em DATETIME NULL, UNIQUE KEY(usuario_id,chave), INDEX(usuario_id,lida_em,id),
 FOREIGN KEY(usuario_id) REFERENCES pacientes(id) ON DELETE CASCADE,
 FOREIGN KEY(conversa_id) REFERENCES conversas(id) ON DELETE CASCADE,
 FOREIGN KEY(consulta_id) REFERENCES consultas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS mc_lembretes (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, paciente_id INT UNSIGNED NOT NULL,
 descricao VARCHAR(150) NOT NULL, horario TIME NOT NULL, intervalo_dias TINYINT UNSIGNED NOT NULL DEFAULT 1,
 proximo_em DATETIME NOT NULL, ativo TINYINT(1) NOT NULL DEFAULT 1,
 FOREIGN KEY(paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Gera avisos sem copiar o conteudo clinico da mensagem.
DROP TRIGGER IF EXISTS mc_chat_nova_mensagem;
CREATE TRIGGER mc_chat_nova_mensagem AFTER INSERT ON mensagens_chat FOR EACH ROW
 INSERT IGNORE INTO mc_notificacoes(usuario_id,conversa_id,consulta_id,mensagem_id,categoria,chave)
 SELECT CASE WHEN NEW.remetente_id=c.paciente_id THEN c.profissional_id ELSE c.paciente_id END,
 c.id,c.consulta_id,NEW.id,'mensagem',CONCAT('msg:',NEW.id)
 FROM conversas c WHERE c.id=NEW.conversa_id AND NEW.remetente_id IN(c.paciente_id,c.profissional_id);
DROP TRIGGER IF EXISTS mc_chat_status;
CREATE TRIGGER mc_chat_status AFTER UPDATE ON conversas FOR EACH ROW
 INSERT INTO mc_notificacoes(usuario_id,conversa_id,consulta_id,categoria)
 SELECT NEW.paciente_id,NEW.id,NEW.consulta_id,IF(NEW.status='ativa','reabertura','encerramento')
 WHERE OLD.status<>NEW.status;
DROP TRIGGER IF EXISTS mc_consulta_status;
CREATE TRIGGER mc_consulta_status AFTER UPDATE ON consultas FOR EACH ROW
 INSERT INTO mc_notificacoes(usuario_id,consulta_id,categoria)
 SELECT NEW.paciente_id,NEW.id,'consulta_alterada' WHERE OLD.status<>NEW.status OR OLD.data_hora<>NEW.data_hora OR OLD.local<>NEW.local;
