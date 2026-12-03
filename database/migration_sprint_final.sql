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
