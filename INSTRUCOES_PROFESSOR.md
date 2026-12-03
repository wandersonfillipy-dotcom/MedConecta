\# MEDCONECTA — INSTRUÇÕES PARA AVALIAÇÃO



\## 1. Identificação do projeto



\- \*\*Projeto:\*\* MedConecta

\- \*\*Instituição:\*\* Faculdade de Inovação e Tecnologia SENAC-DF

\- \*\*Curso:\*\* Análise e Desenvolvimento de Sistemas

\- \*\*Semestre:\*\* 4º semestre — 2026

\- \*\*Turma:\*\* A — Noturno

\- \*\*Professor:\*\* Paulo Syllos

\- \*\*Entrega:\*\* Sprint Final



\## 2. Tecnologias utilizadas



\- PHP

\- MySQL/MariaDB

\- HTML5

\- CSS3

\- JavaScript

\- Apache

\- XAMPP

\- Git e GitHub



\## 3. Instalação do sistema



1\. Instalar o XAMPP.

2\. Extrair a pasta MedConecta dentro do diretório C:\\xampp\\htdocs.

3\. Iniciar o Apache e o MySQL no painel do XAMPP.

4\. Acessar http://localhost/phpmyadmin/.

5\. Importar o arquivo database/instalacao\_sprint\_final.sql.

6\. Importar o arquivo database/seed\_demonstracao.sql.

7\. Conferir as configurações de conexão no arquivo config/database.php.

8\. Acessar http://localhost/MedConecta/public/.



O banco de dados utilizado é medconecta.



A porta padrão do MySQL é 3306. Caso a instalação utilize outra porta, como 3309, ajustar o arquivo config/database.php.



Os arquivos SQL devem ser importados preferencialmente em um ambiente novo de demonstração.



\## 4. Usuários disponíveis para avaliação



Todas as contas abaixo possuem a senha de demonstração:



\*\*MedTeste@2026\*\*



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



Os usuários e especialidades são cadastrados automaticamente por meio do arquivo seed\_demonstracao.sql.



\## 5. Endereços de acesso



\- Login: http://localhost/MedConecta/public/login.php

\- Paciente: http://localhost/MedConecta/public/dashboard.php

\- Profissional: http://localhost/MedConecta/public/profissional.php

\- Cuidador: http://localhost/MedConecta/public/cuidador.php

\- Administrador: http://localhost/MedConecta/public/admin.php



Cada área exige autenticação e o perfil correspondente.



\## 6. Roteiro de testes



\### Teste 01 — Cadastro e autenticação



\- Realizar cadastro de paciente.

\- Verificar validação de CPF.

\- Testar campos obrigatórios.

\- Realizar login e logout.

\- Testar credenciais inválidas.



\### Teste 02 — Agendamento



\- Entrar como paciente.

\- Selecionar um profissional.

\- Verificar a especialidade vinculada.

\- Selecionar local, data e horário.

\- Confirmar o agendamento.

\- Consultar o agendamento na área do paciente.



\### Teste 03 — Chat e atendimento



\- Entrar como paciente.

\- Abrir o chat de uma consulta.

\- Enviar mensagem ao profissional.

\- Entrar como profissional em uma janela anônima.

\- Responder ao paciente.

\- Enviar e baixar arquivos.

\- Encerrar o atendimento.

\- Verificar o bloqueio de resposta do profissional.

\- Enviar uma mensagem ou anexo pelo paciente após o encerramento.

\- Reabrir o atendimento pelo profissional.

\- Verificar a preservação do histórico.



\### Teste 04 — Acessibilidade



\- Testar alteração do tamanho das fontes.

\- Testar contraste.

\- Verificar atalhos de navegação.

\- Verificar as opções de acessibilidade destinadas aos usuários com TEA.



\### Teste 05 — Perfil do cuidador (RF12)



\- Entrar como paciente.

\- Acessar Autorizações.

\- Selecionar o perfil Cuidador.

\- Autorizar cuidador@example.com.

\- Entrar como cuidador.

\- Consultar o prontuário autorizado.

\- Enviar um documento de demonstração.

\- Revogar o vínculo pela conta do paciente.

\- Verificar o bloqueio de acesso, inclusive pela URL direta.



\### Teste 06 — Lembretes (RF13)



\- Entrar como paciente.

\- Acessar Lembretes.

\- Cadastrar uma descrição.

\- Configurar horário e frequência.

\- Consultar os lembretes ativos.

\- Testar o recebimento da notificação.

\- Testar a desativação do lembrete.



\### Teste 07 — Autorização de prontuário (RF16)



\- Entrar como paciente.

\- Preencher os dados clínicos do prontuário.

\- Autorizar ricardo@example.com.

\- Entrar como profissional.

\- Consultar o prontuário autorizado.

\- Verificar a restrição de edição.

\- Revogar a autorização.

\- Verificar o bloqueio do acesso.



\### Teste 08 — Notificações



\- Enviar mensagens entre paciente e profissional.

\- Verificar o contador de notificações.

\- Consultar o histórico.

\- Marcar notificações como lidas.

\- Ativar e desativar o aviso sonoro.

\- Verificar notificações de encerramento e reabertura.

\- Verificar lembretes de consultas.



\## 7. Segurança e privacidade



O sistema possui controle de acesso por perfil, validação de formulários, proteção CSRF, armazenamento de senhas por hash e controle de autorizações para consulta de prontuários.



Os arquivos enviados durante os testes não devem ser adicionados ao repositório Git.



As contas disponibilizadas são destinadas exclusivamente à demonstração acadêmica. Não utilizar informações clínicas ou dados pessoais reais.



\## 8. Observações



O MedConecta é um projeto acadêmico e não substitui atendimento médico.



Os lembretes e notificações são disponibilizados dentro da plataforma e não substituem alarmes externos.



Para testar a comunicação entre paciente e profissional simultaneamente, utilizar uma janela normal e outra anônima do navegador.



O roteiro inclui testes já realizados e testes complementares de avaliação. A aprovação integral de segurança, acessibilidade e funcionamento em produção não faz parte da validação acadêmica realizada.



\## 9. Repositório



https://github.com/wandersonfillipy-dotcom/MedConecta

