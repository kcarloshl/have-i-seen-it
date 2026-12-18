ALTER TABLE producoes ADD COLUMN poster_url TEXT;
ALTER TABLE producoes ADD COLUMN tmdb_id INTEGER;
ALTER TABLE producoes ADD COLUMN sinopse TEXT;
ALTER TABLE producoes ADD COLUMN favorito INTEGER NOT NULL DEFAULT 0 CHECK (favorito IN (0, 1));
ALTER TABLE producoes ADD COLUMN temporada_atual INTEGER;
ALTER TABLE producoes ADD COLUMN episodio_atual INTEGER;

CREATE INDEX IF NOT EXISTS idx_producoes_usuario ON producoes(usuario_uid);