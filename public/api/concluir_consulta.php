<?php
declare(strict_types=1);
require_once dirname(__DIR__,2).'/includes/bootstrap.php';
exigir_perfil(['profissional']);
if ($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); exit('Método não permitido.'); }
if (!validar_csrf($_POST['csrf']??null)) { http_response_code(403); exit('Token inválido.'); }
$id=filter_var($_POST['consulta_id']??null,FILTER_VALIDATE_INT);
$resultado='erro';
if ($id && $id>0 && ($_POST['confirmacao']??'')==='1') {
    try {
        $s=db()->prepare("UPDATE consultas SET status='realizada' WHERE id=? AND profissional_id=? AND status='agendada' AND data_hora<=NOW()");
        $s->execute([$id,(int)usuario_logado()['id']]);
        if ($s->rowCount()===1) $resultado='ok';
    } catch (Throwable $e) { error_log('Conclusão de consulta: '.$e->getMessage()); }
}
header('Location: '.url('profissional.php?mc_resultado='.$resultado).'#mc-resumo-profissional',true,303);
exit;