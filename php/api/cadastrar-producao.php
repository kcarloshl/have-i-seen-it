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

$avaliacao = $dados['avaliacao'] ?? null;

if ($avaliacao !== null && $avaliacao !== '') {
    if (
        !is_numeric($avaliacao)
        || $avaliacao < 0
        || $avaliacao > 10
        || (float) $avaliacao * 10 != (int) ((float) $avaliacao * 10)
    ) {
        http_response_code(400);

        echo json_encode([
            'erro' => 'A avaliação deve estar entre 0 e 10, com no máximo uma casa decimal.'
        ]);

        exit;
    }

    $avaliacao = (float) $avaliacao;
} else {
    $avaliacao = null;
}

$genero = trim($dados['genero'] ?? '');
$anoLancamento = $dados['anoLancamento'] ?? null;
$diretorCriador = trim($dados['diretorCriador'] ?? '');
$duracaoMinutos = $dados['duracaoMinutos'] ?? null;
$totalTemporadas = $dados['totalTemporadas'] ?? null;
$dataVisualizacao = $dados['dataVisualizacao'] ?? null;
$observacoes = trim($dados['observacoes'] ?? '');

if (
    $anoLancamento !== null
    && $anoLancamento !== ''
    && (!filter_var($anoLancamento, FILTER_VALIDATE_INT)
        || $anoLancamento < 1888
        || $anoLancamento > 2100)
) {
    http_response_code(400);

    echo json_encode([
        'erro' => 'Ano de lançamento inválido.'
    ]);

    exit;
}

if (
    $duracaoMinutos !== null
    && $duracaoMinutos !== ''
    && (!filter_var($duracaoMinutos, FILTER_VALIDATE_INT)
        || $duracaoMinutos < 1)
) {
    http_response_code(400);

    echo json_encode([
        'erro' => 'Duração inválida.'
    ]);

    exit;
}

if (
    $totalTemporadas !== null
    && $totalTemporadas !== ''
    && (!filter_var($totalTemporadas, FILTER_VALIDATE_INT)
        || $totalTemporadas < 1)
) {
    http_response_code(400);

    echo json_encode([
        'erro' => 'Total de temporadas inválido.'
    ]);

    exit;
}

if ($tipo === 'Filme' && $totalTemporadas !== null && $totalTemporadas !== '') {
    http_response_code(400);

    echo json_encode([
        'erro' => 'Filmes não devem possuir total de temporadas.'
    ]);

    exit;
}

if ($tipo === 'Série' && $duracaoMinutos !== null && $duracaoMinutos !== '') {
    http_response_code(400);

    echo json_encode([
        'erro' => 'Séries não devem possuir duração de filme.'
    ]);

    exit;
}

if ($dataVisualizacao !== null && $dataVisualizacao !== '') {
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
} else {
    $dataVisualizacao = null;
}

$anoLancamento = $anoLancamento === '' ? null : $anoLancamento;
$duracaoMinutos = $duracaoMinutos === '' ? null : $duracaoMinutos;
$totalTemporadas = $totalTemporadas === '' ? null : $totalTemporadas;
$genero = $genero === '' ? null : $genero;
$diretorCriador = $diretorCriador === '' ? null : $diretorCriador;
$observacoes = $observacoes === '' ? null : $observacoes;

$sql = "INSERT INTO producoes (
    usuario_uid,
    titulo,
    tipo,
    genero,
    ano_lancamento,
    diretor_criador,
    duracao_minutos,
    total_temporadas,
    status,
    avaliacao,
    data_visualizacao,
    observacoes
) VALUES (
    :usuario_uid,
    :titulo,
    :tipo,
    :genero,
    :ano_lancamento,
    :diretor_criador,
    :duracao_minutos,
    :total_temporadas,
    :status,
    :avaliacao,
    :data_visualizacao,
    :observacoes
)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':usuario_uid' => $usuarioUid,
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
    ':observacoes' => $observacoes
]);

http_response_code(201);

echo json_encode([
    'mensagem' => 'Produção cadastrada com sucesso!'
]);