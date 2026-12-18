<?php

function responderErro(int $codigo, string $mensagem): never
{
    http_response_code($codigo);

    echo json_encode(['erro' => $mensagem]);

    exit;
}

function lerInteiro($valor, string $nome, int $min, ?int $max = null): ?int
{
    if ($valor === null || $valor === '') {
        return null;
    }

    $opcoes = ['min_range' => $min];

    if ($max !== null) {
        $opcoes['max_range'] = $max;
    }

    $inteiro = filter_var($valor, FILTER_VALIDATE_INT, ['options' => $opcoes]);

    if ($inteiro === false) {
        responderErro(400, "$nome inválido(a).");
    }

    return $inteiro;
}

function lerTexto($valor, int $tamanhoMaximo = 255): ?string
{
    $texto = trim((string) ($valor ?? ''));

    if ($texto === '') {
        return null;
    }

    if (mb_strlen($texto) > $tamanhoMaximo) {
        responderErro(400, 'Um dos textos informados é muito longo.');
    }

    return $texto;
}

function validarProducao(array $dados): array
{
    $titulo = lerTexto($dados['titulo'] ?? null, 200);
    $tipo = $dados['tipo'] ?? '';
    $status = $dados['status'] ?? '';

    if (
        $titulo === null
        || !in_array($tipo, ['Filme', 'Série'], true)
        || !in_array($status, ['Quero assistir', 'Assistindo', 'Concluído'], true)
    ) {
        responderErro(400, 'Preencha corretamente os campos obrigatórios.');
    }

    //Avaliação
    $avaliacao = $dados['avaliacao'] ?? null;

    if ($avaliacao === null || $avaliacao === '') {
        $avaliacao = null;
    } else {
        if (!is_numeric($avaliacao)) {
            responderErro(400, 'Avaliação inválida.');
        }

        $avaliacao = (float) $avaliacao;

        if (
            $avaliacao < 0
            || $avaliacao > 10
            || abs($avaliacao * 10 - round($avaliacao * 10)) > 1e-9
        ) {
            responderErro(400, 'A avaliação deve estar entre 0 e 10, com no máximo uma casa decimal.');
        }

        $avaliacao = round($avaliacao, 1);
    }

    $duracao = lerInteiro($dados['duracaoMinutos'] ?? null, 'Duração', 1);
    $temporadas = lerInteiro($dados['totalTemporadas'] ?? null, 'Total de temporadas', 1);

    if ($tipo === 'Filme' && $temporadas !== null) {
        responderErro(400, 'Filmes não devem possuir total de temporadas.');
    }

    if ($tipo === 'Série' && $duracao !== null) {
        responderErro(400, 'Séries não devem possuir duração em minutos.');
    }

    //Data de visualização
    $dataVisualizacao = $dados['dataVisualizacao'] ?? null;

    if ($dataVisualizacao === null || $dataVisualizacao === '') {
        $dataVisualizacao = null;
    } else {
        $data = DateTime::createFromFormat('Y-m-d', $dataVisualizacao);

        if (!$data || $data->format('Y-m-d') !== $dataVisualizacao) {
            responderErro(400, 'Data de visualização inválida.');
        }
    }

    //Pôster: só aceita imagens do TMDB
    $posterUrl = lerTexto($dados['posterUrl'] ?? null, 300);

    if (
        $posterUrl !== null
        && !preg_match('#^https://image\.tmdb\.org/t/p/w\d+/[A-Za-z0-9_\-]+\.(jpg|png|webp)$#', $posterUrl)
    ) {
        responderErro(400, 'URL do pôster inválida.');
    }

    return [
        'titulo'            => $titulo,
        'tipo'              => $tipo,
        'genero'            => lerTexto($dados['genero'] ?? null, 150),
        'ano_lancamento'    => lerInteiro($dados['anoLancamento'] ?? null, 'Ano de lançamento', 1888, 2100),
        'diretor_criador'   => lerTexto($dados['diretorCriador'] ?? null, 200),
        'duracao_minutos'   => $duracao,
        'total_temporadas'  => $temporadas,
        'status'            => $status,
        'avaliacao'         => $avaliacao,
        'data_visualizacao' => $dataVisualizacao,
        'observacoes'       => lerTexto($dados['observacoes'] ?? null, 2000),
        'poster_url'        => $posterUrl,
        'tmdb_id'           => lerInteiro($dados['tmdbId'] ?? null, 'ID do TMDB', 1),
        'sinopse'           => lerTexto($dados['sinopse'] ?? null, 3000),
    ];
}