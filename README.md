# HCPservidor

Site e API de contas para Hazes Contra Pomberos, usando PHP 8.2+ e PostgreSQL.

## Requisitos
- PHP 8.2+ com extensões pdo e pdo_pgsql
- PostgreSQL 14+
- Composer 2
- Apache com mod_rewrite ou servidor web apontando para public/

## Instalação
1. Clone o repositório. Configure DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASSWORD e TOKEN_TTL_HOURS nas Environment Variables do Render. O arquivo .env.example é apenas um modelo; o PHP não o carrega automaticamente.
2. Crie o banco: CREATE DATABASE hcp;
3. Execute database/schema.sql no banco hcp. Se o banco já existia de uma versão anterior, execute apenas database/migration_001_seguranca.sql.
4. Execute composer install.
5. Configure public/ como DocumentRoot. Para desenvolvimento, use Apache com mod_rewrite ou configure um roteador para encaminhar /api/* a public/api.php.

## API
Todas as rotas usam JSON.

| Método | Rota | Descrição |
|---|---|---|
| POST | /api/game/register | Criar conta |
| POST | /api/game/login | Entrar e receber token |
| POST | /api/game/logout | Encerrar a sessão e invalidar o token (Bearer token) |
| GET | /api/game/profile | Consultar perfil (Bearer token) |
| POST | /api/game/save | Salvar progresso (Bearer token) |
| GET | /api/game/save | Carregar progresso (Bearer token) |

Cadastro: POST /api/game/register com username, email e password.
Login: POST /api/game/login com identity (usuário ou e-mail) e password.
Nas rotas protegidas, envie Authorization: Bearer TOKEN_RECEBIDO.
Salvar: POST /api/game/save com {"save_data":{"fase":2}}.
Carregar: GET /api/game/save devolve save_data, updated_at e size_bytes.

O site (aba **Meus saves**) mostra o save formatado, com opção de ver o JSON bruto, copiar e baixar.

## Segurança
- Use HTTPS em produção.
- Não coloque credenciais do banco no jogo nem no Git.
- O CORS foi removido porque o site e a API são servidos pela mesma origem e o cliente Java do jogo não usa CORS. Se futuramente um site em outro domínio chamar a API pelo navegador, será necessário configurar CORS restrito.
- Senhas usam password_hash/password_verify e tokens aleatórios são armazenados no banco apenas como SHA-256.
- Há limite de tentativas: 8 logins errados por usuário/e-mail e 30 por IP a cada 15 min; 10 cadastros por IP por hora (tabela auth_attempts).
- Tokens expirados são limpos automaticamente, cada jogador mantém no máximo 10 tokens ativos e o logout invalida o token no banco.
- O Apache envia cabeçalhos de segurança (CSP, nosniff, frame DENY, HSTS) pelo public/.htaccess.
- Ainda faltam, antes de abrir ao público: verificação de e-mail, recuperação de senha, exclusão de conta, política de privacidade (LGPD) e monitoramento.
- O salvamento é limitado a 64 KB e substitui o salvamento anterior do jogador.

## Estrutura
- database/schema.sql: tabelas PostgreSQL
- public/index.php: página do site (cadastro, login e painel)
- public/assets/: style.css e app.js do site
- public/api.php: API REST
- src/: conexão, autenticação, limite de tentativas e utilitários HTTP


## Deploy no Render

1. No Render, crie um **Web Service** e conecte este repositório, branch `main`.
2. Selecione **Docker** como ambiente. O Render detecta o `Dockerfile` na raiz.
3. O servidor Apache escuta na porta 10000. Configure o Health Check Path como `/health.php`.
4. Crie um banco **Render Postgres** separado. Copie os dados de conexão internos para as variáveis de ambiente do Web Service:
   - `DB_HOST`: hostname interno do banco
   - `DB_PORT`: porta do banco (normalmente 5432)
   - `DB_NAME`: nome do banco
   - `DB_USER`: usuário do banco
   - `DB_PASSWORD`: senha do banco
   - `DB_SSLMODE` (opcional): `require` por padrão
   - `TOKEN_TTL_HOURS` (opcional): validade do login em horas, 168 por padrão
5. O site e a API usam a mesma origem, então não há CORS. O cliente Java do jogo também não depende dele.
6. Execute `database/schema.sql` no banco Render Postgres antes de testar cadastro e login.

**Disponibilidade:** serviços web gratuitos entram em suspensão após 15 minutos sem tráfego e o Postgres gratuito expira após 30 dias. Para ficar realmente disponível 24/7 e manter os dados, escolha planos pagos adequados para o Web Service e para o banco. Consulte os preços atuais do Render antes de confirmar recursos.

Não adicione senhas do banco ao GitHub. Cadastre-as somente em Environment do Render.
