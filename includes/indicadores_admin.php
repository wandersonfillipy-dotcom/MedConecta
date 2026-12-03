<?php
// RF14 e RF15: indicadores agregados, exclusivos do administrador.
if (!usuario_tem_perfil('administrador')) { return; }
$mcInicio = $_GET['inicio'] ?? date('Y-m-01');
$mcFim = $_GET['fim'] ?? date('Y-m-d');
$mcValidaData = static function ($valor): bool {
    if (!is_string($valor) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $valor)) return false;
    $d = DateTimeImmutable::createFromFormat('!Y-m-d', $valor);
    return $d !== false && $d->format('Y-m-d') === $valor && $valor >= '1000-01-01' && $valor <= '9999-12-30';
};
$mcErro = ''; $mcIndicadores = [];
if (!$mcValidaData($mcInicio) || !$mcValidaData($mcFim) || $mcInicio > $mcFim) {
    $mcErro = 'Informe um período válido, com a data inicial anterior ou igual à final.';
    $mcInicio = date('Y-m-01'); $mcFim = date('Y-m-d');
} else {
    try {
        $mcA = $mcInicio.' 00:00:00';
        $mcB = (new DateTimeImmutable($mcFim))->modify('+1 day')->format('Y-m-d').' 00:00:00';
        $mcPdo = db();
        $mcConsultas = [
            'Cadastros no período' => 'SELECT COUNT(*) FROM pacientes WHERE created_at >= ? AND created_at < ?',
            'Usuários ativos (login no período)' => "SELECT COUNT(DISTINCT paciente_id) FROM logs WHERE tipo='login' AND paciente_id IS NOT NULL AND created_at >= ? AND created_at < ?",
            'Documentos enviados' => "SELECT COUNT(*) FROM documentos WHERE arquivo_path IS NOT NULL AND arquivo_path <> '' AND created_at >= ? AND created_at < ?",
            'Telemedicinas realizadas (data agendada)' => "SELECT COUNT(*) FROM consultas WHERE status='realizada' AND LOWER(local) LIKE '%telemedicina%' AND data_hora >= ? AND data_hora < ?",
        ];
        foreach ($mcConsultas as $mcRotulo => $mcSql) {
            $mcStmt = $mcPdo->prepare($mcSql); $mcStmt->execute([$mcA,$mcB]);
            $mcIndicadores[$mcRotulo] = (int)$mcStmt->fetchColumn();
        }
    } catch (Throwable $ex) { error_log('RF14: '.$ex->getMessage()); $mcErro = 'Não foi possível carregar os indicadores.'; $mcIndicadores = []; }
}
?>
<section class="section" id="mc-indicadores"><div class="container"><section class="card" aria-labelledby="mc-indicadores-titulo">
<h2 id="mc-indicadores-titulo">Relatórios e indicadores de uso</h2>
<p>Selecione um período para consultar os totais registrados no sistema.</p>
<form method="get" action="<?= e(url('admin.php')) ?>#mc-indicadores" style="display:flex;flex-wrap:wrap;gap:1rem;align-items:end;margin:1rem 0">
<div class="form-group"><label for="mc-inicio">Data inicial</label><input id="mc-inicio" type="date" name="inicio" value="<?= e($mcInicio) ?>" required></div>
<div class="form-group"><label for="mc-fim">Data final</label><input id="mc-fim" type="date" name="fim" value="<?= e($mcFim) ?>" required></div>
<button class="btn btn-primary" type="submit">Filtrar período</button></form>
<?php if ($mcErro): ?><p role="alert"><?= e($mcErro) ?></p><?php else: ?>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem">
<?php foreach ($mcIndicadores as $mcRotulo => $mcTotal): ?><article class="card" style="min-width:0"><h3><?= e($mcRotulo) ?></h3><p style="font-size:1.8em;font-weight:bold"><?= $mcTotal ?></p></article><?php endforeach; ?>
</div><p style="margin-top:1rem">Usuários ativos são contas com login registrado no período. Telemedicinas são consultas marcadas como realizadas, agrupadas pela data agendada; chat encerrado não equivale a consulta realizada.</p>
<?php endif; ?></section></div></section>