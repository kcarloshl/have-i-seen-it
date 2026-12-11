<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/firebase.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'erro' => 'Método não permitido.'
    ]);

    exit;
}

$usuarioUid = verificarUsuario();

$dados = json_decode(file_get_contents('php://input'), true);

if (!$dados) {
    http_response_code(400);

    echo json_encode([
        'erro' => 'Dados inválidos.'
    ]);

    exit;
}

$id = $dados['id'] ?? null;

if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
    http_response_code(400);

    echo json_encode([
        'erro' => 'ID da produção inválido.'
    ]);

    exit;
}

$sqlVerificar = "SELECT id FROM producoes
                 WHERE id = :id
                 AND usuario_uid = :usuario_uid";

$stmtVerificar = $pdo->prepare($sqlVerificar);

$stmtVerificar->execute([
    ':id' => $id,
    ':usuario_uid' => $usuarioUid
]);

if (!$stmtVerificar->fetch()) {
    http_response_code(404);

    echo json_encode([
        'erro' => 'Produção não encontrada.'
    ]);

    exit;
}

$sql = "DELETE FROM producoes
        WHERE id = :id
        AND usuario_uid = :usuario_uid";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id,
    ':usuario_uid' => $usuarioUid
]);

http_response_code(200);

echo json_encode([
    'mensagem' => 'Produção excluída com sucesso!'
]);