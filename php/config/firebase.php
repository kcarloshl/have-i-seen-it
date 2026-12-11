<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use Kreait\Firebase\Factory;

$caminhoLocal = 'C:/xampp/private/firebase-service-account.json';

$caminhoHospedagem = dirname(__DIR__, 2)
    . '/private/firebase-service-account.json';

$caminhoCredencial = file_exists($caminhoLocal)
    ? $caminhoLocal
    : $caminhoHospedagem;

$factory = (new Factory)
    ->withServiceAccount($caminhoCredencial);

$auth = $factory->createAuth();

function verificarUsuario(): string
{
    global $auth;

    $cabecalho = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

    if (
        $cabecalho === ''
        && function_exists('getallheaders')
    ) {
        $cabecalhos = getallheaders();

        $cabecalho = $cabecalhos['Authorization']
            ?? $cabecalhos['authorization']
            ?? '';
    }

    if (!preg_match('/Bearer\s+(.+)/', $cabecalho, $matches)) {
        http_response_code(401);

        echo json_encode([
            'erro' => 'Usuário não autenticado.'
        ]);

        exit;
    }

    try {
        $token = $auth->verifyIdToken($matches[1]);

        return $token->claims()->get('sub');
    } catch (Throwable $e) {
        http_response_code(401);

        echo json_encode([
            'erro' => 'Token de autenticação inválido ou expirado.'
        ]);

        exit;
    }
}
