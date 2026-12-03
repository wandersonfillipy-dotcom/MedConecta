<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/includes/bootstrap.php';
exigir_perfil(['cuidador']);
$u=usuario_logado(); $lista=[]; $erro='';
try { $s=db()->prepare("SELECT p.id,p.nome FROM vinculos_cuidador v JOIN pacientes p ON p.id=v.paciente_id WHERE v.cuidador_id=? AND p.perfil='paciente' ORDER BY p.nome"); $s->execute([(int)$u['id']]); $lista=$s->fetchAll(); }
catch(Throwable $e){error_log($e->getMessage());$erro='Não foi possível carregar os vínculos. Verifique a migração.';}
$tituloPagina='Área do cuidador'; require dirname(__DIR__).'/includes/header.php'; ?>
<section class="section"><div class="container"><h1>Área do cuidador</h1><p class="subtitle">Bem-vindo, <?=e($u['nome'])?>.</p>
<?php if($erro): ?><p role="alert"><?=e($erro)?></p><?php endif; ?>
<section class="card"><h2>Pacientes vinculados</h2>
<?php if(!$lista): ?><p>Nenhum paciente vinculado. O paciente pode autorizar sua conta na área de autorizações.</p><?php endif; ?>
<?php foreach($lista as $p): ?><article style="margin:1rem 0"><h3><?=e($p['nome'])?></h3><a class="btn btn-primary" href="<?=e(url('prontuario.php?paciente_id='.(int)$p['id']))?>">Consultar prontuário e enviar documentos</a></article><?php endforeach; ?>
</section></div></section><?php require dirname(__DIR__).'/includes/footer.php'; ?>
