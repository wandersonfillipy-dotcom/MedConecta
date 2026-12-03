<?php
declare(strict_types=1);

// A autorização é consultada no banco a cada requisição.
function mc_pode_ler_prontuario(PDO $pdo, array $usuario, int $pacienteId): bool {
    $id = (int)$usuario['id'];
    $perfil = $usuario['perfil'] ?? '';
    if ($pacienteId <= 0) return false;
    if ($perfil === 'paciente') return $id === $pacienteId;
    $sql = match ($perfil) {
        'profissional' => 'SELECT 1 FROM autorizacoes_prontuario WHERE paciente_id=? AND profissional_id=?',
        'cuidador' => 'SELECT 1 FROM vinculos_cuidador WHERE paciente_id=? AND cuidador_id=?',
        default => null
    };
    if (!$sql) return false;
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$pacienteId,$id]);
    return (bool)$stmt->fetchColumn();
}
