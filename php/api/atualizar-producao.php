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

$titulo = trim($dados['titulo'] ?? '');
$tipo = $dados['tipo'] ?? '';
$status = $dados['status'] ?? '';

if (
    $titulo === ''
    || !in_array($tipo, ['Filme', 'Série'], true)
    || !in_array($status, [
        'Quero assistir',
        'Assistindo',
        'Concluído'
    ], true)
) {
    http_response_code(400);

    echo json_encode([
        'erro' => 'Preencha corretamente os campos obrigatórios.'
    ]);

    exit;
}

$genero = $dados['genero'] ?? null;
$anoLancamento = $dados['anoLancamento'] ?? null;
$diretorCriador = $dados['diretorCriador'] ?? null;
$duracaoMinutos = $dados['duracaoMinutos'] ?? null;
$totalTemporadas = $dados['totalTemporadas'] ?? null;
$avaliacao = $dados['avaliacao'] ?? null;
$dataVisualizacao = $dados['dataVisualizacao'] ?? null;
$observacoes = $dados['observacoes'] ?? null;

if ($avaliacao !== null) {
    if (
        !is_numeric($avaliacao)
        || $avaliacao < 0
        || $avaliacao > 10
        || round((float) $avaliacao, 1) != (float) $avaliacao
    ) {
        http_response_code(400);

        echo json_encode([
            'erro' => 'A avaliação deve estar entre 0 e 10, com no máximo uma casa decimal.'
        ]);

        exit;
    }
}

if ($anoLancamento !== null) {
    if (
        !filter_var($anoLancamento, FILTER_VALIDATE_INT)
        || $anoLancamento < 1888
        || $anoLancamento > 2100
    ) {
        http_response_code(400);

        echo json_encode([
            'erro' => 'Ano de lançamento inválido.'
        ]);

        exit;
    }
}

if ($duracaoMinutos !== null && $duracaoMinutos !== '') {
    if (
        !filter_var($duracaoMinutos, FILTER_VALIDATE_INT)
        || $duracaoMinutos < 1
    ) {
        http_response_code(400);

        echo json_encode([
            'erro' => 'Duração inválida.'
        ]);

        exit;
    }
}

if ($totalTemporadas !== null && $totalTemporadas !== '') {
    if (
        !filter_var($totalTemporadas, FILTER_VALIDATE_INT)
        || $totalTemporadas < 1
    ) {
        http_response_code(400);

        echo json_encode([
            'erro' => 'Quantidade de temporadas inválida.'
        ]);

        exit;
    }
}

if (
    $tipo === 'Filme'
    && $totalTemporadas !== null
    && $totalTemporadas !== ''
) {
    http_response_code(400);

    echo json_encode([
        'erro' => 'Filmes não devem possuir quantidade de temporadas.'
    ]);

    exit;
}

if (
    $tipo === 'Série'
    && $duracaoMinutos !== null
    && $duracaoMinutos !== ''
) {
    http_response_code(400);

    echo json_encode([
        'erro' => 'Séries não devem possuir duração em minutos.'
    ]);

    exit;
}

if ($dataVisualizacao !== null) {
    $data = DateTime::createFromFormat('Y-m-d', $dataVisualizacao);

    if (
        !$data
        || $data->format('Y-m-d') !== $dataVisualizacao
    ) {
        http_response_code(400);

        echo json_encode([
            'erro' => 'Data de visualização inválida.'
        ]);

        exit;
    }
}

$genero = $genero !== '' ? $genero : null;
$anoLancamento = $anoLancamento !== '' ? $anoLancamento : null;
$diretorCriador = $diretorCriador !== '' ? $diretorCriador : null;
$duracaoMinutos = $duracaoMinutos !== '' ? $duracaoMinutos : null;
$totalTemporadas = $totalTemporadas !== '' ? $totalTemporadas : null;
$avaliacao = $avaliacao !== '' ? $avaliacao : null;
$dataVisualizacao = $dataVisualizacao !== '' ? $dataVisualizacao : null;
$observacoes = $observacoes !== '' ? $observacoes : null;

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
            atualizado_em = CURRENT_TIMESTAMP
        WHERE id = :id
        AND usuario_uid = :usuario_uid";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':titulo' => $titulo,
    ':tipo' => $tipo,
    ':genero' => $genero,
    ':ano_lancamento' => $anoLancamento,
    ':diretor_criador' => $diretorCriador,
    ':duracao_minutos' => $duracaoMinutos,
    ':total_temporadas' => $totalTemporadas,
    ':status' => $status,
    ':avaliacao' => $avaliacao,
    ':data_visualizacao' => $dataVisualizacao,
    ':observacoes' => $observacoes,
    ':id' => $id,
    ':usuario_uid' => $usuarioUid
]);

http_response_code(200);

echo json_encode([
    'mensagem' => 'Produção atualizada com sucesso!'
]);
