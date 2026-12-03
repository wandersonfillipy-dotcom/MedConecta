<?php
if (!usuario_tem_perfil('paciente')) { return; }
$mcId = (int)usuario_logado()['id'];
$mcResumo = null; $mcProximos = []; $mcTele = []; $mcFalha = false;
try {
    $mcPdo = db();
    $mcStmt = $mcPdo->prepare('SELECT historico_clinico, alergias, medicamentos, atualizado_em FROM prontuarios WHERE paciente_id=? LIMIT 1');
    $mcStmt->execute([$mcId]); $mcResumo = $mcStmt->fetch(PDO::FETCH_ASSOC);
    $mcStmt = $mcPdo->prepare('SELECT descricao,proximo_em FROM mc_lembretes WHERE paciente_id=? AND ativo=1 ORDER BY proximo_em LIMIT 5');
    $mcStmt->execute([$mcId]); $mcProximos = $mcStmt->fetchAll(PDO::FETCH_ASSOC);
    $mcStmt = $mcPdo->prepare("SELECT c.id,c.data_hora,p.nome AS medico FROM consultas c LEFT JOIN pacientes p ON p.id=c.profissional_id WHERE c.paciente_id=? AND c.status='agendada' AND LOWER(c.local) LIKE '%telemedicina%' AND c.data_hora>=NOW() ORDER BY c.data_hora LIMIT 5");
    $mcStmt->execute([$mcId]); $mcTele = $mcStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $ex) { error_log('RF15 paciente: '.$ex->getMessage()); $mcFalha=true; }
$mcTrecho = static function ($s): string { $s=trim((string)$s); return $s==='' ? 'Não informado' : mb_strimwidth($s,0,180,'…','UTF-8'); };
?>
<section class="section" id="mc-resumo-paciente"><div class="container"><section class="card" aria-labelledby="mc-resumo-titulo">
<h2 id="mc-resumo-titulo">Resumo da minha saúde</h2>
<?php if ($mcFalha): ?><p role="alert">Não foi possível carregar o resumo.</p><?php else: ?>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;margin-top:1rem">
<article class="card" style="min-width:0;overflow-wrap:anywhere"><h3>Prontuário</h3><?php if ($mcResumo): ?>
<p><strong>Histórico:</strong> <?= e($mcTrecho($mcResumo['historico_clinico'])) ?></p><p><strong>Alergias:</strong> <?= e($mcTrecho($mcResumo['alergias'])) ?></p><p><strong>Medicamentos:</strong> <?= e($mcTrecho($mcResumo['medicamentos'])) ?></p>
<?php else: ?><p>Prontuário ainda não preenchido.</p><?php endif; ?><a class="btn btn-ghost" href="<?= e(url('prontuario.php')) ?>">Meu prontuário</a></article>
<article class="card" style="min-width:0;overflow-wrap:anywhere"><h3>Próximos lembretes</h3><?php if (!$mcProximos): ?><p>Nenhum lembrete ativo.</p><?php endif; ?><?php foreach ($mcProximos as $mcL): ?><p><strong><?= e($mcL['descricao']) ?></strong><br><?= e(date('d/m/Y H:i',strtotime($mcL['proximo_em']))) ?></p><?php endforeach; ?><a class="btn btn-ghost" href="<?= e(url('lembretes.php')) ?>">Gerenciar lembretes</a></article>
<article class="card" style="min-width:0;overflow-wrap:anywhere"><h3>Telemedicinas agendadas</h3><?php if (!$mcTele): ?><p>Nenhuma telemedicina futura.</p><?php endif; ?><?php foreach ($mcTele as $mcC): ?><p><strong><?= e($mcC['medico'] ?? 'Profissional') ?></strong><br><?= e(date('d/m/Y H:i',strtotime($mcC['data_hora']))) ?></p><?php endforeach; ?><a class="btn btn-ghost" href="<?= e(url('agendamento.php')) ?>">Minhas consultas</a></article>
</div><?php endif; ?></section></div></section>