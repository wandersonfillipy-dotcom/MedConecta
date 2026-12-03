<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/includes/bootstrap.php';
exigir_perfil(['paciente','profissional']);
$u=usuario_logado(); $id=(int)$u['id']; $paciente=$u['perfil']==='paciente';
$mensagem=''; $erro=''; $vinculos=[]; $autorizados=[];
try {
    $pdo=db();
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        if (!$paciente || !validar_csrf($_POST['csrf']??null)) { http_response_code(403); throw new RuntimeException('Operação não autorizada.'); }
        $tipo=(string)($_POST['tipo']??''); $acao=(string)($_POST['acao']??'');
        if (!in_array($tipo,['profissional','cuidador'],true) || !in_array($acao,['autorizar','revogar'],true)) throw new RuntimeException('Selecione uma ação válida.');
        $tabela=$tipo==='profissional'?'autorizacoes_prontuario':'vinculos_cuidador';
        $campo=$tipo==='profissional'?'profissional_id':'cuidador_id';
        if ($acao==='autorizar') {
            $email=trim((string)($_POST['email']??''));
            if (!filter_var($email,FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Informe o e-mail da conta cadastrada.');
            $s=$pdo->prepare('SELECT id FROM pacientes WHERE email=? AND perfil=?'); $s->execute([$email,$tipo]); $alvo=(int)$s->fetchColumn();
            if (!$alvo || $alvo===$id) throw new RuntimeException('Conta não encontrada com o perfil selecionado.');
            $s=$pdo->prepare("INSERT IGNORE INTO $tabela(paciente_id,$campo) VALUES (?,?)"); $s->execute([$id,$alvo]);
            $mensagem='Acesso autorizado.';
        } else {
            $alvo=filter_var($_POST['alvo']??null,FILTER_VALIDATE_INT);
            if (!$alvo || $alvo<1) throw new RuntimeException('Conta inválida.');
            $s=$pdo->prepare("DELETE FROM $tabela WHERE paciente_id=? AND $campo=?"); $s->execute([$id,$alvo]);
            $mensagem='Autorização revogada.';
        }
    }
    if ($paciente) {
        $s=$pdo->prepare("SELECT p.id,p.nome,p.email FROM autorizacoes_prontuario a JOIN pacientes p ON p.id=a.profissional_id WHERE a.paciente_id=? AND p.perfil='profissional' ORDER BY p.nome"); $s->execute([$id]); $autorizados=$s->fetchAll();
        $s=$pdo->prepare("SELECT p.id,p.nome,p.email FROM vinculos_cuidador a JOIN pacientes p ON p.id=a.cuidador_id WHERE a.paciente_id=? AND p.perfil='cuidador' ORDER BY p.nome"); $s->execute([$id]); $vinculos=$s->fetchAll();
    } else {
        $s=$pdo->prepare("SELECT p.id,p.nome FROM autorizacoes_prontuario a JOIN pacientes p ON p.id=a.paciente_id WHERE a.profissional_id=? AND p.perfil='paciente' ORDER BY p.nome"); $s->execute([$id]); $autorizados=$s->fetchAll();
    }
} catch (RuntimeException $e) { $erro=$e instanceof PDOException?'Não foi possível acessar os dados. Verifique a migração.':$e->getMessage(); }
catch(Throwable $e) { error_log($e->getMessage()); $erro='Não foi possível acessar os dados.'; }
$tituloPagina='Autorizações de prontuário'; require dirname(__DIR__).'/includes/header.php';
?>
<section class="section"><div class="container container-narrow">
<h1>Autorizações de prontuário</h1>
<?php if($erro): ?><p role="alert"><?=e($erro)?></p><?php endif; ?>
<?php if($mensagem): ?><p role="status"><?=e($mensagem)?></p><?php endif; ?>
<?php if($paciente): ?>
<section class="card"><h2>Autorizar acesso</h2><p>Autorize apenas pessoas conhecidas. O profissional poderá consultar seu prontuário; o cuidador poderá consultar e enviar documentos. Você pode revogar a qualquer momento.</p>
<form method="post">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="acao" value="autorizar">
<div class="form-group"><label for="tipo">Perfil</label><select id="tipo" name="tipo"><option value="profissional">Profissional</option><option value="cuidador">Cuidador</option></select></div>
<div class="form-group"><label for="email">E-mail da conta cadastrada</label><input id="email" name="email" type="email" required maxlength="180"></div>
<label><input type="checkbox" required> Confirmo que desejo conceder o acesso descrito acima.</label><br><button type="submit" class="btn btn-primary">Autorizar acesso</button>
</form></section>
<?php foreach(['profissional'=>$autorizados,'cuidador'=>$vinculos] as $tipo=>$lista): ?>
<section class="card"><h2><?= $tipo==='profissional'?'Profissionais autorizados':'Cuidadores vinculados' ?></h2>
<?php if(!$lista): ?><p>Nenhum vínculo registrado.</p><?php endif; ?>
<?php foreach($lista as $p): ?><form method="post" style="margin:.75rem 0">
<strong><?=e($p['nome'])?></strong> <small><?=e($p['email'])?></small>
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="acao" value="revogar"><input type="hidden" name="tipo" value="<?=e($tipo)?>"><input type="hidden" name="alvo" value="<?=(int)$p['id']?>"><button class="btn btn-ghost" type="submit">Revogar acesso</button></form><?php endforeach; ?>
</section><?php endforeach; ?>
<?php else: ?><section class="card"><h2>Pacientes que autorizaram seu acesso</h2>
<?php if(!$autorizados): ?><p>Nenhum paciente autorizou o acesso.</p><?php endif; ?>
<?php foreach($autorizados as $p): ?><p><a class="btn btn-ghost" href="<?=e(url('prontuario.php?paciente_id='.(int)$p['id']))?>"><?=e($p['nome'])?> — Ver prontuário</a></p><?php endforeach; ?></section><?php endif; ?>
</div></section><style id="mc-ajuste-autorizacoes">
form input[type="checkbox"] {
    width: 20px !important;
    height: 20px !important;
    min-height: 20px !important;
    margin: 0 10px 0 0;
    vertical-align: middle;
    accent-color: #48bcb4;
    cursor: pointer;
}

form label:has(input[type="checkbox"]) {
    display: flex;
    align-items: center;
    gap: 8px;
    line-height: 1.5;
}

section.card + section.card {
    margin-top: 16px;
}
</style>
<?php require dirname(__DIR__).'/includes/footer.php'; ?>
