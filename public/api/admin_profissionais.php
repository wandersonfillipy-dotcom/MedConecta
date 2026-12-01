<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$usuario = usuario_logado();

if (!$usuario) {
    json_response([
        'ok' => false,
        'erro' => 'Usuário não autenticado.'
    ], 401);
}

if (($usuario['perfil'] ?? '') !== 'administrador') {
    json_response([
        'ok' => false,
        'erro' => 'Você não possui permissão.'
    ], 403);
}

$metodo = $_SERVER['REQUEST_METHOD'];

try {
    $pdo = db();

    if ($metodo === 'GET') {
        $profissionais = $pdo->query(
            "SELECT id, nome, email
             FROM pacientes
             WHERE perfil = 'profissional'
             ORDER BY nome"
        )->fetchAll(PDO::FETCH_ASSOC);

        $especialidades = $pdo->query(
            "SELECT id, nome
             FROM especialidades
             WHERE ativo = 1
             ORDER BY nome"
        )->fetchAll(PDO::FETCH_ASSOC);

        $vinculos = $pdo->query(
            "SELECT profissional_id, especialidade_id
             FROM profissional_especialidades"
        )->fetchAll(PDO::FETCH_ASSOC);

        json_response([
            'ok' => true,
            'profissionais' => $profissionais,
            'especialidades' => $especialidades,
            'vinculos' => $vinculos
        ]);
    }

    if ($metodo !== 'POST') {
        json_response([
            'ok' => false,
            'erro' => 'Método não permitido.'
        ], 405);
    }

    $dados = json_decode(
        file_get_contents('php://input'),
        true
    );

    if (!is_array($dados)) {
        json_response([
            'ok' => false,
            'erro' => 'Dados inválidos.'
        ], 400);
    }

    if (!validar_csrf($dados['csrf'] ?? null)) {
        json_response([
            'ok' => false,
            'erro' => 'Token de segurança inválido.'
        ], 403);
    }

    $profissionalId = filter_var(
        $dados['profissional_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $idsEspecialidades = $dados['especialidades'] ?? null;

    if (
        !$profissionalId ||
        !is_array($idsEspecialidades)
    ) {
        json_response([
            'ok' => false,
            'erro' => 'Selecione um profissional e as especialidades.'
        ], 422);
    }

    $idsEspecialidades = array_values(array_unique(
        array_map('intval', $idsEspecialidades)
    ));

    if (in_array(0, $idsEspecialidades, true)) {
        json_response([
            'ok' => false,
            'erro' => 'Especialidade inválida.'
        ], 422);
    }

    $stmt = $pdo->prepare(
        "SELECT id FROM pacientes
         WHERE id = :id AND perfil = 'profissional'"
    );
    $stmt->execute(['id' => $profissionalId]);

    if (!$stmt->fetch()) {
        json_response([
            'ok' => false,
            'erro' => 'Profissional não encontrado. Confira o perfil do usuário.'
        ], 404);
    }

    if ($idsEspecialidades) {
        $placeholders = implode(
            ',',
            array_fill(0, count($idsEspecialidades), '?')
        );

        $stmt = $pdo->prepare(
            "SELECT COUNT(*)
             FROM especialidades
             WHERE ativo = 1 AND id IN ($placeholders)"
        );
        $stmt->execute($idsEspecialidades);

        if ((int) $stmt->fetchColumn() !== count($idsEspecialidades)) {
            json_response([
                'ok' => false,
                'erro' => 'Uma ou mais especialidades são inválidas ou estão inativas.'
            ], 422);
        }
    }

    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        'DELETE FROM profissional_especialidades
         WHERE profissional_id = :id'
    );
    $stmt->execute(['id' => $profissionalId]);

    if ($idsEspecialidades) {
        $stmt = $pdo->prepare(
            'INSERT INTO profissional_especialidades
             (profissional_id, especialidade_id)
             VALUES (:profissional_id, :especialidade_id)'
        );

        foreach ($idsEspecialidades as $especialidadeId) {
            $stmt->execute([
                'profissional_id' => $profissionalId,
                'especialidade_id' => $especialidadeId
            ]);
        }
    }

    $pdo->commit();

    registrar_log(
        'vinculo_especialidades',
        'Especialidades atualizadas para o profissional ' . $profissionalId,
        (int) $usuario['id']
    );

    json_response([
        'ok' => true,
        'mensagem' => 'Especialidades do profissional salvas com sucesso.'
    ]);

} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log(
        '[MedConecta admin_profissionais] ' .
        $e->getMessage()
    );

    json_response([
        'ok' => false,
        'erro' => 'Erro ao processar as especialidades. Consulte o log do PHP.'
    ], 500);
}
