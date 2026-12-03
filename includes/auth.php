<?php

declare(strict_types=1);

function usuario_logado(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

function pagina_por_perfil(string $perfil): string
{
    $paginas = [
        'paciente' => 'dashboard.php',
        'profissional' => 'profissional.php',
        'cuidador' => 'cuidador.php',
        'administrador' => 'admin.php',
    ];

    return $paginas[$perfil] ?? 'login.php';
}

function exigir_login(): void
{
    if (!usuario_logado()) {
        header('Location: ' . url('login.php'));
        exit;
    }
}

function exigir_perfil(array $perfisPermitidos): void
{
    exigir_login();

    $usuario = usuario_logado();
    $perfil = $usuario['perfil'] ?? '';

    if (!in_array($perfil, $perfisPermitidos, true)) {

        http_response_code(403);

        $destino = pagina_por_perfil($perfil);

        echo '<!DOCTYPE html>';
        echo '<html lang="pt-BR">';
        echo '<head>';
        echo '<meta charset="UTF-8">';
        echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
        echo '<title>Acesso negado | MedConecta</title>';

        echo '<style>
            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                font-family: Arial, sans-serif;
                background: #f2f8f8;
                color: #304057;
            }

            header {
                background: #ffffff;
                padding: 24px;
                text-align: center;
                border-bottom: 1px solid #d1e5e5;
            }

            header strong {
                color: #22988e;
                font-size: 26px;
            }

            main {
                max-width: 580px;
                margin: 60px auto;
                padding: 20px;
            }

            .card {
                background: #ffffff;
                padding: 36px;
                border: 1px solid #d1e5e5;
                border-radius: 14px;
                text-align: center;
                box-shadow: 0 5px 20px rgba(0,0,0,.06);
            }

            h1 {
                font-size: 28px;
                margin-bottom: 16px;
            }

            p {
                line-height: 1.7;
            }

            .icone {
                font-size: 48px;
            }

            .btn {
                display: inline-block;
                margin-top: 20px;
                padding: 14px 24px;
                background: #187e76;
                color: #ffffff;
                border-radius: 8px;
                text-decoration: none;
                font-weight: bold;
            }

            .btn:hover {
                background: #12655e;
            }

            .btn:focus-visible {
                outline: 3px solid #304057;
                outline-offset: 4px;
            }

            footer {
                text-align: center;
                padding: 24px;
                font-size: 14px;
            }
        </style>';

        echo '</head>';
        echo '<body>';

        echo '<header><strong>MedConecta</strong></header>';

        echo '<main>';
        echo '<section class="card" aria-labelledby="titulo">';

        echo '<div class="icone" aria-hidden="true">🔒</div>';

        echo '<h1 id="titulo">Acesso não autorizado</h1>';

        echo '<p>Seu perfil não possui permissão para acessar esta página.</p>';

        echo '<p>Para sua segurança e privacidade, algumas funcionalidades são restritas a usuários autorizados.</p>';

        echo '<a class="btn" href="'
            . e(url($destino))
            . '">Voltar ao meu painel</a>';

        echo '</section>';
        echo '</main>';

        echo '<footer>MedConecta — Cuidado que conecta.</footer>';

        echo '</body>';
        echo '</html>';

        exit;
    }
}

function usuario_tem_perfil(string $perfil): bool
{
    $usuario = usuario_logado();

    if (!$usuario) {
        return false;
    }

    return ($usuario['perfil'] ?? '') === $perfil;
}

function fazer_login(array $paciente): void
{
    session_regenerate_id(true);

    $_SESSION['usuario'] = [
        'id' => (int) $paciente['id'],
        'nome' => $paciente['nome'],
        'email' => $paciente['email'],
        'cpf' => $paciente['cpf'],
        'perfil' => $paciente['perfil'] ?? 'paciente',
    ];
}

function fazer_logout(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}