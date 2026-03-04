<?php
$pageTitle  = 'Biblioteca de RAPs';
$pageScript = '';
include '_layout_top.php';
?>

<div class="topbar">
    <h1><?= icon('book','icon icon-md') ?> Biblioteca de RAPs</h1>
    <div class="topbar-actions no-print">
        <button class="btn btn-primary" onclick="openModal('modal-rap')"><?= icon('plus') ?> Agregar RAP</button>
    
        <button id="theme-toggle" title="Cambiar tema">
        <svg class="icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
        <svg class="icon-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
    </button>
    </div>
</div>

<div class="page-body">

<div class="card no-print">
    <div class="card-title"><?= icon('filter') ?> Filtrar</div>
    <div class="form-grid">
        <div class="form-group">
            <label>Ficha</label>
            <select id="fil-ficha-rap"><option value="">— Todas las fichas —</option></select>
        </div>
        <div class="form-group">
            <label>Fase</label>
            <select id="fil-fase-rap">
                <option value="">— Todas las fases —</option>
                <option>ANÁLISIS</option><option>PLANEACIÓN</option>
                <option>EJECUCIÓN</option><option>EVALUACIÓN</option>
            </select>
        </div>
        <div class="form-group" style="align-self:flex-end;">
            <button class="btn btn-blue" id="btn-filtrar-rap"><?= icon('search') ?> Filtrar</button>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-title"><?= icon('book') ?> Resultados de Aprendizaje (RAPs)</div>
    <div id="tabla-raps" class="table-wrapper"><div class="spinner"></div></div>
</div>

<div class="modal-backdrop" id="modal-rap">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Agregar RAP</span>
            <button class="modal-close" onclick="closeModal('modal-rap')"><?= icon('close') ?></button>
        </div>
        <div class="form-group" style="margin-bottom:12px;">
            <label>Ficha *</label>
            <select id="rap-ficha-id"><option value="">— Seleccione ficha —</option></select>
        </div>
        <div class="form-group" style="margin-bottom:12px;">
            <label>Fase *</label>
            <select id="rap-fase">
                <option value="ANÁLISIS">ANÁLISIS</option><option value="PLANEACIÓN">PLANEACIÓN</option>
                <option value="EJECUCIÓN">EJECUCIÓN</option><option value="EVALUACIÓN">EVALUACIÓN</option>
            </select>
        </div>
        <div class="form-group">
            <label>Texto del RAP *</label>
            <textarea id="rap-texto" rows="4" placeholder="Describe el resultado de aprendizaje..."></textarea>
        </div>
        <div class="modal-footer">
            <button class="btn btn-gray" onclick="closeModal('modal-rap')"><?= icon('close') ?> Cancelar</button>
            <button class="btn btn-primary" id="btn-guardar-rap"><?= icon('save') ?> Guardar RAP</button>
        </div>
    </div>
</div>

<script>
let fichasLib = [];

async function initBiblioteca() {
    try {
        const { data } = await api.get('fichas.php');
        fichasLib = data.filter(f => !f.es_especial);
        ['fil-ficha-rap','rap-ficha-id'].forEach(id => {
            const sel = document.getElementById(id);
            fichasLib.forEach(f => sel.add(new Option(f.nombre, f.id)));
        });
        await cargarRaps();
    } catch(e) { showToast('Error: ' + e.message, 'error'); }
}

async function cargarRaps() {
    const fichaId = document.getElementById('fil-ficha-rap').value;
    const fase    = document.getElementById('fil-fase-rap').value;
    const params  = {};
    if (fichaId) params.ficha_id = fichaId;
    if (fase)    params.fase     = fase;
    showLoading('tabla-raps');
    try {
        const { data } = await api.get('raps.php', params);
        renderTablaRaps(data);
    } catch(e) {
        document.getElementById('tabla-raps').innerHTML = `<div class="alert alert-error">Error: ${e.message}</div>`;
    }
}

function renderTablaRaps(rows) {
    const cont = document.getElementById('tabla-raps');
    if (!rows.length) {
        cont.innerHTML = '<div class="alert alert-info">No hay RAPs para los filtros seleccionados</div>';
        return;
    }
    const faseBadge = { 'ANÁLISIS':'badge-blue','PLANEACIÓN':'badge-green','EJECUCIÓN':'badge-orange','EVALUACIÓN':'badge-gray' };
    cont.innerHTML = `<table>
        <thead><tr><th>Ficha</th><th>Código</th><th>Fase</th><th class="text-left">Texto del RAP</th><th class="no-print">Acción</th></tr></thead>
        <tbody>${rows.map(r => `<tr>
            <td class="text-left">${r.ficha}</td>
            <td>${r.codigo_sena||'—'}</td>
            <td><span class="badge ${faseBadge[r.fase]||'badge-gray'}">${r.fase}</span></td>
            <td class="text-left">${r.texto}</td>
            <td class="no-print"><button class="btn btn-red btn-sm btn-icon" onclick="eliminarRap(${r.id})" title="Eliminar">${ICONS.trash}</button></td>
        </tr>`).join('')}</tbody></table>`;
}

async function guardarRap() {
    const body = {
        ficha_id: document.getElementById('rap-ficha-id').value,
        fase:     document.getElementById('rap-fase').value,
        texto:    document.getElementById('rap-texto').value.trim(),
    };
    if (!body.ficha_id || !body.texto) { showToast('Complete todos los campos', 'error'); return; }
    try {
        await api.post('raps.php', body);
        showToast('RAP guardado');
        document.getElementById('rap-texto').value = '';
        closeModal('modal-rap');
        await cargarRaps();
    } catch(e) { showToast('Error: ' + e.message, 'error'); }
}

async function eliminarRap(id) {
    if (!confirmDelete('Eliminar este RAP?')) return;
    try {
        await api.delete('raps.php', id);
        showToast('RAP eliminado');
        await cargarRaps();
    } catch(e) { showToast('Error: ' + e.message, 'error'); }
}

document.addEventListener('DOMContentLoaded', () => {
    initBiblioteca();
    document.getElementById('btn-filtrar-rap').addEventListener('click', cargarRaps);
    document.getElementById('btn-guardar-rap').addEventListener('click', guardarRap);
});
</script>

</div><!-- /page-body -->

<?php include '_layout_bot.php'; ?>
