(() => {
  'use strict';
  const area = document.getElementById('mc-notificacoes');
  if (!area || !window.MedConecta) return;
  const base = window.MedConecta.baseUrl;
  const contador = document.getElementById('mc-notificacao-total');
  const lista = document.getElementById('mc-notificacao-lista');
  const aviso = document.getElementById('mc-notificacao-aviso');
  const som = document.getElementById('mc-notificacao-som');
  const nomes = {mensagem:'Nova mensagem no chat', reabertura:'Atendimento reaberto', encerramento:'Atendimento encerrado', consulta:'Consulta nas próximas 24 horas', consulta_alterada:'Consulta alterada', medicamento:'Horário de lembrete de medicamento'};
  let anterior = null, ocupado = false, audio = null;
  som.addEventListener('click', async () => {
    if (audio) { await audio.close(); audio=null; som.textContent='Ativar som'; return; }
    try { audio=new (window.AudioContext||window.webkitAudioContext)(); await audio.resume(); som.textContent='Desativar som'; } catch { audio=null; }
  });
  function tocar() {
    if (!audio || audio.state !== 'running' || /tea/i.test(document.documentElement.className+' '+document.body.className)) return;
    const o=audio.createOscillator(), g=audio.createGain(); o.frequency.value=520; g.gain.value=.025; o.connect(g);g.connect(audio.destination);o.start();o.stop(audio.currentTime+.12);
  }
  async function marcar(id) {
    const r=await fetch(base+'api/notificacoes.php',{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({acao:'ler',id,csrf:window.MedConecta.csrfToken})});
    if(!r.ok) throw new Error('Não foi possível marcar como lida.');
  }
  async function atualizar() {
    if(ocupado || document.hidden) return; ocupado=true;
    try {
      const r=await fetch(base+'api/notificacoes.php',{credentials:'same-origin',cache:'no-store'}); const d=await r.json(); if(!r.ok||!d.ok) throw new Error();
      contador.textContent=String(d.total); area.querySelector('summary').setAttribute('aria-label',`Notificações: ${d.total} não lidas`);
      if(anterior!==null && d.total>anterior){ aviso.textContent='Você recebeu uma nova notificação.'; tocar(); }
      anterior=d.total;
      const totais = new Map((d.mensagens_por_conversa||[]).map(c=>[String(c.consulta_id),Number(c.total)]));
      for(const link of document.querySelectorAll('[data-abrir-chat], a[href*="chat.php?consulta_id="]')) {
        if(area.contains(link)) continue;
        const id = link.dataset.abrirChat || new URL(link.href,location.href).searchParams.get('consulta_id');
        const n=totais.get(String(id))||0;
        let badge=link.querySelector('.mc-pendentes-chat');
        if(!badge){badge=document.createElement('span');badge.className='mc-pendentes-chat';link.append(badge);}
        const t=n?` (${n} não lida${n===1?'':'s'})`:'';
        if(badge.textContent!==t)badge.textContent=t;
      }
      if(lista.contains(document.activeElement)) return; // não perde o foco de teclado ao atualizar
      lista.replaceChildren();
      if(!d.notificacoes.length) { lista.textContent='Nenhuma notificação.'; return; }
      for(const n of d.notificacoes){
        const item=document.createElement('div'); item.style.padding='.5rem 0';
        const titulo=document.createElement('strong');titulo.textContent=(n.lida_em?'':'Não lida — ')+(nomes[n.categoria]||'Notificação');item.append(titulo);
        const data=document.createElement('small'); data.style.display='block';data.textContent=n.criado_em;item.append(data);
        if(n.conversa_id&&n.consulta_id){const a=document.createElement('a');a.href=base+'chat.php?consulta_id='+encodeURIComponent(n.consulta_id);a.textContent='Abrir conversa';item.append(a);}
        if(n.categoria==='medicamento'){const a=document.createElement('a');a.href=base+'lembretes.php';a.textContent='Ver lembretes';item.append(a);}
        if(!n.lida_em){const b=document.createElement('button');b.type='button';b.className='btn btn-ghost btn-sm';b.textContent='Marcar como lida';b.addEventListener('click',async()=>{b.disabled=true;try{await marcar(n.id);b.textContent='Lida';await atualizar();}catch{b.disabled=false;aviso.textContent='Não foi possível marcar como lida.';}});item.append(b);}
        lista.append(item);
      }
    } catch { if(!lista.children.length) lista.textContent='Notificações indisponíveis.'; }
    finally { ocupado=false; }
  }
  atualizar(); setInterval(atualizar,5000); document.addEventListener('visibilitychange',atualizar);
})();
