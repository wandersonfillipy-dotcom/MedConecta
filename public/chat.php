<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

exigir_perfil(['paciente', 'profissional', 'administrador']);

$usuario = usuario_logado();

if (!$usuario) {
    header('Location: ' . url('login.php'));
    exit;
}

$tituloPagina = 'Chat da consulta';

require dirname(__DIR__) . '/includes/header.php';
?>

<section class="section">
  <div class="container chat-page">

    <a
      class="btn btn-ghost"
      href="<?= e(url(
          ($usuario['perfil'] ?? '') === 'profissional'
              ? 'profissional.php'
              : 'dashboard.php'
      )) ?>"
      style="margin-bottom:1rem"
    >
      ← Voltar
    </a>

    <h1>Chat da consulta</h1>

    <p class="subtitle">
      Converse com o profissional responsável pelo seu atendimento.
    </p>

    <div
      id="chat-feedback"
      class="feedback"
      role="alert"
      aria-live="polite"
    ></div>

    <section class="card chat-card" aria-label="Conversa da consulta">

      <header class="chat-topo">
        <div class="chat-profissional">
          <div class="chat-avatar" aria-hidden="true">💬</div>

          <div>
            <h2 id="chat-titulo">Carregando conversa...</h2>
            <p id="chat-subtitulo">Aguarde enquanto buscamos os dados.</p>
          </div>
        </div>

        <span id="chat-status" class="chat-status">
          Carregando
        </span>
        <?php if (($usuario['perfil'] ?? '') === 'profissional'): ?>
          <button
            id="chat-btn-encerrar"
            type="button"
            class="btn btn-ghost"
            hidden
            style="color:#b42318;border:1px solid #b42318;"
          >
            Encerrar atendimento
          </button>
          <button id="chat-btn-reabrir" type="button" class="btn btn-primary" hidden>Reabrir atendimento</button>
        <?php endif; ?>
      </header>

      <aside class="chat-aviso" role="note">
        <span aria-hidden="true">ℹ️</span>
        <div>
          <strong>Importante</strong>
          <p>
            Este chat não substitui uma consulta médica e não deve ser
            utilizado para emergências. Em uma emergência, procure um
            serviço de urgência ou ligue para o SAMU (192).
          </p>
        </div>
      </aside>

      <div
        id="chat-mensagens"
        class="chat-mensagens"
        role="log"
        aria-live="polite"
        aria-relevant="additions text"
        aria-label="Histórico de mensagens"
      >
        <div class="chat-carregando">Carregando mensagens...</div>
      </div>

      <form id="chat-formulario" class="chat-formulario" hidden>
        <div class="chat-formulario-linha">
          <div style="flex:1;min-width:0">
            <label class="sr-only" for="chat-campo">
              Digite uma mensagem ou escreva uma legenda para o anexo
            </label>

            <textarea
              id="chat-campo"
              class="chat-campo-mensagem"
              name="mensagem"
              rows="2"
              maxlength="2000"
              placeholder="Escreva sua mensagem ou legenda..."
            ></textarea>

            <div class="chat-contador">
              <span id="chat-contagem">0</span>/2000 caracteres
            </div>
          </div>
        </div>

        <div class="chat-anexo-controles">
          <div class="chat-anexo-selecao">
            <input
              type="file"
              id="chat-anexo"
              name="anexo"
              accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp"
              hidden
            >

            <label
              for="chat-anexo"
              id="chat-anexo-botao"
              class="btn btn-ghost"
              role="button"
              tabindex="0"
            >
              <span aria-hidden="true">📎</span>
              Anexar arquivo
            </label>

            <span
              id="chat-anexo-nome"
              class="chat-anexo-nome"
              aria-live="polite"
            >
              Nenhum arquivo selecionado
            </span>
          </div>

          <button
            id="chat-enviar"
            type="submit"
            class="btn btn-primary"
          >
            Enviar
          </button>
        </div>

        <p class="chat-anexo-ajuda">
          Formatos permitidos: PDF, JPG, PNG e WEBP. Tamanho máximo: 10 MB.
        </p>
      </form>

      <div id="chat-encerrado" class="chat-encerrado-aviso" hidden>
        <?= ($usuario['perfil'] ?? '') === 'paciente' ? 'Atendimento encerrado. Você ainda pode enviar mensagens e anexos; aguarde a resposta do profissional.' : 'Atendimento encerrado. Reabra a conversa para responder ao paciente.' ?>
      </div>

    </section>
  </div>
</section>

<style>
  .chat-anexo-controles {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    flex-wrap: wrap;
    margin-top: 0.75rem;
  }

  .chat-anexo-selecao {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
    min-width: 0;
  }

  .chat-anexo-nome {
    font-size: 0.875rem;
    overflow-wrap: anywhere;
    color: var(--text-secondary, #555);
  }

  .chat-anexo-ajuda {
    font-size: 0.8rem;
    margin: 0.5rem 0 0;
    opacity: 0.8;
  }

  .chat-anexo-mensagem {
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-top: 0.65rem;
    padding: 0.7rem;
    border: 1px solid var(--border-color, #ddd);
    border-radius: 0.65rem;
    overflow-wrap: anywhere;
  }

  .chat-anexo-mensagem a {
    overflow-wrap: anywhere;
    word-break: break-word;
  }

  @media (max-width: 520px) {
    .chat-anexo-controles {
      align-items: stretch;
    }

    .chat-anexo-controles > button {
      width: 100%;
    }
  }
  #chat-btn-encerrar[hidden], #chat-btn-reabrir[hidden], #chat-formulario[hidden], #chat-encerrado[hidden] {
    display: none !important;
  }
</style>

<style id="mc-ajuste-chat">
#chat-mensagens {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

#chat-mensagens .chat-mensagem {
    display: flex;
    width: 100%;
    min-width: 0;
}

#chat-mensagens .chat-mensagem-minha {
    justify-content: flex-end;
}

#chat-mensagens .chat-mensagem-outra {
    justify-content: flex-start;
}

#chat-mensagens .chat-balao {
    width: fit-content;
    max-width: 80%;
    min-width: 0;
    padding: 16px;
    border-radius: 14px;
    overflow-wrap: anywhere;
}

#chat-mensagens .chat-mensagem-minha .chat-balao {
    background: #d9f3ec;
    color: #174b43;
    border: 1px solid #b7ded3;
    border-bottom-right-radius: 4px;
}

#chat-mensagens .chat-mensagem-outra .chat-balao {
    border-bottom-left-radius: 4px;
}

#chat-mensagens .chat-horario {
    display: block;
    text-align: right;
    margin-top: 8px;
}

#chat-status.chat-status-encerrado {
    color: #b42318;
}

@media (max-width: 600px) {
    #chat-mensagens .chat-balao {
        max-width: 92%;
    }
}

@media (forced-colors: active) {
    #chat-mensagens .chat-balao {
        background: Canvas;
        color: CanvasText;
        border: 1px solid CanvasText;
    }
}
</style>
<style id="mc-alinhamento-chat">
#chat-mensagens .chat-mensagem-minha {
    align-self: flex-end !important;
    margin-left: auto !important;
    margin-right: 0 !important;
}

#chat-mensagens .chat-mensagem-minha .chat-balao {
    margin-left: auto !important;
}

#chat-mensagens .chat-mensagem-outra {
    align-self: flex-start !important;
    margin-right: auto !important;
}
</style>
<script>
  window.MedConectaChat = {
    consultaId: <?= json_encode(
        filter_input(INPUT_GET, 'consulta_id', FILTER_VALIDATE_INT) ?: 0
    ) ?>,
    apiUrl: <?= json_encode(url('api/chat.php')) ?>,
    csrfToken: <?= json_encode(csrf_token()) ?>,
    usuarioId: <?= json_encode((int) $usuario['id']) ?>,
    perfil: <?= json_encode((string) $usuario['perfil']) ?>
  };
</script>

<script src="<?= e(url('assets/js/chat.js')) ?>?v=final1" defer></script>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
