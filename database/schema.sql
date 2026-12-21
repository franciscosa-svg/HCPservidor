CREATE TABLE IF NOT EXISTS players (
 id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
 username VARCHAR(24) NOT NULL UNIQUE,
 email VARCHAR(254) NOT NULL UNIQUE,
 password_hash TEXT NOT NULL,
 created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
 updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
-- Impede "Ana" e "ana" como contas diferentes (o login ignora maiúsculas/minúsculas).
CREATE UNIQUE INDEX IF NOT EXISTS players_username_lower_idx ON players (LOWER(username));

CREATE TABLE IF NOT EXISTS player_tokens (
 id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
 player_id BIGINT NOT NULL REFERENCES players(id) ON DELETE CASCADE,
 token_hash CHAR(64) NOT NULL UNIQUE,
 expires_at TIMESTAMPTZ NOT NULL,
 created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
CREATE INDEX IF NOT EXISTS player_tokens_player_id_idx ON player_tokens(player_id);
CREATE INDEX IF NOT EXISTS player_tokens_expires_at_idx ON player_tokens(expires_at);

CREATE TABLE IF NOT EXISTS game_saves (
 player_id BIGINT PRIMARY KEY REFERENCES players(id) ON DELETE CASCADE,
 save_data JSONB NOT NULL DEFAULT '{}'::jsonb,
 updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

-- Controle de tentativas (limite de login/cadastro). key_hash é um SHA-256, nunca o dado original.
CREATE TABLE IF NOT EXISTS auth_attempts (
 id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
 kind VARCHAR(16) NOT NULL,
 key_hash CHAR(64) NOT NULL,
 created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
CREATE INDEX IF NOT EXISTS auth_attempts_lookup_idx ON auth_attempts(kind, key_hash, created_at);
