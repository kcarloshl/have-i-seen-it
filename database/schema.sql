CREATE TABLE IF NOT EXISTS producoes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,

    usuario_uid TEXT NOT NULL,
    titulo TEXT NOT NULL,

    tipo TEXT NOT NULL
        CHECK (tipo IN ('Filme', 'Série')),

    genero TEXT,
    ano_lancamento INTEGER,
    diretor_criador TEXT,

    duracao_minutos INTEGER,
    total_temporadas INTEGER,

    status TEXT NOT NULL
        CHECK (status IN (
            'Quero assistir',
            'Assistindo',
            'Concluído'
        )),

    avaliacao REAL
        CHECK (
            avaliacao IS NULL
            OR (
                avaliacao >= 0
                AND avaliacao <= 10
                AND avaliacao * 10 = CAST(avaliacao * 10 AS INTEGER)
            )
        ),

    data_visualizacao TEXT,
    observacoes TEXT,

    criado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
