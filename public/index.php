<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>HCP — Central do jogador</title>
    <meta name="description" content="Central de contas do jogo Hazes Contra Pomberos: crie sua conta, entre e veja seus saves.">
    <meta name="theme-color" content="#13231a">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' fill='%2313231a'/%3E%3Ctext x='16' y='23' font-size='20' text-anchor='middle' fill='%2383b85e' font-family='sans-serif' font-weight='700'%3EH%3C/text%3E%3C/svg%3E">
    <link rel="stylesheet" href="/assets/style.css?v=2">
</head>

<body>
    <div class="shell">
        <section id="auth-screen" class="panel auth">
            <h1 class="brand">HAZES CONTRA<br>POMBEROS</h1>
            <p class="sub">Central de contas do jogador</p>
            <nav aria-label="Entrar ou criar conta">
                <button type="button" class="active" data-mode="register">Criar conta</button>
                <button type="button" data-mode="login">Entrar</button>
            </nav>
            <form id="account-form" novalidate>
                <div id="identity-field" hidden>
                    <label for="identity">Usuário ou e-mail</label>
                    <input id="identity" autocomplete="username" maxlength="254">
                </div>
                <div id="username-field">
                    <label for="username">Nome de usuário</label>
                    <input id="username" minlength="3" maxlength="24" autocomplete="username" autocapitalize="none" spellcheck="false" aria-describedby="username-help">
                    <small id="username-help" class="field-help">3 a 24 caracteres: letras, números ou _</small>
                </div>
                <div id="email-field">
                    <label for="email">E-mail</label>
                    <input id="email" type="email" maxlength="254" autocomplete="email">
                </div>
                <label for="password">Senha</label>
                <div class="pw-row">
                    <input id="password" type="password" maxlength="72" autocomplete="new-password" aria-describedby="password-help">
                    <button type="button" class="ghost" id="toggle-password" aria-pressed="false" aria-label="Mostrar senha">Mostrar</button>
                </div>
                <small id="password-help" class="field-help">Mínimo de 10 caracteres.</small>
                <div id="confirm-field">
                    <label for="confirm">Repita a senha</label>
                    <input id="confirm" type="password" maxlength="72" autocomplete="new-password">
                </div>
                <button id="submit" class="primary" type="submit">Criar minha conta</button>
            </form>
            <p id="message" role="status" aria-live="polite"></p>
            <small class="hint">Use uma senha exclusiva. Sua senha não é armazenada em texto puro.</small>
        </section>

        <section id="dashboard" class="hidden">
            <header class="topbar">
                <h1 class="brand">HAZES CONTRA POMBEROS</h1>
                <div class="player-tag">Jogador: <strong id="player-name"></strong></div>
            </header>
            <div class="layout">
                <nav class="panel sidebar" aria-label="Menu do jogador">
                    <button class="active" data-view="home">⌂ Início</button>
                    <button data-view="saves">▣ Meus saves</button>
                    <button data-view="friends">♟ Amigos <span class="soon">em breve</span></button>
                    <button data-view="account">⚙ Minha conta</button>
                    <button id="logout">↪ Sair</button>
                </nav>
                <main class="panel content">
                    <section class="view" id="view-home">
                        <h2 class="view-title">Bem-vindo ao quartel!</h2>
                        <p class="muted">Sua central de jogador do Hazes Contra Pomberos.</p>
                        <div class="cards">
                            <article class="feature">
                                <h3>Meus saves</h3>
                                <p>Veja o progresso sincronizado do jogo com sua conta.</p>
                                <button data-go="saves">Abrir saves</button>
                            </article>
                            <article class="feature">
                                <h3>Minha conta</h3>
                                <p>Confira os dados do seu perfil.</p>
                                <button data-go="account">Abrir conta</button>
                            </article>
                        </div>
                    </section>

                    <section class="view hidden" id="view-saves">
                        <h2 class="view-title">Meus saves</h2>
                        <p class="muted">Progresso enviado pelo jogo para a sua conta.</p>
                        <div id="save-meta" class="save-meta"></div>
                        <div id="save-result" class="empty">Carregando salvamento...</div>
                        <div class="actions" id="save-actions">
                            <button id="reload-save">Atualizar</button>
                            <button id="toggle-raw" class="ghost" aria-pressed="false">Ver JSON bruto</button>
                            <button id="copy-save" class="ghost">Copiar JSON</button>
                            <button id="download-save" class="ghost">Baixar JSON</button>
                        </div>
                    </section>

                    <section class="view hidden" id="view-friends">
                        <h2 class="view-title">Amigos</h2>
                        <div class="empty"><strong>Em breve</strong>
                            <p>Solicitações, lista de amigos e pesquisa ainda serão implementadas.</p>
                        </div>
                    </section>

                    <section class="view hidden" id="view-account">
                        <h2 class="view-title">Minha conta</h2>
                        <div class="tree" id="account-details"></div>
                    </section>
                </main>
            </div>
        </section>
    </div>
    <script src="/assets/app.js?v=2"></script>
</body>

</html>
