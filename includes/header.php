<?php

$cfg = app_config();
$paginaAtual = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$usuario = usuario_logado();

// Fixamos a "Minha área" sempre no dashboard pessoal (prontuário)
// Assim o administrador acessa sua saúde em "Minha área" e o sistema em "Administração"
$paginaArea = ($usuario['perfil'] ?? '') === 'profissional'
    ? 'profissional.php'
    : 'dashboard.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">

  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
  >

  <meta
    name="description"
    content="MedConecta - Cuidado que conecta. Agende consultas e acesse seus documentos médicos."
  >

  <title>
    <?= e($tituloPagina ?? $cfg['nome']) ?> | <?= e($cfg['nome']) ?>
  </title>

  <link
    rel="stylesheet"
    href="<?= e(url('assets/css/style.css')) ?>?v=4"
  >

  <link
    rel="stylesheet"
    href="<?= e(url('assets/css/acessibilidade.css')) ?>?v=1"
  >

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link
    rel="preconnect"
    href="https://fonts.gstatic.com"
    crossorigin
  >

  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
  >

  <!-- Correções Visuais (Cabeçalho e Tabela de Administração) -->
  <style>
    /* Alinha corretamente os elementos da direita no cabeçalho */
    .header-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: nowrap;
    }
    .busca-header {
        display: flex;
        align-items: center;
        margin: 0;
    }
    .busca-header input {
        margin-bottom: 0; 
        padding: 6px 12px;
    }
    .user-pill {
        white-space: nowrap;
    }

    /* Ajusta os formulários (Select + Botão Salvar) na tabela de Usuários */
    td form {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
    }
    td form select {
        padding: 4px 8px !important;
        height: auto !important;
        font-size: 14px;
        width: auto !important;
        margin-bottom: 0 !important;
    }
    td form button {
        padding: 4px 12px !important;
        height: auto !important;
        font-size: 14px;
        margin-bottom: 0 !important;
    }
    /* RF09 - cursor ampliado */
    html.cursor-ampliado body {
        cursor: url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2232%22%20height%3D%2232%22%20viewBox%3D%220%200%2032%2032%22%3E%3Cpath%20d%3D%22M3%202%20L3%2027%20L10%2020%20L16%2030%20L21%2027%20L15%2018%20L25%2018%20Z%22%20fill%3D%22%23000%22%20stroke%3D%22%23fff%22%20stroke-width%3D%222%22%20stroke-linejoin%3D%22round%22%2F%3E%3C%2Fsvg%3E") 3 2, auto;
    }
    html.cursor-ampliado :is(a[href], button:not(:disabled), summary, select, label[for], [role="button"]) {
        cursor: url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2232%22%20height%3D%2232%22%20viewBox%3D%220%200%2032%2032%22%3E%3Cpath%20d%3D%22M10%2016%20V5%20Q10%201%2013%202%20Q15%202%2015%205%20V13%20Q19%2010%2020%2015%20Q24%2012%2025%2017%20Q29%2015%2029%2020%20L27%2029%20H12%20L4%2019%20Q2%2014%206%2014%20Z%22%20fill%3D%22%23fff%22%20stroke%3D%22%23000%22%20stroke-width%3D%222%22%20stroke-linejoin%3D%22round%22%2F%3E%3C%2Fsvg%3E") 13 3, pointer;
    }
    html.cursor-ampliado :is(input:not([type]), input[type="text"], input[type="search"], input[type="email"], input[type="password"], input[type="tel"], textarea, [contenteditable="true"]) {
        cursor: text;
    }

    /* RF09 - régua de leitura */
    #regua-leitura-visual {
        position: fixed;
        left: 0;
        right: 0;
        height: 32px;
        box-sizing: border-box;
        background: rgba(255, 224, 90, .18);
        border-top: 2px solid #987400;
        border-bottom: 2px solid #987400;
        pointer-events: none;
        z-index: 9999;
    }
    html.alto-contraste #regua-leitura-visual {
        background: transparent;
        border-color: #ffff00;
    }
    #regua-leitura-visual[hidden] { display: none !important; }
  </style>
</head>

<body>

<div id="regua-leitura-visual" aria-hidden="true" hidden></div>

<a class="skip-link" href="#conteudo-principal">
  Ir para o conteúdo
</a>

<header class="site-header" role="banner">
  <div class="container header-inner">

    <a
      class="logo"
      href="<?= e(url('index.php')) ?>"
      aria-label="MedConecta - página inicial"
    >
      <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 44 56"
        height="40"
        fill="none"
        aria-hidden="true"
      >
        <circle
          cx="22"
          cy="20"
          r="15"
          stroke="#2EC4B6"
          stroke-width="3.5"
        />

        <path
          d="M22 35 Q10 46 22 50 Q34 46 22 35Z"
          fill="#2EC4B6"
        />

        <line
          x1="22"
          y1="13"
          x2="22"
          y2="27"
          stroke="#2EC4B6"
          stroke-width="3.5"
          stroke-linecap="round"
        />

        <line
          x1="15"
          y1="20"
          x2="29"
          y2="20"
          stroke="#2EC4B6"
          stroke-width="3.5"
          stroke-linecap="round"
        />
      </svg>

      <span class="logo-text-svg">MedConecta</span>
    </a>

    <button
      type="button"
      class="menu-toggle"
      id="menu-toggle"
      aria-label="Abrir menu"
      aria-expanded="false"
      aria-controls="nav-principal"
    >
      ☰
    </button>

    <nav
      class="nav-principal"
      id="nav-principal"
      tabindex="-1"
      aria-label="Menu principal"
    >
      <ul>
        <li>
          <a
            href="<?= e(url('index.php')) ?>"
            <?= $paginaAtual === 'index.php'
              ? 'aria-current="page"'
              : '' ?>
          >
            <span class="tea-icon" aria-hidden="true">⌂</span>
            Início
          </a>
        </li>

        <li>
          <a
            href="<?= e(url('sobre.php')) ?>"
            <?= $paginaAtual === 'sobre.php'
              ? 'aria-current="page"'
              : '' ?>
          >
            <span class="tea-icon" aria-hidden="true">ℹ</span>
            Sobre
          </a>
        </li>

        <li>
          <a
            href="<?= e(url('locais.php')) ?>"
            <?= $paginaAtual === 'locais.php'
              ? 'aria-current="page"'
              : '' ?>
          >
            <span class="tea-icon" aria-hidden="true">⌖</span>
            Locais
          </a>
        </li>

        <?php if ($usuario): ?>
          <li>
            <a
              href="<?= e(url($paginaArea)) ?>"
              <?= $paginaAtual === $paginaArea
                ? 'aria-current="page"'
                : '' ?>
            >
              <span class="tea-icon" aria-hidden="true">▣</span>
              Minha área
            </a>
          </li>

          <?php if (usuario_tem_perfil('paciente')): ?>
            <li>
              <a
                href="<?= e(url('agendamento.php')) ?>"
                <?= $paginaAtual === 'agendamento.php'
                  ? 'aria-current="page"'
                  : '' ?>
              >
                <span class="tea-icon" aria-hidden="true">▦</span>
                Agendar
              </a>
            </li>
          <?php endif; ?>

          <?php if (usuario_tem_perfil('administrador')): ?>
            <li>
              <a
                href="<?= e(url('admin.php')) ?>"
                <?= $paginaAtual === 'admin.php'
                  ? 'aria-current="page"'
                  : '' ?>
              >
                <span class="tea-icon" aria-hidden="true">⚙</span>
                Administração
              </a>
            </li>
          <?php endif; ?>
        <?php endif; ?>

        <li>
          <a
            href="<?= e(url('contato.php')) ?>"
            <?= $paginaAtual === 'contato.php'
              ? 'aria-current="page"'
              : '' ?>
          >
            <span class="tea-icon" aria-hidden="true">✉</span>
            Contato
          </a>
        </li>
      </ul>
    </nav>

    <div class="header-actions">
      <?php if (in_array($usuario['perfil'] ?? '', ['paciente','profissional'], true)): ?>
        <details id="mc-notificacoes" style="position:relative">
          <summary class="btn btn-ghost" aria-label="Notificações">🔔 <span id="mc-notificacao-total">0</span></summary>
          <div class="card" style="position:absolute;right:0;top:100%;z-index:1000;width:min(22rem,85vw);max-height:60vh;overflow:auto">
            <strong>Notificações</strong>
            <p id="mc-notificacao-aviso" role="status" aria-live="polite"></p>
            <button type="button" id="mc-notificacao-som" class="btn btn-ghost btn-sm">Ativar som</button>
            <div id="mc-notificacao-lista">Carregando...</div>
          </div>
        </details>
        <a class="btn btn-ghost" href="<?=e(url('acessos.php'))?>">Autorizações</a>
        <?php if (($usuario['perfil'] ?? '') === 'paciente'): ?>
          <a class="btn btn-ghost" href="<?=e(url('lembretes.php'))?>">Lembretes</a>
        <?php endif; ?>
      <?php elseif (($usuario['perfil'] ?? '') === 'cuidador'): ?>
        <a class="btn btn-ghost" href="<?=e(url('cuidador.php'))?>">Pacientes vinculados</a>
      <?php endif; ?>
      <form
        class="busca-header"
        action="<?= e(url('busca.php')) ?>"
        method="get"
        role="search"
        aria-label="Buscar no site"
      >
        <label class="sr-only" for="busca-q">Buscar</label>

        <input
          type="search"
          id="busca-q"
          name="q"
          placeholder="Buscar..."
          minlength="1"
          autocomplete="off"
        >

        <button
          type="submit"
          class="btn btn-icon btn-ghost"
          aria-label="Buscar"
        >
          🔍
        </button>
      </form>

      <details class="acessibilidade" id="acessibilidade">
        <summary>
          Acessibilidade
        </summary>

        <div class="acessibilidade-painel">
          <p><strong>Configurações de acessibilidade</strong></p>

          <!-- RF09 - Atalhos de navegação acessível -->
          <button
            type="button"
            id="btn-atalhos"
            class="btn btn-outline"
            aria-pressed="false"
            aria-controls="painel-atalhos"
          >
            Atalhos de navegação
          </button>

          <div id="painel-atalhos" hidden>
            <p><strong>Navegação rápida</strong></p>
            <p><a href="#conteudo-principal">Ir para o conteúdo</a></p>
            <p><a href="#nav-principal">Ir para o menu</a></p>
            <p><a href="#busca-q">Ir para a busca</a></p>
          </div>

          <button
            type="button"
            id="btn-contraste"
            class="btn btn-outline"
            aria-pressed="false"
          >
            Alto contraste
          </button>

          <!-- Leitura em voz alta -->
          <fieldset id="controle-leitura" class="controle-fonte">
            <legend>Leitura em voz alta</legend>
            <p id="descricao-leitura">Selecione um texto da página para ouvir. Use em um ambiente reservado.</p>
            <button type="button" id="leitura-iniciar" aria-describedby="descricao-leitura" disabled>Iniciar</button>
            <button type="button" id="leitura-pausar" disabled>Pausar</button>
            <button type="button" id="leitura-parar" disabled>Parar</button>
            <p id="leitura-status" role="status" aria-live="polite"></p>
          </fieldset>

          <!-- RF09 - Cursor ampliado -->
          <button type="button" id="btn-cursor-ampliado"
                  class="btn btn-outline" aria-pressed="false">
            Cursor ampliado
          </button>

          <button type="button" id="btn-regua-leitura"
            class="btn btn-outline" aria-pressed="false"
            aria-describedby="descricao-regua-leitura">
            Régua de leitura
          </button>
          <p id="descricao-regua-leitura">Destaca a linha acompanhada pelo mouse.</p>

          <fieldset class="controle-fonte">
            <legend>Tamanho da fonte</legend>

            <button
              type="button"
              data-fonte="normal"
              aria-pressed="true"
            >
              Normal
            </button>

            <button
              type="button"
              data-fonte="grande"
              aria-pressed="false"
            >
              Grande
            </button>

            <button
              type="button"
              data-fonte="maior"
              aria-pressed="false"
            >
              Maior
            </button>
          </fieldset>

          <button
            type="button"
            id="btn-modo-tea"
            class="btn btn-outline"
            aria-pressed="false"
            aria-describedby="descricao-modo-tea"
          >
            Modo TEA
          </button>

          <p id="descricao-modo-tea">
            Reduz movimentos e mostra símbolos junto aos nomes do menu.
          </p>

          <div class="temporizador-tea" id="temporizador-tea">
            <p>
              <strong>Tempo da atividade:</strong>
              <output id="tempo-restante" aria-label="Tempo restante">
                05:00
              </output>
            </p>

            <progress
              id="tempo-progresso"
              max="300"
              value="0"
              aria-label="Tempo decorrido"
            ></progress>

            <div class="temporizador-acoes">
              <button type="button" id="tempo-iniciar">
                Iniciar
              </button>

              <button type="button" id="tempo-pausar">
                Pausar
              </button>

              <button type="button" id="tempo-reiniciar">
                Reiniciar
              </button>
            </div>
          </div>
        </div>
      </details>

      <?php if ($usuario): ?>
        <span class="user-pill">
          <?= e(explode(' ', $usuario['nome'])[0]) ?>
        </span>

        <button
          type="button"
          id="btn-logout"
          class="btn btn-outline btn-sm"
        >
          Sair
        </button>
      <?php else: ?>
        <a
          href="<?= e(url('login.php')) ?>"
          class="btn btn-outline btn-sm"
        >
          Entrar
        </a>

        <a
          href="<?= e(url('cadastro.php')) ?>"
          class="btn btn-primary btn-sm"
        >
          Cadastrar
        </a>
      <?php endif; ?>
    </div>

  </div>
</header>

<main id="conteudo-principal" class="site-main" tabindex="-1">