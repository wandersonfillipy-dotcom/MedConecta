<?php
declare(strict_types=1);
require_once dirname(__DIR__,2).'/includes/bootstrap.php';
$u=usuario_logado();
if (!$u) json_response(['ok'=>false,'erro'=>'Faça login.'],401);
if (!in_array($u['perfil'],['paciente','profissional'],true)) json_response(['ok'=>false,'erro'=>'Acesso negado.'],403);
$id=(int)$u['id'];
header('Cache-Control: private, no-store');
try {
    $pdo=db();
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        $d=json_decode(file_get_contents('php://input'),true) ?: $_POST;
        if (!validar_csrf($d['csrf']??null)) json_response(['ok'=>false,'erro'=>'Token inválido.'],403);
        if (($d['acao']??'')==='ler_chat') {
            $c=filter_var($d['conversa_id']??null,FILTER_VALIDATE_INT);
            $m=filter_var($d['mensagem_id']??null,FILTER_VALIDATE_INT);
            if (!$c || !$m || $c<1 || $m<1) json_response(['ok'=>false,'erro'=>'Identificador inválido.'],422);
            $s=$pdo->prepare('UPDATE mc_notificacoes SET lida_em=NOW() WHERE usuario_id=? AND conversa_id=? AND mensagem_id<=? AND lida_em IS NULL');
            $s->execute([$id,$c,$m]);
        } elseif (($d['acao']??'')==='ler') {
            $n=filter_var($d['id']??null,FILTER_VALIDATE_INT);
            if (!$n || $n<1) json_response(['ok'=>false,'erro'=>'Identificador inválido.'],422);
            $s=$pdo->prepare('UPDATE mc_notificacoes SET lida_em=NOW() WHERE usuario_id=? AND id=? AND lida_em IS NULL');
            $s->execute([$id,$n]);
        } else json_response(['ok'=>false,'erro'=>'Ação inválida.'],422);
        json_response(['ok'=>true]);
    }
    if ($_SERVER['REQUEST_METHOD']!=='GET') json_response(['ok'=>false,'erro'=>'Método inválido.'],405);
    if ($u['perfil']==='paciente') {
        // Lembrete único por consulta e horário. A geração ocorre ao abrir o sistema.
        $s=$pdo->prepare("INSERT IGNORE INTO mc_notificacoes(usuario_id,consulta_id,categoria,chave) SELECT paciente_id,id,'consulta',CONCAT('consulta:',id,':',data_hora) FROM consultas WHERE paciente_id=? AND status='agendada' AND data_hora BETWEEN NOW() AND DATE_ADD(NOW(),INTERVAL 1 DAY)");
        $s->execute([$id]);
        $pdo->beginTransaction();
        $s=$pdo->prepare('SELECT id,proximo_em,intervalo_dias FROM mc_lembretes WHERE paciente_id=? AND ativo=1 AND proximo_em<=NOW() FOR UPDATE');
        $s->execute([$id]);
        foreach ($s->fetchAll() as $l) {
            $ins=$pdo->prepare("INSERT IGNORE INTO mc_notificacoes(usuario_id,categoria,chave) VALUES (?,'medicamento',?)");
            $ins->execute([$id,'lembrete:'.$l['id'].':'.$l['proximo_em']]);
            $dias=max(1,(int)$l['intervalo_dias']);
            $prox=new DateTimeImmutable($l['proximo_em']);
            $agora=new DateTimeImmutable();
            $passados=(int)$prox->diff($agora)->days;
            $prox=$prox->modify('+'.((intdiv($passados,$dias)+1)*$dias).' days');
            $up=$pdo->prepare('UPDATE mc_lembretes SET proximo_em=? WHERE id=? AND paciente_id=?');
            $up->execute([$prox->format('Y-m-d H:i:s'),$l['id'],$id]);
        }
        $pdo->commit();
    }
    $s=$pdo->prepare('SELECT COUNT(*) FROM mc_notificacoes WHERE usuario_id=? AND lida_em IS NULL'); $s->execute([$id]); $total=(int)$s->fetchColumn();
    $s=$pdo->prepare('SELECT id,conversa_id,consulta_id,categoria,criado_em,lida_em FROM mc_notificacoes WHERE usuario_id=? ORDER BY (lida_em IS NULL) DESC,id DESC LIMIT 50');
    $s->execute([$id]); $lista=$s->fetchAll();
    $s=$pdo->prepare("SELECT conversa_id,consulta_id,COUNT(*) AS total FROM mc_notificacoes WHERE usuario_id=? AND lida_em IS NULL AND categoria='mensagem' GROUP BY conversa_id,consulta_id"); $s->execute([$id]);
    json_response(['ok'=>true,'total'=>$total,'notificacoes'=>$lista,'mensagens_por_conversa'=>$s->fetchAll()]);
} catch(Throwable $e) {
    if(isset($pdo)&&$pdo->inTransaction()) $pdo->rollBack();
    error_log('Notificações MedConecta: '.$e->getMessage());
    json_response(['ok'=>false,'erro'=>'Não foi possível consultar notificações. Verifique a migração.'],500);
}
