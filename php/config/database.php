<?php

$caminhoLocal = 'C:/xampp/private/have_i_seen_it_v2.db';

$caminhoHospedagem = dirname(__DIR__, 2)
    . '/private/have_i_seen_it.db';

$databasePath = file_exists($caminhoLocal)
    ? $caminhoLocal
    : $caminhoHospedagem;

try {
    $pdo = new PDO('sqlite:' . $databasePath);

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {
    die('Erro ao conectar ao banco de dados.');
}
