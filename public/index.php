<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>HCP — Central do jogador</title>
<style>
:root{font-family:system-ui,Segoe UI,sans-serif;color:#f2f6e9;background:#13231a;--green:#83b85e;--green2:#b1db77;--panel:#1b3022;--line:#55764b;--muted:#b4c4a9}
*{box-sizing:border-box}body{margin:0;min-height:100vh;background:linear-gradient(180deg,#243f31 0%,#172a20 48%,#102019 100%);background-attachment:fixed}
body:before{content:"";position:fixed;inset:0;pointer-events:none;opacity:.12;background-image:linear-gradient(45deg,#8dbd69 25%,transparent 25%),linear-gradient(-45deg,#8dbd69 25%,transparent 25%);background-size:48px 48px;background-position:0 0,24px 24px}
button{font:inherit;cursor:pointer;border:2px solid #425f3d;border-radius:4px;background:#2d4930;color:#f2f6e9;padding:11px 16px;font-weight:800;box-shadow:0 4px 0 #0c1710}button:hover{filter:brightness(1.16);transform:translateY(-1px)}button:active{transform:translateY(2px);box-shadow:0 1px 0 #0c1710}
.hidden{display:none!important}.shell{width:min(1100px,calc(100% - 28px));margin:36px auto;position:relative}
.panel{background:rgba(22,39,27,.96);border:3px solid #58784b;box-shadow:0 8px 0 #0b1710,0 18px 50px #0007;padding:clamp(20px,4vw,36px)}
.auth{width:min(460px,100%);margin:8vh auto;border-radius:8px}.brand{font-size:clamp(2rem,6vw,3rem);line-height:1.08;letter-spacing:.035em;margin:0;text-shadow:3px 3px #263e28}.sub{color:var(--muted);margin:9px 0 25px}
.auth nav{display:flex;gap:10px;margin-bottom:22px}.auth nav button{flex:1}.active,.primary{background:var(--green);color:#142215;border-color:#b5d78b}
label{display:block;margin:14px 0 6px;color:#d4e0cb;font-size:.9rem}input{width:100%;padding:13px;color:white;background:#101d14;border:2px solid #49664a;border-radius:4px}input:focus{outline:2px solid var(--green2);outline-offset:2px}form .primary{width:100%;margin-top:22px}
#message{min-height:24px;color:#c8ecae;overflow-wrap:anywhere}.hint{display:block;color:#a5b69b;margin-top:20px;line-height:1.5}
.topbar{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:18px}.topbar .brand{font-size:clamp(1.6rem,4vw,2.35rem)}.player-tag{color:#d1e3c5;background:#203a27;border:2px solid var(--line);padding:9px 12px}
.layout{display:grid;grid-template-columns:220px 1fr;gap:18px}.sidebar{display:flex;flex-direction:column;gap:10px;align-self:start}.sidebar button{text-align:left}.sidebar button.active{background:var(--green);color:#142215}.content{min-height:430px}.view-title{margin:0 0 8px;font-size:1.7rem}.muted{color:var(--muted)}.cards{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-top:22px}.feature{background:#213a28;border:2px solid #54754a;padding:20px;min-height:145px}.feature h3{margin:0 0 8px}.feature p{color:var(--muted);margin:0 0 15px}.feature button{margin-top:12px}.save-data{white-space:pre-wrap;overflow-wrap:anywhere;background:#0d1911;border:2px solid #49664a;padding:14px;max-height:280px;overflow:auto;color:#d8edca}.empty{border:2px dashed #54754a;padding:24px;color:var(--muted);margin-top:18px}.actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:18px}
@media(max-width:700px){.shell{margin:14px auto}.layout{grid-template-columns:1fr}.sidebar{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))}.sidebar button{text-align:center;padding:10px 6px}.cards{grid-template-columns:1fr}.topbar{align-items:flex-start;flex-direction:column}}
</style>
</head>
<body>
<div class="shell">
<section id="auth-screen" class="panel auth">
<h1 class="brand">HAZES CONTRA<br>POMBEROS</h1><p class="sub">Central de contas do jogador</p>
<nav><button type="button" class="active" data-mode="register">Criar conta</button><button type="button" data-mode="login">Entrar</button></nav>
<form id="account-form">
<div id="identity-field" hidden><label for="identity">Usuário ou e-mail</label><input id="identity" autocomplete="username"></div>
<div id="username-field"><label for="username">Nome de usuário</label><input id="username" minlength="3" maxlength="24" autocomplete="username"></div>
<div id="email-field"><label for="email">E-mail</label><input id="email" type="email" maxlength="254" autocomplete="email"></div>
<label for="password">Senha</label><input id="password" type="password" minlength="10" maxlength="72" required autocomplete="new-password">
<button id="submit" class="primary" type="submit">Criar minha conta</button></form>
<p id="message" role="status" aria-live="polite"></p><small class="hint">Use uma senha exclusiva. Sua senha não é armazenada em texto puro.</small>
</section>
<section id="dashboard" class="hidden">
<header class="topbar"><h1 class="brand">HAZES CONTRA POMBEROS</h1><div class="player-tag">Jogador: <strong id="player-name"></strong></div></header>
<div class="layout">
<nav class="panel sidebar" aria-label="Menu do jogador">
<button class="active" data-view="home">⌂ Início</button>
<button data-view="saves">▣ Meus saves</button>
<button data-view="friends">♟ Amigos</button>
<button data-view="account">⚙ Minha conta</button>
<button id="logout">↪ Sair</button>
</nav>
<main class="panel content">
<section class="view" id="view-home"><h2 class="view-title">Bem-vindo ao quartel!</h2><p class="muted">Sua central de jogador do Hazes Contra Pomberos.</p>
<div class="cards">
<article class="feature"><h3>Meus salvamentos</h3><p>Consulte o progresso sincronizado com sua conta.</p><button data-go="saves">Abrir salvamentos</button></article>
<article class="feature"><h3>Amigos</h3><p>Veja a área social da sua conta.</p><button data-go="friends">Abrir amigos</button></article>
</div></section>
<section class="view hidden" id="view-saves"><h2 class="view-title">Meus salvamentos</h2><p class="muted">Dados de progresso associados à sua conta.</p><div id="save-result" class="empty">Carregando salvamento...</div><div class="actions"><button id="reload-save">Atualizar</button></div></section>
<section class="view hidden" id="view-friends"><h2 class="view-title">Amigos</h2><div class="empty"><strong>Área de amizades</strong><p>Esta seção visual já está preparada, mas o sistema de solicitações, lista de amigos e pesquisa ainda precisa ser implementado na API e no banco de dados.</p></div></section>
<section class="view hidden" id="view-account"><h2 class="view-title">Minha conta</h2><div class="empty" id="account-details"></div></section>
</main></div>
</section>
</div>
<script>
const form=document.querySelector('#account-form'),message=document.querySelector('#message');let mode='register',player=null;
function setMode(next){mode=next;document.querySelectorAll('.auth nav button').forEach(b=>b.classList.toggle('active',b.dataset.mode===mode));document.querySelector('#identity-field').hidden=mode!=='login';document.querySelector('#username-field').hidden=mode==='login';document.querySelector('#email-field').hidden=mode==='login';document.querySelector('#identity').required=mode==='login';document.querySelector('#username').required=mode==='register';document.querySelector('#email').required=mode==='register';document.querySelector('#password').autocomplete=mode==='login'?'current-password':'new-password';document.querySelector('#submit').textContent=mode==='login'?'Entrar no jogo':'Criar minha conta';message.textContent=''}
function showView(name){document.querySelectorAll('.view').forEach(v=>v.classList.toggle('hidden',v.id!=='view-'+name));document.querySelectorAll('.sidebar [data-view]').forEach(b=>b.classList.toggle('active',b.dataset.view===name));if(name==='saves')loadSave();if(name==='account')showAccount()}
function enter(data){player=data.player;sessionStorage.setItem('hcp_token',data.token);document.querySelector('#auth-screen').classList.add('hidden');document.querySelector('#dashboard').classList.remove('hidden');document.querySelector('#player-name').textContent=player.username;showView('home')}
async function api(path,options={}){const token=sessionStorage.getItem('hcp_token');const headers={...(options.headers||{}),...(token?{Authorization:'Bearer '+token}:{})};const r=await fetch(path,{...options,headers});const data=await r.json();if(!r.ok)throw new Error(data.error||'Falha na solicitação.');return data}
async function loadSave(){const box=document.querySelector('#save-result');box.textContent='Carregando salvamento...';try{const data=await api('/api/game/save');if(data.updated_at){box.className='save-data';box.textContent='Última atualização: '+new Date(data.updated_at).toLocaleString('pt-BR')+'\n\n'+JSON.stringify(data.save_data,null,2)}else{box.className='empty';box.textContent='Você ainda não possui um salvamento sincronizado. Quando o jogo enviar seu progresso à API, ele aparecerá aqui.'}}catch(e){box.className='empty';box.textContent=e.message}}
function showAccount(){document.querySelector('#account-details').textContent='Usuário: '+(player?.username||'')+'\nE-mail: '+(player?.email||'')+'\nConta criada em: '+(player?.created_at?new Date(player.created_at).toLocaleString('pt-BR'):'')}
document.querySelectorAll('.auth nav button').forEach(b=>b.addEventListener('click',()=>setMode(b.dataset.mode)));
form.addEventListener('submit',async e=>{e.preventDefault();message.textContent='Processando...';const payload=mode==='register'?{username:document.querySelector('#username').value,email:document.querySelector('#email').value,password:document.querySelector('#password').value}:{identity:document.querySelector('#identity').value,password:document.querySelector('#password').value};try{const data=await api('/api/game/'+(mode==='register'?'register':'login'),{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)});enter(data)}catch(err){message.textContent=err.message}});
document.querySelectorAll('.sidebar [data-view]').forEach(b=>b.addEventListener('click',()=>showView(b.dataset.view)));document.querySelectorAll('[data-go]').forEach(b=>b.addEventListener('click',()=>showView(b.dataset.go)));document.querySelector('#reload-save').addEventListener('click',loadSave);
document.querySelector('#logout').addEventListener('click',()=>{sessionStorage.removeItem('hcp_token');player=null;document.querySelector('#dashboard').classList.add('hidden');document.querySelector('#auth-screen').classList.remove('hidden');form.reset();setMode('login')});
(async()=>{const token=sessionStorage.getItem('hcp_token');if(!token)return;try{const data=await api('/api/game/profile');enter({player:data.player,token})}catch(e){sessionStorage.removeItem('hcp_token')}})();
setMode('register');
</script>
</body></html>
