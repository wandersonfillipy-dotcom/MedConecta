/* MedConecta - máscaras e acessibilidade RF10/RF11 */

function mascaraCPF(input) {
  input.addEventListener('input', () => {
    let valor = input.value.replace(/\D/g, '').slice(0, 11);

    valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
    valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
    valor = valor.replace(/(\d{3})(\d{1,2})$/, '$1-$2');

    input.value = valor;
  });
}

function mascaraTelefone(input) {
  input.addEventListener('input', () => {
    let valor = input.value.replace(/\D/g, '').slice(0, 11);

    valor = valor.length <= 10
      ? valor.replace(
          /(\d{2})(\d{4})(\d{0,4})/,
          '($1) $2-$3'
        )
      : valor.replace(
          /(\d{2})(\d{5})(\d{0,4})/,
          '($1) $2-$3'
        );

    input.value = valor;
  });
}

document.querySelectorAll('[data-mask="cpf"]').forEach(mascaraCPF);
document.querySelectorAll('[data-mask="telefone"]').forEach(mascaraTelefone);

(() => {
  'use strict';

  const raiz = document.documentElement;

  function salvarPreferencia(chave, valor) {
    try {
      localStorage.setItem(chave, valor);
    } catch (erro) {
      // Os controles continuam funcionando sem armazenamento local.
    }
  }

  /* RF10 - alto contraste */
  const btnContraste = document.getElementById('btn-contraste');

  if (btnContraste) {
    function atualizarContraste() {
      btnContraste.setAttribute(
        'aria-pressed',
        String(raiz.classList.contains('alto-contraste'))
      );
    }

    atualizarContraste();

    btnContraste.addEventListener('click', () => {
      const ativo = raiz.classList.toggle('alto-contraste');

      salvarPreferencia('mc_contraste', ativo ? '1' : '0');
      atualizarContraste();
    });
  }

  /* RF10 - três níveis de fonte */
  const botoesFonte = document.querySelectorAll('[data-fonte]');

  if (!['normal', 'grande', 'maior'].includes(raiz.dataset.fonte)) {
    raiz.dataset.fonte = 'normal';
  }

  function atualizarBotoesFonte() {
    botoesFonte.forEach(botao => {
      botao.setAttribute(
        'aria-pressed',
        String(raiz.dataset.fonte === botao.dataset.fonte)
      );
    });
  }

  atualizarBotoesFonte();

  botoesFonte.forEach(botao => {
    botao.addEventListener('click', () => {
      raiz.dataset.fonte = botao.dataset.fonte;

      salvarPreferencia(
        'mc_tamanho_fonte',
        botao.dataset.fonte
      );

      atualizarBotoesFonte();
    });
  });

  /* RF11 - Modo TEA */
  const btnTea = document.getElementById('btn-modo-tea');

  if (btnTea) {
    function atualizarModoTea() {
      btnTea.setAttribute(
        'aria-pressed',
        String(raiz.classList.contains('modo-tea'))
      );
    }

    atualizarModoTea();

    btnTea.addEventListener('click', () => {
      const ativo = raiz.classList.toggle('modo-tea');

      salvarPreferencia('mc_modo_tea', ativo ? '1' : '0');
      atualizarModoTea();
    });
  }

  /* Fechar configurações pelo teclado */
  const painel = document.getElementById('acessibilidade');

  if (painel) {
    painel.addEventListener('keydown', evento => {
      if (evento.key === 'Escape' && painel.open) {
        painel.open = false;
        painel.querySelector('summary').focus();
      }
    });
  }

  /* RF11 - temporizador visual de cinco minutos, sem som */
  const tempoTexto = document.getElementById('tempo-restante');

  if (tempoTexto) {
    const progresso = document.getElementById('tempo-progresso');
    const btnIniciar = document.getElementById('tempo-iniciar');
    const btnPausar = document.getElementById('tempo-pausar');
    const btnReiniciar = document.getElementById('tempo-reiniciar');

    const duracao = 300;

    let restante = duracao;
    let intervalo = null;

    function atualizarTempo() {
      const minutos = String(
        Math.floor(restante / 60)
      ).padStart(2, '0');

      const segundos = String(
        restante % 60
      ).padStart(2, '0');

      tempoTexto.value = `${minutos}:${segundos}`;
      progresso.value = duracao - restante;

      btnIniciar.disabled = intervalo !== null || restante === 0;
      btnPausar.disabled = intervalo === null;
    }

    function pausarTempo() {
      if (intervalo !== null) {
        clearInterval(intervalo);
        intervalo = null;
      }

      atualizarTempo();
    }

    btnIniciar.addEventListener('click', () => {
      if (intervalo !== null || restante === 0) {
        return;
      }

      intervalo = setInterval(() => {
        restante = Math.max(0, restante - 1);

        if (restante === 0) {
          pausarTempo();
        } else {
          atualizarTempo();
        }
      }, 1000);

      atualizarTempo();
    });

    btnPausar.addEventListener('click', pausarTempo);

    btnReiniciar.addEventListener('click', () => {
      pausarTempo();
      restante = duracao;
      atualizarTempo();
    });

    atualizarTempo();
  }

  /* Menu para telas pequenas */
  const menuToggle = document.getElementById('menu-toggle');
  const navPrincipal = document.getElementById('nav-principal');

  if (menuToggle && navPrincipal) {
    menuToggle.addEventListener('click', () => {
      const aberto = navPrincipal.classList.toggle('open');

      menuToggle.setAttribute(
        'aria-expanded',
        String(aberto)
      );

      menuToggle.setAttribute(
        'aria-label',
        aberto ? 'Fechar menu' : 'Abrir menu'
      );

      menuToggle.textContent = aberto ? '✕' : '☰';
    });
  }
})();

/* RF09 */


function iniciarAtalhosAcessibilidade() {
  const botao = document.getElementById('btn-atalhos');
  const painel = document.getElementById('painel-atalhos');
  const menu = document.getElementById('acessibilidade');
  if (!botao || !painel) return;

  const chave = 'medconecta-atalhos';
  let ativo = false;

  try {
    ativo = localStorage.getItem(chave) === 'true';
  } catch {
    /* A navegação continua disponível sem armazenamento local. */
  }

  function atualizarAtalhos() {
    botao.setAttribute('aria-pressed', String(ativo));
    painel.hidden = !ativo;
    botao.textContent = ativo ? 'Desativar atalhos de navegação' : 'Ativar atalhos de navegação';
  }

  botao.addEventListener('click', () => {
    ativo = !ativo;
    atualizarAtalhos();
    try {
      localStorage.setItem(chave, String(ativo));
    } catch {
      /* A preferência permanece válida nesta página. */
    }
  });

  painel.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener('click', evento => {
      const destino = document.getElementById(link.hash.slice(1));
      if (!destino) return;
      evento.preventDefault();

      let foco = destino;
      if (destino.id === 'nav-principal') {
        const menuToggle = document.getElementById('menu-toggle');
        if (menuToggle && menuToggle.getClientRects().length &&
            !destino.classList.contains('open')) {
          menuToggle.click();
        }
        foco = destino.querySelector('a[href]') || destino;
        if (!foco.getClientRects().length && menuToggle) foco = menuToggle;
      }

      if (menu) menu.open = false;
      if (foco.tabIndex < 0 && !foco.hasAttribute('tabindex')) {
        foco.setAttribute('tabindex', '-1');
      }
      foco.focus({ preventScroll: true });

      if (destino.id === 'nav-principal') {
        window.scrollTo({ top: 0, behavior: 'instant' });
        // Evidencia o foco mesmo quando o atalho é acionado com o mouse.
        const contornoAnterior = foco.style.outline;
        const afastamentoAnterior = foco.style.outlineOffset;
        foco.style.outline = '3px solid var(--teal-dark, #167d75)';
        foco.style.outlineOffset = '3px';
        foco.addEventListener('blur', () => {
          foco.style.outline = contornoAnterior;
          foco.style.outlineOffset = afastamentoAnterior;
        }, { once: true });
      } else {
        foco.scrollIntoView({ block: 'nearest' });
      }
    });
  });

  atualizarAtalhos();
}


iniciarAtalhosAcessibilidade();

/* Leitura em voz alta - texto selecionado voluntariamente */
function iniciarLeituraAcessivel() {
  const iniciar = document.getElementById('leitura-iniciar');
  const pausar = document.getElementById('leitura-pausar');
  const parar = document.getElementById('leitura-parar');
  const status = document.getElementById('leitura-status');
  const conteudo = document.getElementById('conteudo-principal');
  if (!iniciar || !pausar || !parar || !status || !conteudo) return;

  if (!('speechSynthesis' in window) || !('SpeechSynthesisUtterance' in window)) {
    status.textContent = 'A leitura em voz alta não está disponível neste navegador.';
    return;
  }

  const voz = window.speechSynthesis;
  let texto = '';
  let fala = null;
  let estado = 'parada';

  function capturarSelecao() {
    const selecao = window.getSelection();
    if (!selecao || selecao.isCollapsed) return;
    if (!conteudo.contains(selecao.anchorNode) || !conteudo.contains(selecao.focusNode)) {
      texto = '';
      return;
    }
    texto = selecao.toString().trim();
  }

  function atualizar(mensagem) {
    iniciar.disabled = estado !== 'parada';
    pausar.disabled = estado === 'parada';
    parar.disabled = estado === 'parada';
    pausar.textContent = estado === 'pausada' ? 'Continuar' : 'Pausar';
    status.textContent = mensagem;
  }

  function encerrar(mensagem) {
    fala = null;
    estado = 'parada';
    voz.cancel();
    atualizar(mensagem);
  }

  document.addEventListener('selectionchange', capturarSelecao);
  iniciar.addEventListener('click', () => {
    capturarSelecao();
    if (!texto) {
      atualizar('Selecione um texto no conteúdo da página antes de iniciar.');
      return;
    }
    // Somente vozes locais, evitando encaminhar textos médicos a serviços remotos.
    const voces = voz.getVoices().filter(item => item.localService);
    const portuguesa = voces.find(item => item.lang.toLowerCase() === 'pt-br') ||
      voces.find(item => /^pt(?:-|$)/i.test(item.lang));
    if (!portuguesa) {
      atualizar('Nenhuma voz local em português disponível. Verifique as vozes do sistema.');
      return;
    }
    voz.cancel();
    const atual = new SpeechSynthesisUtterance(texto);
    atual.voice = portuguesa;
    atual.lang = portuguesa.lang;
    atual.rate = 0.9;
    fala = atual;
    estado = 'lendo';
    atual.onend = () => {
      if (fala !== atual) return;
      fala = null;
      estado = 'parada';
      atualizar('Leitura concluída.');
    };
    atual.onerror = () => {
      if (fala !== atual) return;
      fala = null;
      estado = 'parada';
      atualizar('Não foi possível realizar a leitura.');
    };
    atualizar('Leitura em andamento.');
    voz.speak(atual);
  });

  pausar.addEventListener('click', () => {
    if (estado === 'lendo') {
      voz.pause();
      estado = 'pausada';
      atualizar('Leitura pausada.');
    } else if (estado === 'pausada') {
      voz.resume();
      estado = 'lendo';
      atualizar('Leitura retomada.');
    }
  });
  parar.addEventListener('click', () => encerrar('Leitura encerrada.'));
  window.addEventListener('pagehide', () => { if (fala) encerrar('Leitura encerrada.'); texto = ''; });
  document.addEventListener('visibilitychange', () => {
    if (document.hidden && fala) encerrar('Leitura encerrada ao sair da aba.');
  });
  atualizar('Selecione o texto que deseja ouvir.');
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', iniciarLeituraAcessivel, { once: true });
} else {
  iniciarLeituraAcessivel();
}


/* RF09 - Cursor ampliado */
function iniciarCursorAmpliado() {
  const botao = document.getElementById('btn-cursor-ampliado');
  if (!botao) return;
  const raiz = document.documentElement;
  const chave = 'medconecta-cursor-ampliado';
  let ativo = false;
  try { ativo = localStorage.getItem(chave) === 'true'; } catch {}

  function atualizar() {
    raiz.classList.toggle('cursor-ampliado', ativo);
    botao.setAttribute('aria-pressed', String(ativo));
    botao.textContent = ativo ? 'Desativar cursor ampliado' : 'Cursor ampliado';
  }
  botao.addEventListener('click', () => {
    ativo = !ativo;
    atualizar();
    try { localStorage.setItem(chave, String(ativo)); } catch {}
  });
  atualizar();
}
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', iniciarCursorAmpliado, { once: true });
} else {
  iniciarCursorAmpliado();
}


/* RF09 - Régua de leitura */
function iniciarReguaLeitura() {
  const botao = document.getElementById('btn-regua-leitura');
  const regua = document.getElementById('regua-leitura-visual');
  if (!botao || !regua) return;

  const chave = 'medconecta-regua-leitura';
  let ativo = false;
  let y = null;
  try { ativo = localStorage.getItem(chave) === 'true'; } catch {}

  function posicionar() {
    const max = Math.max(0, window.innerHeight - 32);
    regua.style.top = Math.max(0, Math.min(max, (y ?? window.innerHeight / 2) - 16)) + 'px';
  }

  function atualizar() {
    botao.setAttribute('aria-pressed', String(ativo));
    botao.textContent = ativo ? 'Desativar régua de leitura' : 'Régua de leitura';
    regua.hidden = !ativo;
    if (ativo) posicionar();
  }

  botao.addEventListener('click', () => {
    ativo = !ativo;
    atualizar();
    try { localStorage.setItem(chave, String(ativo)); } catch {}
  });

  document.addEventListener('pointermove', evento => {
    if (evento.pointerType === 'touch') return;
    y = evento.clientY;
    if (ativo) posicionar();
  }, { passive: true });

  window.addEventListener('resize', () => {
    if (ativo) posicionar();
  });

  atualizar();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', iniciarReguaLeitura, { once: true });
} else {
  iniciarReguaLeitura();
}