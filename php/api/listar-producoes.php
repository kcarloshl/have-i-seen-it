<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';

try {
    $sql = "SELECT * FROM producoes";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $producoes = $stmt->fetchAll();

    echo json_encode($producoes);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        'erro' => 'Erro ao consultar as produções.'
    ]);
}
