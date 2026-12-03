-- Apenas banco academico isolado. Nao usar em producao.
USE medconecta;
START TRANSACTION;
INSERT IGNORE INTO especialidades (nome,descricao,icone,ativo) VALUES
('Clínico Geral','Especialidade de demonstracao','stethoscope',1),
('Cardiologia','Especialidade de demonstracao','stethoscope',1),
('Urologia','Especialidade de demonstracao','stethoscope',1),
('Neurologia','Especialidade de demonstracao','stethoscope',1),
('Psiquiatria','Especialidade de demonstracao','stethoscope',1),
('Ortopedia','Especialidade de demonstracao','stethoscope',1);
INSERT INTO pacientes (nome,cpf,data_nascimento,email,telefone,senha_hash,lgpd_aceite,perfil) SELECT 'Administrador Teste','98765400178','1988-05-10','admin@example.com','61999990001','$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',1,'administrador' WHERE NOT EXISTS (SELECT 1 FROM pacientes WHERE email='admin@example.com' OR cpf='98765400178');
INSERT INTO pacientes (nome,cpf,data_nascimento,email,telefone,senha_hash,lgpd_aceite,perfil) SELECT 'Paciente Teste 1','98765400259','1988-05-10','paciente1@example.com','61999990002','$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',1,'paciente' WHERE NOT EXISTS (SELECT 1 FROM pacientes WHERE email='paciente1@example.com' OR cpf='98765400259');
INSERT INTO pacientes (nome,cpf,data_nascimento,email,telefone,senha_hash,lgpd_aceite,perfil) SELECT 'Paciente Teste 2','98765400330','1988-05-10','paciente2@example.com','61999990003','$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',1,'paciente' WHERE NOT EXISTS (SELECT 1 FROM pacientes WHERE email='paciente2@example.com' OR cpf='98765400330');
INSERT INTO pacientes (nome,cpf,data_nascimento,email,telefone,senha_hash,lgpd_aceite,perfil) SELECT 'Cuidador Teste','98765400410','1988-05-10','cuidador@example.com','61999990004','$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',1,'cuidador' WHERE NOT EXISTS (SELECT 1 FROM pacientes WHERE email='cuidador@example.com' OR cpf='98765400410');
INSERT INTO pacientes (nome,cpf,data_nascimento,email,telefone,senha_hash,lgpd_aceite,perfil) SELECT 'Dr. Ricardo Almeida','98765400500','1988-05-10','ricardo@example.com','61999990005','$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',1,'profissional' WHERE NOT EXISTS (SELECT 1 FROM pacientes WHERE email='ricardo@example.com' OR cpf='98765400500');
INSERT INTO pacientes (nome,cpf,data_nascimento,email,telefone,senha_hash,lgpd_aceite,perfil) SELECT 'Dra. Mariana Costa','98765400682','1988-05-10','mariana@example.com','61999990006','$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',1,'profissional' WHERE NOT EXISTS (SELECT 1 FROM pacientes WHERE email='mariana@example.com' OR cpf='98765400682');
INSERT INTO pacientes (nome,cpf,data_nascimento,email,telefone,senha_hash,lgpd_aceite,perfil) SELECT 'Dr. Rafael Martins','98765400763','1988-05-10','rafael@example.com','61999990007','$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',1,'profissional' WHERE NOT EXISTS (SELECT 1 FROM pacientes WHERE email='rafael@example.com' OR cpf='98765400763');
INSERT INTO pacientes (nome,cpf,data_nascimento,email,telefone,senha_hash,lgpd_aceite,perfil) SELECT 'Dra. Camila Rodrigues','98765400844','1988-05-10','camila@example.com','61999990008','$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',1,'profissional' WHERE NOT EXISTS (SELECT 1 FROM pacientes WHERE email='camila@example.com' OR cpf='98765400844');
INSERT INTO pacientes (nome,cpf,data_nascimento,email,telefone,senha_hash,lgpd_aceite,perfil) SELECT 'Dr. Bruno Ferreira','98765400925','1988-05-10','bruno@example.com','61999990009','$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',1,'profissional' WHERE NOT EXISTS (SELECT 1 FROM pacientes WHERE email='bruno@example.com' OR cpf='98765400925');
INSERT INTO pacientes (nome,cpf,data_nascimento,email,telefone,senha_hash,lgpd_aceite,perfil) SELECT 'Dra. Juliana Ribeiro','98765401069','1988-05-10','juliana@example.com','61999990010','$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',1,'profissional' WHERE NOT EXISTS (SELECT 1 FROM pacientes WHERE email='juliana@example.com' OR cpf='98765401069');
UPDATE pacientes SET senha_hash='$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',perfil='administrador' WHERE email='admin@example.com';
UPDATE pacientes SET senha_hash='$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',perfil='paciente' WHERE email='paciente1@example.com';
UPDATE pacientes SET senha_hash='$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',perfil='paciente' WHERE email='paciente2@example.com';
UPDATE pacientes SET senha_hash='$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',perfil='cuidador' WHERE email='cuidador@example.com';
UPDATE pacientes SET senha_hash='$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',perfil='profissional' WHERE email='ricardo@example.com';
UPDATE pacientes SET senha_hash='$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',perfil='profissional' WHERE email='mariana@example.com';
UPDATE pacientes SET senha_hash='$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',perfil='profissional' WHERE email='rafael@example.com';
UPDATE pacientes SET senha_hash='$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',perfil='profissional' WHERE email='camila@example.com';
UPDATE pacientes SET senha_hash='$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',perfil='profissional' WHERE email='bruno@example.com';
UPDATE pacientes SET senha_hash='$2y$12$dne6DuoElWT8OOel5SsxAOcxA7i/jK2Jc2Z//1EYcpt9FRqHWLU26',perfil='profissional' WHERE email='juliana@example.com';
INSERT IGNORE INTO profissional_especialidades (profissional_id,especialidade_id) SELECT p.id,e.id FROM pacientes p CROSS JOIN especialidades e WHERE p.perfil='profissional' AND (
(p.email='ricardo@example.com' AND e.nome='Clínico Geral')
 OR (p.email='mariana@example.com' AND e.nome='Cardiologia')
 OR (p.email='rafael@example.com' AND e.nome='Urologia')
 OR (p.email='camila@example.com' AND e.nome='Neurologia')
 OR (p.email='bruno@example.com' AND e.nome='Psiquiatria')
 OR (p.email='juliana@example.com' AND e.nome='Ortopedia'));
COMMIT;
SELECT nome,email,perfil FROM pacientes WHERE email IN ('admin@example.com','paciente1@example.com','paciente2@example.com','cuidador@example.com','ricardo@example.com','mariana@example.com','rafael@example.com','camila@example.com','bruno@example.com','juliana@example.com') ORDER BY perfil,nome;
