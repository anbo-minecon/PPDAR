// assets/js/app.js — Utilidades globales SIGAF

const API_BASE = '../api';

// ─── API CLIENT ────────────────────────────────────────
const api = {
    async get(endpoint, params = {}) {
        const qs  = new URLSearchParams(params).toString();
        const url = `${API_BASE}/${endpoint}${qs ? '?' + qs : ''}`;
        const res = await fetch(url);
        const data = await res.json();
        if (!res.ok) throw new Error(data.error || 'Error en la peticion');
        return data;
    },
    async post(endpoint, body = {}) {
        const res = await fetch(`${API_BASE}/${endpoint}`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.error || 'Error en la peticion');
        return data;
    },
    async put(endpoint, id, body = {}) {
        const res = await fetch(`${API_BASE}/${endpoint}?id=${id}`, {
            method: 'PUT', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.error || 'Error en la peticion');
        return data;
    },
    async request(method, endpoint, body = null) {
        const res = await fetch(`${API_BASE}/${endpoint}`, {
            method,
            headers: body ? { 'Content-Type': 'application/json' } : {},
            body: body ? JSON.stringify(body) : null
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.error || 'Error en la peticion');
        return data;
    },
        async delete(endpoint, id) {
        const res = await fetch(`${API_BASE}/${endpoint}?id=${id}`, { method: 'DELETE' });
        const data = await res.json();
        if (!res.ok) throw new Error(data.error || 'Error en la peticion');
        return data;
    }
};

// ─── TOAST ─────────────────────────────────────────────
let toastTimer;
function showToast(msg, type = 'success') {
    const el = document.getElementById('toast');
    if (!el) return;
    // Usar SVG icon si ICONS esta disponible
    const prefix = (typeof ICONS !== 'undefined')
        ? (type === 'success' ? ICONS.checkCircle : type === 'error' ? ICONS.xCircle : ICONS.warning)
        : '';
    el.innerHTML = prefix + ' ' + msg;
    el.className = `show ${type}`;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => el.className = '', 3200);
}

// ─── MODAL ─────────────────────────────────────────────
function openModal(id)  { document.getElementById(id)?.classList.add('show'); }
function closeModal(id) { document.getElementById(id)?.classList.remove('show'); }
document.addEventListener('click', e => {
    if (e.target.classList.contains('modal-backdrop')) e.target.classList.remove('show');
});

// ─── LOADING ───────────────────────────────────────────
function showLoading(containerId) {
    const el = document.getElementById(containerId);
    if (el) el.innerHTML = '<div class="loading-overlay"><div class="spinner"></div><p>Cargando...</p></div>';
}

// ─── CONFIRM ───────────────────────────────────────────
function confirmDelete(msg = 'Eliminar este registro?') {
    return confirm(msg);
}

// ─── FORMATO ───────────────────────────────────────────
function fmtHoras(n) { return `${n} h`; }

// ─── EXPORT CSV ────────────────────────────────────────
function exportCSV(rows, filename = 'export.csv') {
    if (!rows || !rows.length) { showToast('No hay datos para exportar', 'error'); return; }
    const headers = Object.keys(rows[0]);
    const lines   = [headers.join(';')];
    rows.forEach(r => lines.push(headers.map(h => `"${r[h] ?? ''}"`).join(';')));
    const blob = new Blob(['\uFEFF' + lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const a    = Object.assign(document.createElement('a'), {
        href: URL.createObjectURL(blob), download: filename
    });
    a.click();
    URL.revokeObjectURL(a.href);
}

// ─── PALETA CHART.JS ───────────────────────────────────
const PALETA = [
    '#39A900','#00324D','#FF6B00','#7B2D8B','#1565C0',
    '#00897B','#F57F17','#AD1457','#4527A0','#00695C',
    '#6D4C41','#546E7A','#E53935','#43A047','#FB8C00',
];
function getPaleta(n) {
    const c = [];
    for (let i = 0; i < n; i++) c.push(PALETA[i % PALETA.length]);
    return c;
}

// ─── IMPRIMIR SECCION ──────────────────────────────────
function printSection(id, titulo) {
    const content = document.getElementById(id)?.innerHTML;
    if (!content) return;
    const win = window.open('', '_blank');
    win.document.write(`<!DOCTYPE html><html><head>
        <meta charset="UTF-8"><title>${titulo}</title>
        <link rel="stylesheet" href="../assets/css/main.css">
        <style>body{background:white;padding:20px;} .btn,.no-print,.sidebar{display:none!important;}</style>
        </head><body><h2 style="color:#00324D;margin-bottom:20px;">${titulo}</h2>
        ${content}
        <script>window.onload=()=>{window.print();window.close();}<\/script>
        </body></html>`);
    win.document.close();
}

// ─── BACKUP ────────────────────────────────────────────
function downloadBackup(formato = 'json') {
    const a = Object.assign(document.createElement('a'), {
        href: `${API_BASE}/backup.php?action=export&formato=${formato}`
    });
    a.click();
}

async function importBackup(file) {
    const text = await file.text();
    try { JSON.parse(text); } catch {
        showToast('Archivo no es un JSON valido', 'error'); return false;
    }
    try {
        const res = await fetch(`${API_BASE}/backup.php?action=import`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' }, body: text
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.error);
        showToast(`Backup importado — ${data.stats.asignaciones} asignaciones`);
        return true;
    } catch (e) {
        showToast('Error importando: ' + e.message, 'error');
        return false;
    }
}

// ─── ACTIVE NAV LINK ───────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const current = window.location.pathname.split('/').pop();
    document.querySelectorAll('.sidebar-nav a').forEach(link => {
        if (link.getAttribute('href') === current) link.classList.add('active');
    });
});
