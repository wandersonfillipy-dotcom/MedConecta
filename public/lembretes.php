<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/includes/bootstrap.php';
exigir_perfil(['paciente']);
$u=usuario_logado();$id=(int)$u['id'];$erro='';$aviso='';$lista=[];
try {
    $pdo=db();
    if($_SERVER['REQUEST_METHOD']==='POST') {
        if(!validar_csrf($_POST['csrf']??null)){http_response_code(403);throw new RuntimeException('Token inválido.');}
        if(($_POST['acao']??'')==='desativar') {
            $s=$pdo->prepare('UPDATE mc_lembretes SET ativo=0 WHERE id=? AND paciente_id=?');$s->execute([(int)($_POST['id']??0),$id]);$aviso='Lembrete desativado.';
        } else {
            $desc=trim((string)($_POST['descricao']??''));$hora=(string)($_POST['horario']??'');$freq=filter_var($_POST['intervalo']??null,FILTER_VALIDATE_INT);
            if(!$desc||mb_strlen($desc)>150||!preg_match('/\A(?:[01]\d|2[0-3]):[0-5]\d\z/',$hora)||!$freq||$freq<1||$freq>30)throw new RuntimeException('Preencha descrição, horário e frequência válidos.');
            $agora=new DateTimeImmutable(); $prox=new DateTimeImmutable('today '.$hora);if($prox<=$agora)$prox=$prox->modify('+1 day');
            $s=$pdo->prepare('INSERT INTO mc_lembretes(paciente_id,descricao,horario,intervalo_dias,proximo_em) VALUES(?,?,?,?,?)');$s->execute([$id,$desc,$hora.':00',$freq,$prox->format('Y-m-d H:i:s')]);$aviso='Lembrete cadastrado.';
        }
    }
    $s=$pdo->prepare('SELECT * FROM mc_lembretes WHERE paciente_id=? AND ativo=1 ORDER BY horario');$s->execute([$id]);$lista=$s->fetchAll();
} catch(RuntimeException $e){$erro=$e instanceof PDOException?'Não foi possível acessar os lembretes. Verifique a migração.':$e->getMessage();}catch(Throwable $e){error_log($e->getMessage());$erro='Não foi possível acessar os lembretes.';}
$tituloPagina='Lembretes';require dirname(__DIR__).'/includes/header.php';?>
<section class="section"><div class="container container-narrow"><h1>Lembretes de medicamentos</h1><p>Organize seus próprios horários conforme a orientação recebida. Avisos aparecem quando você acessa a plataforma; não substituem alarmes externos.</p>
<?php if($erro):?><p role="alert"><?=e($erro)?></p><?php endif;?><?php if($aviso):?><p role="status"><?=e($aviso)?></p><?php endif;?>
<section class="card"><h2>Novo lembrete</h2><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="acao" value="criar">
<div class="form-group"><label for="desc">Descrição</label><input id="desc" name="descricao" required maxlength="150"></div><div class="form-group"><label for="hora">Horário</label><input id="hora" name="horario" type="time" required></div><div class="form-group"><label for="freq">Repetir a cada quantos dias?</label><input id="freq" name="intervalo" type="number" min="1" max="30" value="1" required></div><button class="btn btn-primary">Cadastrar</button></form></section>
<section class="card"><h2>Meus lembretes ativos</h2><?php if(!$lista):?><p>Nenhum lembrete ativo.</p><?php endif;?>
<?php foreach($lista as $l):?><form method="post" style="margin:1rem 0"><strong><?=e($l['descricao'])?></strong> — <?=e(substr($l['horario'],0,5))?>, a cada <?=(int)$l['intervalo_dias']?> dia(s).<input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="acao" value="desativar"><input type="hidden" name="id" value="<?=(int)$l['id']?>"><button class="btn btn-ghost" type="submit">Desativar</button></form><?php endforeach;?></section></div></section><?php require dirname(__DIR__).'/includes/footer.php';?>
