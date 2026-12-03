# 🏥 MedConecta

**Cuidado que conecta.**

Plataforma acadêmica de saúde digital acessível, desenvolvida para centralizar informações clínicas, facilitar agendamentos e promover a comunicação entre pacientes, profissionais de saúde e cuidadores.

## 🎓 Identificação acadêmica

- **Instituição:** Faculdade de Inovação e Tecnologia SENAC-DF
- **Curso:** Análise e Desenvolvimento de Sistemas
- **Semestre:** 4º semestre — 2026
- **Turma:** A
- **Turno:** Noturno
- **Professor:** Paulo Syllos
- **Projeto:** MedConecta
- **Entrega:** Sprint Final

## 🎯 Objetivo

O MedConecta tem como objetivo facilitar o gerenciamento de informações de saúde em um ambiente digital, intuitivo e acessível, permitindo que pacientes organizem seus documentos, agendem consultas e compartilhem informações clínicas mediante autorização.

## 🚀 Funcionalidades

### Paciente

- Cadastro e autenticação.
- Validação de CPF.
- Agendamento e cancelamento de consultas.
- Consulta ao histórico de atendimentos.
- Cadastro e gerenciamento de documentos médicos.
- Gerenciamento do prontuário digital.
- Comunicação com profissionais de saúde.
- Autorização e revogação de acesso ao prontuário.
- Vinculação de cuidadores.
- Cadastro de lembretes.
- Central de notificações.

### Profissional de saúde

- Visualização das consultas vinculadas.
- Comunicação com pacientes pelo chat.
- Envio e recebimento de anexos.
- Encerramento e reabertura de atendimentos.
- Consulta aos prontuários autorizados.
- Recebimento de notificações.

### Cuidador

- Visualização dos pacientes vinculados.
- Consulta aos prontuários autorizados.
- Visualização dos dados clínicos.
- Envio de documentos ao prontuário do paciente.
- Restrição de acesso após revogação da autorização.

### Administrador

- Gerenciamento dos perfis de usuários.
- Gerenciamento de especialidades.
- Vinculação de profissionais às especialidades.

### Acessibilidade

- Ajuste do tamanho das fontes.
- Recursos de contraste.
- Atalhos de navegação.
- Recursos de navegação acessível.
- Configurações destinadas a usuários com TEA.
- Avisos sonoros opcionais.

## 💻 Tecnologias utilizadas

| Tecnologia | Finalidade |
|---|---|
| PHP 8+ | Desenvolvimento back-end |
| MySQL/MariaDB | Persistência dos dados |
| HTML5 | Estrutura das interfaces |
| CSS3 | Estilização e responsividade |
| JavaScript | Interatividade e comunicação com APIs |
| Apache | Servidor web |
| XAMPP | Ambiente de desenvolvimento |
| Git | Controle de versão |
| GitHub | Repositório do projeto |

## 📁 Estrutura do projeto

- **config/** — Configurações da aplicação e banco de dados.
- **database/** — Scripts SQL, migrações e dados de demonstração.
- **includes/** — Autenticação, funções auxiliares, permissões e componentes compartilhados.
- **public/** — Interfaces públicas e áreas autenticadas.
- **public/api/** — Endpoints responsáveis pelo processamento das requisições.
- **public/assets/css/** — Estilos da aplicação.
- **public/assets/js/** — Scripts JavaScript.
- **public/assets/img/** — Recursos de imagem.
- **storage/** — Armazenamento local de documentos e anexos.
- **docs/** — Documentação técnica e roteiro de testes.
- **INSTRUCOES_PROFESSOR.md** — Guia de instalação e avaliação.
- **README.md** — Documentação principal.

## ⚙️ Instalação

1. Instale o XAMPP com PHP 8 ou superior.
2. Extraia a pasta MedConecta no diretório C:\xampp\htdocs.
3. Inicie o Apache e o MySQL.
4. Acesse http://localhost/phpmyadmin/.
5. Importe o arquivo database/instalacao_sprint_final.sql.
6. Importe o arquivo database/seed_demonstracao.sql.
7. Confira as configurações em config/database.php.
8. Acesse http://localhost/MedConecta/public/.

### Configuração do banco

- **Banco:** medconecta
- **Host:** 127.0.0.1
- **Porta padrão:** 3306
- **Charset:** utf8mb4

A porta deve corresponder à configuração do ambiente local. Durante os testes acadêmicos, foi utilizada a porta 3309.

Recomenda-se realizar a instalação em um banco exclusivo de demonstração.

## 🔑 Credenciais de demonstração

**Senha de todas as contas: MedTeste@2026**

| Perfil | E-mail |
|---|---|
| Administrador | admin@example.com |
| Paciente 1 | paciente1@example.com |
| Paciente 2 | paciente2@example.com |
| Cuidador | cuidador@example.com |
| Clínico Geral | ricardo@example.com |
| Cardiologista | mariana@example.com |
| Urologista | rafael@example.com |
| Neurologista | camila@example.com |
| Psiquiatra | bruno@example.com |
| Ortopedista | juliana@example.com |

As contas são inseridas por meio do arquivo database/seed_demonstracao.sql.

Todos os usuários são destinados exclusivamente à demonstração acadêmica.

## 📌 Regras de negócio

- O CPF informado no cadastro deve ser válido.
- Cada usuário possui permissões correspondentes ao seu perfil.
- O profissional deve possuir especialidade vinculada para disponibilização no agendamento.
- O profissional pode encerrar e reabrir atendimentos.
- O paciente pode enviar mensagens e anexos após o encerramento do atendimento.
- O profissional deve reabrir a conversa para responder novamente.
- O histórico é preservado após o encerramento e a reabertura.
- O acesso ao prontuário depende de autorização.
- O paciente pode revogar o acesso concedido.
- O cuidador autorizado pode consultar o prontuário e enviar documentos.
- O cuidador não possui permissão para editar os dados clínicos.
- As notificações podem ser marcadas como lidas.
- Os avisos sonoros são opcionais.

## 🧪 Testes realizados

| Funcionalidade | Resultado |
|---|---|
| Cadastro de paciente | Aprovado |
| Validação de CPF inválido | Aprovado |
| Login e autenticação | Aprovado |
| Agendamento de consultas | Aprovado |
| Comunicação pelo chat | Aprovado |
| Envio e download de anexos | Aprovado |
| Encerramento de atendimento | Aprovado |
| Envio de anexo após encerramento | Aprovado |
| Reabertura de atendimento | Aprovado |
| Preservação do histórico | Aprovado |
| Vinculação de cuidador | Aprovado |
| Consulta ao prontuário pelo cuidador | Aprovado |
| Envio de documentos pelo cuidador | Aprovado |
| Revogação do vínculo | Aprovado |
| Bloqueio de acesso direto após revogação | Aprovado |
| Autorização de prontuário ao profissional | Aprovado |
| Revogação de autorização | Aprovado |
| Cadastro de lembretes | Aprovado |
| Configuração de frequência | Aprovado |
| Notificação de consulta | Aprovado |
| Central de notificações | Aprovado |
| Marcação de notificações como lidas | Aprovado |
| Aviso sonoro | Aprovado |
| Redirecionamento do profissional | Aprovado |
| Página geral de acesso negado | Aprovado |
| Retorno ao painel correspondente | Aprovado |
| Disparo de lembrete de medicamento | Validação pendente |
| Notificação após período desconectado | Validação pendente |
| Envio de texto após encerramento | Validação pendente |
| Desativação de lembretes | Validação pendente |

## 🔒 Segurança e privacidade

O projeto implementa mecanismos de proteção, incluindo:

- Armazenamento de senhas por hash.
- Autenticação por sessão.
- Controle de acesso por perfil.
- Proteção CSRF.
- Consultas parametrizadas ao banco de dados.
- Validação de arquivos enviados.
- Controle de autorização e revogação.
- Consentimento no cadastro.
- Exclusão dos novos arquivos enviados do controle de versão.

Esses mecanismos não representam certificação de conformidade integral com a LGPD ou aprovação para utilização clínica em produção.

## 🤖 Utilização de inteligência artificial

Ferramentas de inteligência artificial foram utilizadas como apoio ao desenvolvimento, revisão de código, identificação de erros, documentação e elaboração de roteiros de testes.

A integração das funcionalidades e os testes apresentados foram realizados durante o desenvolvimento acadêmico.

## 📖 Documentação complementar

- INSTRUCOES_PROFESSOR.md
- docs/testes_sprint_final.md
- database/instalacao_sprint_final.sql
- database/migration_sprint_final.sql
- database/seed_demonstracao.sql

## ⚠️ Observações

O MedConecta é um projeto acadêmico e não substitui atendimento médico.

Os lembretes são disponibilizados dentro da plataforma e não substituem alarmes externos.

Utilize exclusivamente dados fictícios durante a avaliação.

## 🔗 Repositório

https://github.com/wandersonfillipy-dotcom/MedConecta

---

**MedConecta — Cuidado que conecta.**

Faculdade SENAC-DF · Análise e Desenvolvimento de Sistemas · 2026.