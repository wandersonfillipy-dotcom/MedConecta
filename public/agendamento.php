<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

exigir_login();

$tituloPagina = 'Agendamento';

$pdo = db();

// Busca profissionais e especialidades cadastradas no MySQL.
$sql = "
    SELECT
        p.id AS profissional_id,
        p.nome AS medico,
        e.id AS especialidade_id,
        e.nome AS especialidade
    FROM profissional_especialidades pe
    INNER JOIN pacientes p
        ON p.id = pe.profissional_id
    INNER JOIN especialidades e
        ON e.id = pe.especialidade_id
    WHERE p.perfil = 'profissional'
      AND e.ativo = 1
    ORDER BY p.nome, e.nome
";

$profissionais = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

require dirname(__DIR__) . '/includes/header.php';
?>

<section class="section">
    <div class="container container-narrow">

        <h1>Agendar consulta</h1>

        <form
            id="form-agendamento"
            class="form-card form-large"
            novalidate
        >

            <!-- Token de segurança -->
            <input
                type="hidden"
                name="csrf"
                value="<?= e(csrf_token()) ?>"
            >

            <!-- IDs enviados ao banco de dados -->
            <input
                type="hidden"
                id="profissional_id"
                name="profissional_id"
                value=""
            >

            <input
                type="hidden"
                id="especialidade_id"
                name="especialidade_id"
                value=""
            >

            <!-- MÉDICO -->
            <div class="form-group">

                <label for="medico">
                    Nome do médico
                </label>

                <select
                    id="medico"
                    name="medico"
                    class="input-large"
                    required
                    aria-required="true"
                >

                    <option value="">
                        Selecione um médico...
                    </option>

                    <?php foreach ($profissionais as $profissional): ?>

                        <option
                            value="<?= (int) $profissional['profissional_id'] ?>"
                            data-esp-id="<?= (int) $profissional['especialidade_id'] ?>"
                            data-esp-nome="<?= e($profissional['especialidade']) ?>"
                        >
                            <?= e($profissional['medico']) ?>
                            —
                            <?= e($profissional['especialidade']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- ESPECIALIDADE -->
            <div class="form-group">

                <label for="especialidade">
                    Especialidade
                </label>

                <input
                    type="text"
                    id="especialidade"
                    name="especialidade"
                    class="input-large"
                    required
                    readonly
                    aria-readonly="true"
                    value=""
                >

            </div>

            <!-- LOCAL -->
            <div class="form-group">

                <label for="local">
                    Local
                </label>

                <select
                    id="local"
                    name="local"
                    class="input-large"
                >

                    <option value="MedConecta — Telemedicina (online)">
                        Telemedicina (online)
                    </option>

                    <option value="Clínica SENAC">
                        Clínica SENAC
                    </option>

                    <option value="Laboratório Parceiro — Unidade Centro">
                        Laboratório — Unidade Centro
                    </option>

                </select>

            </div>

            <!-- DATA E HORÁRIO -->
            <div class="form-group">

                <label for="data_hora">
                    Data e horário
                </label>

                <input
                    type="datetime-local"
                    id="data_hora"
                    name="data_hora"
                    class="input-large"
                    required
                    aria-required="true"
                >

            </div>

            <!-- VALIDAÇÃO -->
            <div
                id="form-feedback"
                class="feedback"
                role="alert"
                aria-live="polite"
            ></div>

            <button
                type="submit"
                class="btn btn-primary btn-xl btn-block"
            >
                Confirmar agendamento
            </button>

        </form>

        <!-- CONFIRMAÇÃO -->
        <div
            id="confirmacao-agendamento"
            class="confirmacao-card hidden"
            role="status"
            aria-live="polite"
        >

            <h2>✓ Consulta confirmada!</h2>

            <p id="confirmacao-texto"></p>

        </div>

        <!-- MINHAS CONSULTAS -->
        <section
            class="card mt-lg"
            aria-labelledby="minhas-consultas"
        >

            <h2 id="minhas-consultas">
                Minhas consultas
            </h2>

            <div id="cancelamento-feedback" class="feedback"
                 role="status" aria-live="polite" aria-atomic="true"
                 tabindex="-1"></div>
            <div id="agenda-lista"></div>

        </section>

    </div>
</section>

<!-- ASSOCIAÇÃO ENTRE MÉDICO E ESPECIALIDADE -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const selectMedico =
        document.getElementById('medico');

    const inputEspecialidade =
        document.getElementById('especialidade');

    const inputProfissionalId =
        document.getElementById('profissional_id');

    const inputEspecialidadeId =
        document.getElementById('especialidade_id');

    if (
        !selectMedico ||
        !inputEspecialidade ||
        !inputProfissionalId ||
        !inputEspecialidadeId
    ) {
        return;
    }

    function atualizarEspecialidade() {

        const opcaoSelecionada =
            selectMedico.options[selectMedico.selectedIndex];

        if (!opcaoSelecionada || !opcaoSelecionada.value) {

            inputEspecialidade.value = '';
            inputProfissionalId.value = '';
            inputEspecialidadeId.value = '';

            return;
        }

        // Identifica o profissional selecionado.
        const profissionalId = opcaoSelecionada.value;

        // Identifica a especialidade vinculada no MySQL.
        const especialidadeId =
            opcaoSelecionada.getAttribute('data-esp-id') || '';

        const especialidadeNome =
            opcaoSelecionada.getAttribute('data-esp-nome') || '';

        // Preenche os campos do formulário.
        inputProfissionalId.value = profissionalId;
        inputEspecialidadeId.value = especialidadeId;
        inputEspecialidade.value = especialidadeNome;
    }

    selectMedico.addEventListener(
        'change',
        atualizarEspecialidade
    );

    atualizarEspecialidade();

});
</script>

<?php
require dirname(__DIR__) . '/includes/footer.php';
?>