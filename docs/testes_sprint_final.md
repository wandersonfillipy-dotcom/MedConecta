# MedConecta — roteiro de testes da Sprint Final

Base: commit 8cd2101. Estado: implementação candidata, ainda não homologada. Repetir testes no XAMPP com MariaDB 10.4 e contas/dados inteiramente fictícios. Para banco existente, exportar backup antes da migração e confirmar autorização do responsável pela máquina. Não alterar bancos da biblioteca.

| Requisito | Teste | Resultado esperado | Resultado real |
|---|---|---|---|
| RF08 | Médico encerra; paciente envia texto e anexo | Mensagem persistida, status permanece encerrado | Pendente |
| RF08 | Médico recebe aviso; abre e reabre conversa | Histórico preservado, botão volta a permitir resposta | Pendente |
| RF08/RF13 | Médico responde; paciente abre painel | Aviso e contador em ambos os perfis | Pendente |
| RF08/RF13 | Abrir conversa com mensagens pendentes | Mensagens exibidas ficam lidas; contador reduz | Pendente |
| RF08 | Outro paciente tenta consultar conversa/reabrir | Acesso negado | Pendente |
| RF09–RF11 | Navegação por teclado, contraste, fonte e Modo TEA | Interface utilizável; avisos sem som por padrão | Pendente |
| RF12 | Paciente autoriza cuidador pelo e-mail cadastrado | Cuidador lista paciente, consulta e envia documento | Pendente |
| RF12 | Paciente revoga cuidador; repetir URL de prontuário e arquivo | Acesso negado após revogação | Pendente |
| RF16 | Paciente autoriza profissional; profissional consulta prontuário | Acesso somente de leitura, sem edição | Pendente |
| RF16 | Revogar profissional; repetir URL e download | Acesso negado | Pendente |
| RF13 | Cadastrar lembrete de horário e abrir plataforma após vencer | Notificação visível sem duplicação | Pendente |
| RF13 | Consulta nas próximas 24 horas / alteração da consulta | Aviso no painel do paciente | Pendente |
| RNF | Validar PHP, JS, SQL e perfis em instalação limpa | Sem erro de sintaxe ou falha de integração | Pendente (arquivos novos PHP/JS passaram na verificação de sintaxe) |

RF14/RF15: enunciados originais do MedConecta ainda não fornecidos; não declarar conclusão. RF12: autorização pelo paciente autenticado é implementação acadêmica; validação de identidade/representação legal externa não implementada. As notificações são internas, com consulta periódica a cada 5 segundos quando a página está visível; lembretes são gerados ao acessar a aplicação, não são alarmes garantidos com o navegador fechado. Eventos anteriores à migração não geram aviso retroativo. Não publicar arquivos enviados por usuários, nem dados clínicos reais. Revisar política de acesso administrativo do chat e hospedagem com raiz pública/HTTPS antes de uso externo. Não há homologação clínica.

## Registro para relatório no Moodle

- Grupo: MedConecta — Laboratório de Inovação IV — Faculdade SENAC-DF.
- Professor: Paulo Syllos (conforme Sprint 8).
- Objetivo: consolidar RF08, RF12, RF13 e autorização do prontuário; revisar requisitos anteriores e documentação.
- Evidências: registrar commit definitivo, branch e capturas reais dos testes acima; não inventar evidências.
- Participação: preencher com as contribuições efetivas de cada integrante após a validação do grupo.
- Uso de IA: apoio à análise, geração de código, revisão de sintaxe e documentação; validação funcional pendente.
