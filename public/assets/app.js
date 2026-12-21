'use strict';

const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];
const TOKEN_KEY = 'hcp_token';

const form = $('#account-form');
const message = $('#message');
const submitBtn = $('#submit');

let mode = 'register';
let player = null;
let currentSave = null;
let rawMode = false;

/* ---------- utilidades ---------- */
function el(tag, cls, text) {
    const node = document.createElement(tag);
    if (cls) node.className = cls;
    if (text !== undefined) node.textContent = text;
    return node;
}

function setMessage(text, isError = false) {
    message.textContent = text;
    message.style.color = isError ? '#ffb4a8' : '#c8ecae';
}

function fmtDate(value) {
    return value ? new Date(value).toLocaleString('pt-BR') : '';
}

function fmtSize(bytes) {
    return bytes < 1024 ? bytes + ' B' : (bytes / 1024).toFixed(1).replace('.', ',') + ' KB';
}

async function api(path, options = {}) {
    const token = sessionStorage.getItem(TOKEN_KEY);
    const headers = { ...(options.headers || {}), ...(token ? { Authorization: 'Bearer ' + token } : {}) };
    const ctrl = new AbortController();
    const timer = setTimeout(() => ctrl.abort(), 30000);
    let res;
    try {
        res = await fetch(path, { ...options, headers, signal: ctrl.signal });
    } catch (e) {
        throw new Error(e.name === 'AbortError'
            ? 'O servidor demorou para responder. Ele pode estar iniciando; tente de novo em instantes.'
            : 'Não foi possível conectar ao servidor. Verifique sua internet.');
    } finally {
        clearTimeout(timer);
    }
    let data = null;
    try { data = await res.json(); } catch (e) { /* resposta não era JSON */ }
    if (!res.ok) {
        const err = new Error(data?.error || (res.status >= 500
            ? 'Servidor indisponível ou iniciando. Tente de novo em instantes.'
            : 'Falha na solicitação.'));
        err.status = res.status;
        throw err;
    }
    if (!data) throw new Error('Resposta inválida do servidor.');
    return data;
}

/* ---------- login / cadastro ---------- */
function setMode(next) {
    mode = next;
    const login = mode === 'login';
    $$('.auth nav button').forEach(b => b.classList.toggle('active', b.dataset.mode === mode));
    $('#identity-field').hidden = !login;
    $('#username-field').hidden = login;
    $('#email-field').hidden = login;
    $('#confirm-field').hidden = login;
    $('#password-help').hidden = login;
    $('#password').autocomplete = login ? 'current-password' : 'new-password';
    submitBtn.textContent = login ? 'Entrar no jogo' : 'Criar minha conta';
    setMessage('');
}

function validateRegister(v) {
    if (!/^[a-zA-Z0-9_]{3,24}$/.test(v.username)) return 'O usuário deve ter de 3 a 24 caracteres e usar letras, números ou _.';
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.email)) return 'Informe um e-mail válido.';
    if (v.password.length < 10) return 'A senha deve ter pelo menos 10 caracteres.';
    if (v.password !== v.confirm) return 'As senhas não coincidem.';
    return null;
}

form.addEventListener('submit', async e => {
    e.preventDefault();
    const password = $('#password').value;
    let payload;
    if (mode === 'register') {
        const values = {
            username: $('#username').value.trim(),
            email: $('#email').value.trim(),
            password,
            confirm: $('#confirm').value
        };
        const problem = validateRegister(values);
        if (problem) return setMessage(problem, true);
        payload = { username: values.username, email: values.email, password };
    } else {
        const identity = $('#identity').value.trim();
        if (!identity || !password) return setMessage('Informe usuário/e-mail e senha.', true);
        payload = { identity, password };
    }

    submitBtn.disabled = true;
    setMessage('Processando...');
    try {
        const data = await api('/api/game/' + mode, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        form.reset();
        enter(data);
    } catch (err) {
        setMessage(err.message, true);
    } finally {
        submitBtn.disabled = false;
    }
});

$('#toggle-password').addEventListener('click', e => {
    const input = $('#password');
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    $('#confirm').type = input.type;
    e.currentTarget.textContent = show ? 'Ocultar' : 'Mostrar';
    e.currentTarget.setAttribute('aria-pressed', String(show));
    e.currentTarget.setAttribute('aria-label', show ? 'Ocultar senha' : 'Mostrar senha');
});

$$('.auth nav button').forEach(b => b.addEventListener('click', () => setMode(b.dataset.mode)));

/* ---------- painel ---------- */
function enter(data) {
    player = data.player;
    sessionStorage.setItem(TOKEN_KEY, data.token);
    $('#auth-screen').classList.add('hidden');
    $('#dashboard').classList.remove('hidden');
    $('#player-name').textContent = player.username;
    showView('home');
}

function showView(name) {
    $$('.view').forEach(v => v.classList.toggle('hidden', v.id !== 'view-' + name));
    $$('.sidebar [data-view]').forEach(b => b.classList.toggle('active', b.dataset.view === name));
    if (name === 'saves') loadSave();
    if (name === 'account') showAccount();
}

function leave(notice) {
    sessionStorage.removeItem(TOKEN_KEY);
    player = null;
    currentSave = null;
    $('#dashboard').classList.add('hidden');
    $('#auth-screen').classList.remove('hidden');
    form.reset();
    setMode('login');
    if (notice) setMessage(notice, true);
}

$('#logout').addEventListener('click', async () => {
    try { await api('/api/game/logout', { method: 'POST' }); } catch (e) { /* mesmo assim sai */ }
    leave();
});

$$('.sidebar [data-view]').forEach(b => b.addEventListener('click', () => showView(b.dataset.view)));
$$('[data-go]').forEach(b => b.addEventListener('click', () => showView(b.dataset.go)));

function kvRow(key, value) {
    const row = el('div', 'kv');
    row.append(el('span', 'k', key), el('span', 'v', value));
    return row;
}

function showAccount() {
    const box = $('#account-details');
    box.replaceChildren(
        kvRow('Usuário', player?.username || ''),
        kvRow('E-mail', player?.email || ''),
        kvRow('Conta criada em', fmtDate(player?.created_at))
    );
}

/* ---------- saves ---------- */
function prettyKey(k) {
    const s = String(k).replace(/[_-]+/g, ' ').trim();
    return s.charAt(0).toUpperCase() + s.slice(1);
}

function scalarText(v) {
    if (v === null) return 'vazio';
    if (typeof v === 'boolean') return v ? 'Sim' : 'Não';
    return String(v);
}

function buildTree(value, depth = 0) {
    const list = el('div', 'tree');
    const isList = Array.isArray(value);
    const entries = isList ? value.map((v, i) => [i + 1, v]) : Object.entries(value);
    if (!entries.length) {
        list.append(el('p', 'muted', '(vazio)'));
        return list;
    }
    for (const [key, val] of entries) {
        const label = isList ? '#' + key : prettyKey(key);
        if (val !== null && typeof val === 'object') {
            const count = Array.isArray(val) ? val.length : Object.keys(val).length;
            const details = document.createElement('details');
            details.open = depth < 1;
            const summary = el('summary', null, label + ' ');
            summary.append(el('span', 'count', `(${count} ${count === 1 ? 'item' : 'itens'})`));
            details.append(summary, buildTree(val, depth + 1));
            list.append(details);
        } else {
            list.append(kvRow(label, scalarText(val)));
        }
    }
    return list;
}

function setSaveActions(hasSave) {
    ['toggle-raw', 'copy-save', 'download-save'].forEach(id => { $('#' + id).hidden = !hasSave; });
}

function renderSave() {
    const box = $('#save-result');
    const meta = $('#save-meta');
    meta.replaceChildren();
    if (!currentSave || !currentSave.updated_at) {
        box.className = 'empty';
        box.textContent = 'Você ainda não possui um salvamento sincronizado. Quando o jogo enviar seu progresso à API, ele aparecerá aqui.';
        setSaveActions(false);
        return;
    }
    setSaveActions(true);
    const data = currentSave.save_data;
    const fields = Array.isArray(data) ? data.length : Object.keys(data).length;
    [
        'Última atualização: ' + fmtDate(currentSave.updated_at),
        'Tamanho: ' + fmtSize(currentSave.size_bytes || 0),
        'Campos: ' + fields
    ].forEach(t => meta.append(el('span', 'badge', t)));

    if (rawMode) {
        box.className = 'save-data';
        box.textContent = JSON.stringify(data, null, 2);
    } else {
        box.className = 'save-tree';
        box.replaceChildren(buildTree(data));
    }
}

async function loadSave() {
    const box = $('#save-result');
    box.className = 'empty';
    box.textContent = 'Carregando salvamento...';
    $('#save-meta').replaceChildren();
    setSaveActions(false);
    try {
        currentSave = await api('/api/game/save');
        renderSave();
    } catch (e) {
        if (e.status === 401) return leave('Sua sessão expirou. Entre novamente.');
        currentSave = null;
        box.className = 'empty';
        box.textContent = e.message;
    }
}

$('#reload-save').addEventListener('click', loadSave);

$('#toggle-raw').addEventListener('click', e => {
    rawMode = !rawMode;
    e.currentTarget.textContent = rawMode ? 'Ver formatado' : 'Ver JSON bruto';
    e.currentTarget.setAttribute('aria-pressed', String(rawMode));
    renderSave();
});

$('#copy-save').addEventListener('click', async e => {
    if (!currentSave) return;
    const btn = e.currentTarget;
    const original = btn.textContent;
    try {
        await navigator.clipboard.writeText(JSON.stringify(currentSave.save_data, null, 2));
        btn.textContent = 'Copiado!';
    } catch (err) {
        btn.textContent = 'Não foi possível copiar';
    }
    setTimeout(() => { btn.textContent = original; }, 1800);
});

$('#download-save').addEventListener('click', () => {
    if (!currentSave) return;
    const blob = new Blob([JSON.stringify(currentSave.save_data, null, 2)], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'hcp-save-' + (player?.username || 'jogador') + '.json';
    document.body.append(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(url);
});

/* ---------- início ---------- */
setMode('register');
(async () => {
    const token = sessionStorage.getItem(TOKEN_KEY);
    if (!token) return;
    try {
        const data = await api('/api/game/profile');
        enter({ player: data.player, token });
    } catch (e) {
        if (e.status === 401) sessionStorage.removeItem(TOKEN_KEY);
    }
})();
