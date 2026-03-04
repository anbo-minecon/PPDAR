// assets/js/colecciones.js — Gestion de colecciones maestras

let colData = { instructores:[], fichas:[], ambientes:[] };

async function initColecciones() {
    try {
        const [ri, rf, ra] = await Promise.all([
            api.get('instructores.php'), api.get('fichas.php'), api.get('ambientes.php'),
        ]);
        colData.instructores = ri.data;
        colData.fichas       = rf.data;
        colData.ambientes    = ra.data;
        renderListaInstructores();
        renderListaFichas();
        renderListaAmbientes();
    } catch(e) { showToast('Error: ' + e.message, 'error'); }
}

function renderListaInstructores() {
    const ul = document.getElementById('lista-instructores');
    if (!ul) return;
    const q = document.getElementById('q-instructores')?.value.toLowerCase() || '';
    const filtrados = colData.instructores.filter(i => i.nombre.toLowerCase().includes(q));
    ul.innerHTML = filtrados.map(i => `
        <li>
            <span>${i.nombre}</span>
            <div style="display:flex;gap:5px;align-items:center;">
                <span class="badge badge-gray">${i.total_sesiones} ses.</span>
                <button class="btn btn-red btn-sm btn-icon" onclick="eliminarColItem('instructores',${i.id},'${i.nombre.replace(/'/g,'')}')" title="Eliminar">${ICONS.trash}</button>
            </div>
        </li>`).join('');
}

function renderListaFichas() {
    const ul = document.getElementById('lista-fichas');
    if (!ul) return;
    const q = document.getElementById('q-fichas')?.value.toLowerCase() || '';
    const filtrados = colData.fichas.filter(f =>
        f.nombre.toLowerCase().includes(q) || (f.codigo_sena||'').includes(q)
    );
    ul.innerHTML = filtrados.map(f => `
        <li>
            <span>
                ${f.es_especial ? ICONS.star : ''}${f.nombre}
                ${f.codigo_sena ? `<small style="color:#999;">(${f.codigo_sena})</small>` : ''}
            </span>
            <div style="display:flex;gap:5px;align-items:center;">
                <span class="badge badge-gray">${f.total_sesiones} ses.</span>
                <button class="btn btn-red btn-sm btn-icon" onclick="eliminarColItem('fichas',${f.id},'${f.nombre.replace(/'/g,'')}')" title="Eliminar">${ICONS.trash}</button>
            </div>
        </li>`).join('');
}

function renderListaAmbientes() {
    const ul = document.getElementById('lista-ambientes');
    if (!ul) return;
    const q = document.getElementById('q-ambientes')?.value.toLowerCase() || '';
    const filtrados = colData.ambientes.filter(a => a.nombre.toLowerCase().includes(q));
    ul.innerHTML = filtrados.map(a => `
        <li>
            <span>${a.nombre}</span>
            <div style="display:flex;gap:5px;align-items:center;">
                <span class="badge badge-gray">${a.total_usos} usos</span>
                <button class="btn btn-red btn-sm btn-icon" onclick="eliminarColItem('ambientes',${a.id},'${a.nombre.replace(/'/g,'')}')" title="Eliminar">${ICONS.trash}</button>
            </div>
        </li>`).join('');
}

let modalTipo = '';
function abrirModalAgregar(tipo) {
    modalTipo = tipo;
    const titulos = { instructores:'Agregar Instructor', fichas:'Agregar Ficha', ambientes:'Agregar Ambiente' };
    document.getElementById('modal-col-titulo').textContent = titulos[tipo] || 'Agregar';
    const extraFicha = document.getElementById('extra-ficha');
    if (extraFicha) extraFicha.style.display = tipo === 'fichas' ? 'block' : 'none';
    document.getElementById('inp-col-nombre').value = '';
    openModal('modal-col');
}

async function guardarColItem() {
    const nombre = document.getElementById('inp-col-nombre').value.trim().toUpperCase();
    if (!nombre) { showToast('Nombre requerido', 'error'); return; }
    const endpoints = { instructores:'instructores.php', fichas:'fichas.php', ambientes:'ambientes.php' };
    let body = { nombre };
    if (modalTipo === 'fichas') {
        body.codigo_sena = document.getElementById('inp-col-codigo')?.value.trim() || null;
        body.es_especial = document.getElementById('inp-col-especial')?.checked ? 1 : 0;
    }
    try {
        await api.post(endpoints[modalTipo], body);
        showToast('Elemento agregado');
        closeModal('modal-col');
        await initColecciones();
    } catch(e) { showToast('Error: ' + e.message, 'error'); }
}

async function eliminarColItem(tipo, id, nombre) {
    if (!confirmDelete(`Eliminar "${nombre}"?`)) return;
    const endpoints = { instructores:'instructores.php', fichas:'fichas.php', ambientes:'ambientes.php' };
    try {
        await api.delete(endpoints[tipo], id);
        showToast('Eliminado correctamente');
        await initColecciones();
    } catch(e) { showToast('Error: ' + e.message, 'error'); }
}

async function importarMasivo() {
    const tipo  = document.getElementById('sel-importar-tipo').value;
    const texto = document.getElementById('txt-importar').value;
    const lineas = texto.split('\n').map(l => l.trim().toUpperCase()).filter(l => l.length > 1);
    if (!lineas.length) { showToast('No hay datos para importar', 'error'); return; }
    const endpoints = { instructores:'instructores.php', fichas:'fichas.php', ambientes:'ambientes.php' };
    let ok = 0, err = 0;
    for (const nombre of lineas) {
        try { await api.post(endpoints[tipo], { nombre }); ok++; } catch { err++; }
    }
    showToast(`Importados: ${ok}${err ? ` | Duplicados: ${err}` : ''}`);
    document.getElementById('txt-importar').value = '';
    await initColecciones();
}

document.addEventListener('DOMContentLoaded', () => {
    initColecciones();
    document.getElementById('btn-agregar-instructor')?.addEventListener('click', () => abrirModalAgregar('instructores'));
    document.getElementById('btn-agregar-ficha')?.addEventListener('click', () => abrirModalAgregar('fichas'));
    document.getElementById('btn-agregar-ambiente')?.addEventListener('click', () => abrirModalAgregar('ambientes'));
    document.getElementById('btn-guardar-col')?.addEventListener('click', guardarColItem);
    document.getElementById('btn-importar-masivo')?.addEventListener('click', importarMasivo);
    document.getElementById('q-instructores')?.addEventListener('input', renderListaInstructores);
    document.getElementById('q-fichas')?.addEventListener('input', renderListaFichas);
    document.getElementById('q-ambientes')?.addEventListener('input', renderListaAmbientes);
});
