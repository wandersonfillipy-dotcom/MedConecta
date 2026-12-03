<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

exigir_perfil(['administrador']);

$tituloPagina = 'Administração';

$usuarios = [];
$convenios = [];
$erro = '';

try {
    $pdo = db();

    $usuarios = $pdo->query(
        'SELECT id, nome, email, telefone, perfil, created_at
         FROM pacientes
         ORDER BY nome ASC'
    )->fetchAll();

    $convenios = $pdo->query(
        'SELECT id, nome, descricao, ativo, created_at
         FROM convenios
         ORDER BY nome ASC'
    )->fetchAll();

} catch (Throwable $e) {
    $erro = 'Não foi possível carregar os dados administrativos.';
}

require dirname(__DIR__) . '/includes/header.php';
?>

<style>
    .admin-dashboard {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 18px;
        margin: 24px 0;
    }

    .admin-section {
        margin-top: 24px;
        padding: 24px;
        min-width: 0;
    }

    .admin-section h2 {
        margin-top: 0;
        margin-bottom: 10px;
    }

    .admin-section .subtitle {
        margin-bottom: 22px;
    }

    .admin-section .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .admin-section .form-perfil {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        min-width: 190px;
    }

    .admin-section .form-perfil select {
        flex: 1;
        min-width: 130px;
        max-width: 210px;
    }

    .admin-section .btn-sm {
        width: auto;
        min-height: 34px;
        padding: 7px 12px;
        font-size: 13px;
    }

    .admin-especialidades-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 18px;
        max-width: 850px;
    }

    .admin-especialidades-grid .form-group {
        margin-bottom: 0;
    }

    #profissional-selecao {
        width: 100%;
        max-width: 520px;
        min-height: 42px;
        padding: 9px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: #fff;
        font-size: 14px;
    }

    #lista-especialidades-profissional {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 10px;
        margin-top: 10px;
    }

    #lista-especialidades-profissional .especialidade-item {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        padding: 12px;
        border: 1px solid #e1e5eb;
        border-radius: 8px;
        background: #fff;
        cursor: pointer;
        font-size: 14px;
        transition: border-color .15s, background .15s;
    }

    #lista-especialidades-profissional .especialidade-item:has(input:checked) {
        border-color: #2563eb;
        background: #eff6ff;
    }

    #lista-especialidades-profissional input[type="checkbox"] {
        width: 16px;
        height: 16px;
        margin: 0;
        flex-shrink: 0;
        accent-color: #2563eb;
    }

    .admin-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 20px;
    }

    #salvar-especialidades {
        width: auto;
        min-width: 165px;
        min-height: 40px;
        padding: 9px 16px;
        font-size: 14px;
        border-radius: 8px;
    }

    #salvar-especialidades:disabled {
        opacity: .65;
        cursor: wait;
    }

    .admin-status {
        display: none;
        margin: 16px 0;
        padding: 12px 14px;
        border-radius: 8px;
        font-size: 14px;
    }

    .admin-status.show {
        display: block;
    }

    .admin-status.success {
        color: #166534;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
    }

    .admin-status.error {
        color: #991b1b;
        background: #fef2f2;
        border: 1px solid #fecaca;
    }

    .admin-status.info {
        color: #1e40af;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
    }

    @media (max-width: 600px) {
        .admin-section {
            padding: 16px;
        }

        #lista-especialidades-profissional {
            grid-template-columns: 1fr;
        }

        #salvar-especialidades {
            width: 100%;
        }
    }
</style>

<?php require dirname(__DIR__) . '/includes/indicadores_admin.php'; ?>

<section class="section">
    <div class="container">

        <h1>Painel administrativo</h1>

        <p class="subtitle">
            Gerenciamento de usuários, perfis de acesso e convênios.
        </p>

        <div id="admin-feedback"
             class="admin-status"
             role="status"
             aria-live="polite"></div>

        <?php if ($erro !== ''): ?>
            <div class="feedback show error" role="alert">
                <?= e($erro) ?>
            </div>
        <?php endif; ?>

        <div class="admin-dashboard">

            <article class="card">
                <h2>Usuários cadastrados</h2>
                <p><strong><?= count($usuarios) ?></strong></p>
            </article>

            <article class="card">
                <h2>Convênios cadastrados</h2>
                <p><strong><?= count($convenios) ?></strong></p>
            </article>

        </div>

        <section class="card admin-section">

            <div class="card-header-row">
                <h2>Usuários</h2>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Telefone</th>
                            <th>Perfil</th>
                            <th>Data do cadastro</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (!$usuarios): ?>
                        <tr>
                            <td colspan="6">Nenhum usuário cadastrado.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td><?= (int) $usuario['id'] ?></td>
                                <td><?= e($usuario['nome']) ?></td>
                                <td><?= e($usuario['email']) ?></td>
                                <td><?= e($usuario['telefone']) ?></td>
                                <td>
                                    <form class="form-perfil">
                                        <input type="hidden"
                                               name="csrf"
                                               value="<?= e(csrf_token()) ?>">

                                        <input type="hidden"
                                               name="usuario_id"
                                               value="<?= (int) $usuario['id'] ?>">

                                        <select name="perfil"
                                                aria-label="Perfil de <?= e($usuario['nome']) ?>">
                                            <option value="paciente"
                                                <?= $usuario['perfil'] === 'paciente' ? 'selected' : '' ?>>
                                                Paciente
                                            </option>
                                            <option value="profissional"
                                                <?= $usuario['perfil'] === 'profissional' ? 'selected' : '' ?>>
                                                Profissional
                                            </option>
                                            <option value="cuidador"
                                                <?= $usuario['perfil'] === 'cuidador' ? 'selected' : '' ?>>
                                                Cuidador
                                            </option>
                                            <option value="administrador"
                                                <?= $usuario['perfil'] === 'administrador' ? 'selected' : '' ?>>
                                                Administrador
                                            </option>
                                        </select>

                                        <button type="submit"
                                                class="btn btn-primary btn-sm">
                                            Salvar
                                        </button>
                                    </form>
                                </td>
                                <td><?= e($usuario['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card admin-section" id="secao-especialidades">

            <h2>Profissionais e especialidades</h2>

            <p class="subtitle">
                Selecione um profissional e marque as especialidades
                que estarão disponíveis para agendamento.
            </p>

            <div id="feedback-profissionais"
                 class="admin-status"
                 role="status"
                 aria-live="polite"></div>

            <div class="admin-especialidades-grid">

                <div class="form-group">
                    <label for="profissional-selecao">Profissional</label>
                    <select id="profissional-selecao">
                        <option value="">Carregando profissionais...</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Especialidades disponíveis</label>
                    <div id="lista-especialidades-profissional">
                        Carregando especialidades...
                    </div>
                </div>

            </div>

            <div class="admin-actions">
                <button type="button"
                        id="salvar-especialidades"
                        class="btn btn-primary"
                        disabled>
                    Salvar especialidades
                </button>
            </div>

        </section>

        <section class="card admin-section">

            <div class="card-header-row">
                <h2>Convênios</h2>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th>Situação</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (!$convenios): ?>
                        <tr>
                            <td colspan="4">Nenhum convênio cadastrado.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($convenios as $convenio): ?>
                            <tr>
                                <td><?= (int) $convenio['id'] ?></td>
                                <td><?= e($convenio['nome']) ?></td>
                                <td><?= e($convenio['descricao']) ?></td>
                                <td>
                                    <?= (int) $convenio['ativo'] === 1
                                        ? 'Ativo'
                                        : 'Inativo' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </section>

    </div>

</section>

<script>
(() => {
    const urlPerfil = <?= json_encode(url('api/admin_perfil.php')) ?>;
    const urlProfissionais = <?= json_encode(url('api/admin_profissionais.php')) ?>;
    const csrfToken = <?= json_encode(csrf_token()) ?>;

    const feedbackAdmin = document.getElementById('admin-feedback');
    const seletor = document.getElementById('profissional-selecao');
    const lista = document.getElementById('lista-especialidades-profissional');
    const feedback = document.getElementById('feedback-profissionais');
    const botao = document.getElementById('salvar-especialidades');

    let profissionais = [];
    let especialidades = [];
    let vinculos = [];
    let carregado = false;

    function mostrarMensagem(elemento, texto, tipo) {
        elemento.textContent = texto;
        elemento.className = 'admin-status show ' + tipo;
    }

    async function lerResposta(resposta) {
        const texto = await resposta.text();

        let dados;
        try {
            dados = JSON.parse(texto);
        } catch (erro) {
            throw new Error(
                'O servidor não retornou JSON válido. Verifique a rota da API e os erros do PHP.'
            );
        }

        if (!resposta.ok || dados.ok !== true) {
            throw new Error(
                dados.erro || 'A solicitação não pôde ser concluída.'
            );
        }

        return dados;
    }

    // Alteração de perfil de usuário.
    document.querySelectorAll('.form-perfil').forEach(form => {
        form.addEventListener('submit', async event => {
            event.preventDefault();

            const botaoForm = form.querySelector('button');
            const textoOriginal = botaoForm.textContent;
            botaoForm.disabled = true;
            botaoForm.textContent = 'Salvando...';

            try {
                const resposta = await fetch(urlPerfil, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { Accept: 'application/json' }
                });

                const dados = await lerResposta(resposta);

                mostrarMensagem(
                    feedbackAdmin,
                    dados.mensagem || 'Perfil atualizado com sucesso.',
                    'success'
                );

                // Atualiza a lista de profissionais se um perfil foi alterado.
                await carregarProfissionais();
            } catch (erro) {
                mostrarMensagem(feedbackAdmin, erro.message, 'error');
            } finally {
                botaoForm.disabled = false;
                botaoForm.textContent = textoOriginal;
            }
        });
    });

    function renderizarEspecialidades() {
        lista.replaceChildren();

        if (!especialidades.length) {
            lista.textContent = 'Nenhuma especialidade ativa cadastrada.';
            return;
        }

        const profissionalId = Number(seletor.value);
        const selecionadas = vinculos
            .filter(v => Number(v.profissional_id) === profissionalId)
            .map(v => Number(v.especialidade_id));

        especialidades.forEach(especialidade => {
            const rotulo = document.createElement('label');
            rotulo.className = 'especialidade-item';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'especialidades[]';
            checkbox.value = especialidade.id;
            checkbox.checked = selecionadas.includes(Number(especialidade.id));

            const texto = document.createElement('span');
            texto.textContent = especialidade.nome;

            rotulo.append(checkbox, texto);
            lista.appendChild(rotulo);
        });
    }

    async function carregarProfissionais() {
        botao.disabled = true;
        carregado = false;

        try {
            const resposta = await fetch(urlProfissionais, {
                method: 'GET',
                headers: { Accept: 'application/json' },
                cache: 'no-store'
            });

            const dados = await lerResposta(resposta);

            profissionais = Array.isArray(dados.profissionais)
                ? dados.profissionais
                : [];

            especialidades = Array.isArray(dados.especialidades)
                ? dados.especialidades
                : [];

            vinculos = Array.isArray(dados.vinculos)
                ? dados.vinculos
                : [];

            const valorAnterior = seletor.value;
            seletor.replaceChildren();

            const opcaoInicial = document.createElement('option');
            opcaoInicial.value = '';
            opcaoInicial.textContent = 'Selecione um profissional';
            seletor.appendChild(opcaoInicial);

            profissionais.forEach(profissional => {
                const opcao = document.createElement('option');
                opcao.value = profissional.id;
                opcao.textContent = profissional.email
                    ? profissional.nome + ' — ' + profissional.email
                    : profissional.nome;
                seletor.appendChild(opcao);
            });

            if (profissionais.some(p => String(p.id) === valorAnterior)) {
                seletor.value = valorAnterior;
            } else if (profissionais.length === 1) {
                seletor.value = String(profissionais[0].id);
            }

            renderizarEspecialidades();
            carregado = true;
            botao.disabled = profissionais.length === 0;

            if (!profissionais.length) {
                mostrarMensagem(
                    feedback,
                    'Nenhum usuário tem o perfil Profissional. Altere o perfil na tabela Usuários.',
                    'info'
                );
            } else if (!especialidades.length) {
                mostrarMensagem(
                    feedback,
                    'Não há especialidades ativas cadastradas.',
                    'error'
                );
            } else {
                feedback.className = 'admin-status';
                feedback.textContent = '';
            }

        } catch (erro) {
            seletor.replaceChildren();

            const opcao = document.createElement('option');
            opcao.value = '';
            opcao.textContent = 'Falha ao carregar profissionais';
            seletor.appendChild(opcao);

            lista.textContent = 'Não foi possível carregar as especialidades.';
            mostrarMensagem(feedback, erro.message, 'error');
            botao.disabled = true;
        }
    }

    seletor.addEventListener('change', renderizarEspecialidades);

    botao.addEventListener('click', async () => {
        const profissionalId = Number(seletor.value);

        if (!carregado) {
            mostrarMensagem(
                feedback,
                'Aguarde o carregamento dos dados antes de salvar.',
                'error'
            );
            return;
        }

        if (!profissionalId) {
            mostrarMensagem(feedback, 'Selecione um profissional.', 'error');
            return;
        }

        const selecionadas = Array.from(
            lista.querySelectorAll('input[name="especialidades[]"]:checked')
        ).map(input => Number(input.value));

        const textoOriginal = 'Salvar especialidades';
        botao.disabled = true;
        botao.textContent = 'Salvando...';

        try {
            const resposta = await fetch(urlProfissionais, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json'
                },
                body: JSON.stringify({
                    csrf: csrfToken,
                    profissional_id: profissionalId,
                    especialidades: selecionadas
                })
            });

            const dados = await lerResposta(resposta);

            // Confirma os vínculos novamente no servidor após salvar.
            mostrarMensagem(
                feedback,
                dados.mensagem || 'Especialidades salvas com sucesso.',
                'success'
            );

            await carregarProfissionais();
            seletor.value = String(profissionalId);
            renderizarEspecialidades();

        } catch (erro) {
            mostrarMensagem(feedback, erro.message, 'error');
        } finally {
            botao.textContent = textoOriginal;
            botao.disabled = !carregado || profissionais.length === 0;
        }
    });

    carregarProfissionais();
})();
</script>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
```