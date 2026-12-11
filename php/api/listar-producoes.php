<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/firebase.php';

try {
    $usuarioUid = verificarUsuario();

    $sql = "SELECT * FROM producoes
            WHERE usuario_uid = :usuario_uid";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':usuario_uid' => $usuarioUid
    ]);

    $producoes = $stmt->fetchAll();

    echo json_encode($producoes);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        'erro' => 'Erro ao consultar as produções.'
    ]);
}
