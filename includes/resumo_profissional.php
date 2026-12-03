<?php
if (!usuario_tem_perfil('profissional')) { return; }
$mcPro = (int)usuario_logado()['id']; $mcPacientes = []; $mcPendentes = []; $mcErroPro = false;
try {
    $mcPdo = db();
    $mcStmt = $mcPdo->prepare('SELECT DISTINCT p.id,p.nome FROM pacientes p INNER JOIN consultas c ON c.paciente_id=p.id WHERE c.profissional_id=? AND c.status<>\'cancelada\' ORDER BY p.nome');
    $mcStmt->execute([$mcPro]); $mcPacientes=$mcStmt->fetchAll(PDO::FETCH_ASSOC);
    $mcStmt = $mcPdo->prepare("SELECT c.id,c.data_hora,p.nome FROM consultas c INNER JOIN pacientes p ON p.id=c.paciente_id WHERE c.profissional_id=? AND c.status='agendada' AND c.data_hora<=NOW() ORDER BY c.data_hora DESC");
    $mcStmt->execute([$mcPro]); $mcPendentes=$mcStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $ex) { error_log('RF15 profissional: '.$ex->getMessage()); $mcErroPro=true; }
?>
<section class="section" id="mc-resumo-profissional"><div class="container"><section class="card"><h2>Pacientes vinculados a consultas</h2>
<?php if ($mcErroPro): ?><p role="alert">Não foi possível carregar os dados.</p><?php else: ?>
<p>Total: <?= count($mcPacientes) ?></p><?php if (!$mcPacientes): ?><p>Nenhum paciente vinculado a consultas.</p><?php endif; ?>
<ul><?php foreach ($mcPacientes as $mcP): ?><li><?= e($mcP['nome']) ?></li><?php endforeach; ?></ul><p>O vínculo por consulta não concede acesso ao prontuário. Consulte as autorizações separadamente.</p><a class="btn btn-ghost" href="<?= e(url('acessos.php')) ?>">Autorizações de prontuário</a>
<h3 style="margin-top:1rem">Registrar consultas realizadas</h3><p>Confirme apenas atendimentos efetivamente realizados. Encerrar o chat não realiza a consulta.</p>
<?php if (isset($_GET['mc_resultado'])): ?><p role="status"><?= $_GET['mc_resultado']==='ok' ? 'Consulta marcada como realizada.' : 'Não foi possível concluir a consulta.' ?></p><?php endif; ?>
<?php if (!$mcPendentes): ?><p>Nenhuma consulta agendada com horário já alcançado.</p><?php endif; ?>
<?php foreach ($mcPendentes as $mcC): ?><form method="post" action="<?= e(url('api/concluir_consulta.php')) ?>" style="margin:1rem 0"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="consulta_id" value="<?= (int)$mcC['id'] ?>"><p><?= e($mcC['nome']) ?> — <?= e(date('d/m/Y H:i',strtotime($mcC['data_hora']))) ?></p><label style="display:flex;align-items:center;gap:.5rem"><input style="width:20px;height:20px;min-height:20px" type="checkbox" name="confirmacao" value="1" required> Confirmo que a consulta foi realizada.</label><button class="btn btn-primary" type="submit">Marcar como realizada</button></form><?php endforeach; ?>
<?php endif; ?></section></div></section>