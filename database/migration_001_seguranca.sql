-- Rode UMA vez no banco que já existe (Render Postgres), caso ele já tenha sido criado
-- com o schema antigo. Pode rodar de novo sem problema (usa IF NOT EXISTS).

-- 1) Antes, veja se já existem usuários repetidos com maiúscula/minúscula diferente:
--    SELECT LOWER(username), COUNT(*) FROM players GROUP BY 1 HAVING COUNT(*) > 1;
--    Se aparecer alguma linha, renomeie uma das contas antes de continuar.

CREATE UNIQUE INDEX IF NOT EXISTS players_username_lower_idx ON players (LOWER(username));

CREATE TABLE IF NOT EXISTS auth_attempts (
 id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
 kind VARCHAR(16) NOT NULL,
 key_hash CHAR(64) NOT NULL,
 created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
CREATE INDEX IF NOT EXISTS auth_attempts_lookup_idx ON auth_attempts(kind, key_hash, created_at);
