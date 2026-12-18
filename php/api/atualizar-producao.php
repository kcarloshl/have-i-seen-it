<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/firebase.php';
require_once __DIR__ . '/../config/validacao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderErro(405, 'Método não permitido.');
}

$usuarioUid = verificarUsuario();

$dados = json_decode(file_get_contents('php://input'), true);

if (!is_array($dados)) {
    responderErro(400, 'Dados inválidos.');
}

$id = filter_var($dados['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id === false) {
    responderErro(400, 'ID da produção inválido.');
}

$p = validarProducao($dados);

try {
    $sql = "UPDATE producoes SET
                titulo = :titulo,
                tipo = :tipo,
                genero = :genero,
                ano_lancamento = :ano_lancamento,
                diretor_criador = :diretor_criador,
                duracao_minutos = :duracao_minutos,
                total_temporadas = :total_temporadas,
                status = :status,
                avaliacao = :avaliacao,
                data_visualizacao = :data_visualizacao,
                observacoes = :observacoes,
                poster_url = :poster_url,
                tmdb_id = :tmdb_id,
                sinopse = :sinopse,
                atualizado_em = CURRENT_TIMESTAMP
            WHERE id = :id
            AND usuario_uid = :usuario_uid";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([':id' => $id, ':usuario_uid' => $usuarioUid] + array_combine(
        array_map(fn ($c) => ':' . $c, array_keys($p)),
        array_values($p)
    ));

    if ($stmt->rowCount() === 0) {
        responderErro(404, 'Produção não encontrada.');
    }

    echo json_encode(['mensagem' => 'Produção atualizada com sucesso!']);
} catch (PDOException $e) {
    responderErro(500, 'Erro ao atualizar a produção.');
}