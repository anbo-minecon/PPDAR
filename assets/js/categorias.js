// assets/js/categorias.js — Gestión de Categorías

let _catState = {
    categorias: [],
    instructores: [],
    fichas: [],
    ambientes: [],
    editingId: null,
    asignandoCatId: null,
    colorSeleccionado: '#39A900',
};

// ── Init ──────────────────────────────────────────────────────────────
async function initCategorias() {
    document.getElementById('area-categorias').innerHTML = '<div class="spinner"></div>';
    try {
        const [cats, inst, fich, amb] = await Promise.all([
            api.get('categorias.php'),
            api.get('instructores.php'),
            api.get('fichas.php'),
            api.get('ambientes.php'),
        ]);
        _catState.categorias   = cats.data;
        _catState.instructores = inst.data;
        _catState.fichas       = fich.data;
        _catState.ambientes    = amb.data;
        renderCategorias();
    } catch(e) {
        document.getElementById('area-categorias').innerHTML =
            `<div class="alert alert-error">${ICONS.xCircle} Error: ${e.message}</div>`;
    }
}

// ── Render tarjetas ───────────────────────────────────────────────────
function renderCategorias() {
    const area = document.getElementById('area-categorias');
    const cats = _catState.categorias;

    if (!cats.length) {
        area.innerHTML = `<div class="card" style="text-align:center;padding:40px;color:var(--text-3);">
            ${ICONS.folder} <br><br>
            No hay categorías creadas aún.<br>
            <button class="btn btn-primary" style="margin-top:16px;" onclick="abrirModalCat()">
                ${ICONS.plus} Crear primera categoría
            </button>
        </div>`;
        return;
    }

    const html = `<div class="cat-grid">${cats.map(c => renderTarjeta(c)).join('')}</div>`;
    area.innerHTML = html;
}

function renderTarjeta(c) {
    // Tags con límite visible
    function tagGroup(items, max = 4) {
        if (!items || !items.length) return '<span style="color:var(--text-3);font-size:.75rem;">Ninguno asignado</span>';
        const vis = items.slice(0, max);
        const rest = items.length - max;
        return vis.map(i => `<span class="cat-tag" title="${i.nombre}">${i.nombre}</span>`).join('')
            + (rest > 0 ? `<span class="cat-tag-mas">+${rest} más</span>` : '');
    }

    return `
    <div class="cat-card">
        <div class="cat-card-header" style="background:${c.color};">
            <span class="cat-nombre">${c.nombre}</span>
            <div class="cat-acciones">
                <button onclick="abrirAsignar(${c.id})">${ICONS.users} Asignar</button>
                <button onclick="abrirModalCat(${c.id})">${ICONS.edit}</button>
                <button class="btn-del" onclick="eliminarCat(${c.id})">${ICONS.trash}</button>
            </div>
        </div>
        <div class="cat-stats">
            <div class="cat-stat">
                <div class="n">${c.n_instructores}</div>
                <div class="l">Instructores</div>
            </div>
            <div class="cat-stat">
                <div class="n">${c.n_fichas}</div>
                <div class="l">Fichas</div>
            </div>
            <div class="cat-stat">
                <div class="n">${c.n_ambientes}</div>
                <div class="l">Ambientes</div>
            </div>
        </div>
        <div class="cat-miembros">
            <div class="cat-tag-label">${ICONS.teacher} Instructores</div>
            <div class="cat-tags">${tagGroup(c.instructores, 3)}</div>
            <div class="cat-tag-label" style="margin-top:8px;">${ICONS.graduation} Fichas</div>
            <div class="cat-tags">${tagGroup(c.fichas, 3)}</div>
            <div class="cat-tag-label" style="margin-top:8px;">${ICONS.building} Ambientes</div>
            <div class="cat-tags">${tagGroup(c.ambientes, 4)}</div>
        </div>
    </div>`;
}

// ── Modal crear/editar ────────────────────────────────────────────────
function abrirModalCat(id = null) {
    _catState.editingId = id;
    const cat = id ? _catState.categorias.find(c => c.id === id) : null;
    document.getElementById('modal-cat-titulo').textContent = id ? 'Editar Categoría' : 'Nueva Categoría';
    document.getElementById('cat-nombre').value = cat ? cat.nombre : '';
    selColor(cat ? cat.color : '#39A900');
    openModal('modal-cat');
    setTimeout(() => document.getElementById('cat-nombre').focus(), 200);
}

function selColor(color) {
    _catState.colorSeleccionado = color;
    document.getElementById('cat-color').value = color;
    document.querySelectorAll('.color-btn').forEach(btn => {
        btn.classList.toggle('selected', btn.dataset.color === color);
    });
}

async function guardarCat() {
    const nombre = document.getElementById('cat-nombre').value.trim().toUpperCase();
    const color  = document.getElementById('cat-color').value || '#39A900';
    if (!nombre) { showToast('Escribe un nombre para la categoría', 'error'); return; }

    const btn = document.getElementById('btn-guardar-cat');
    btn.disabled = true;
    try {
        if (_catState.editingId) {
            await api.put('categorias.php', _catState.editingId, { nombre, color });
            showToast('Categoría actualizada');
        } else {
            await api.post('categorias.php', { nombre, color });
            showToast('Categoría creada');
        }
        closeModal('modal-cat');
        await initCategorias();
    } catch(e) { showToast('Error: ' + e.message, 'error'); }
    finally { btn.disabled = false; }
}

async function eliminarCat(id) {
    const cat = _catState.categorias.find(c => c.id === id);
    if (!confirmDelete(`¿Eliminar categoría "${cat?.nombre}"?\nSe desasignarán todos sus miembros.`)) return;
    try {
        await api.delete('categorias.php', id);
        showToast('Categoría eliminada');
        await initCategorias();
    } catch(e) { showToast('Error: ' + e.message, 'error'); }
}

// ── Modal asignar miembros ────────────────────────────────────────────
function abrirAsignar(catId) {
    _catState.asignandoCatId = catId;
    const cat = _catState.categorias.find(c => c.id === catId);
    document.getElementById('modal-asignar-titulo').textContent =
        `Asignar miembros → ${cat?.nombre}`;

    // IDs ya asignados
    const asigInst = new Set((cat?.instructores || []).map(i => i.id));
    const asigFich = new Set((cat?.fichas || []).map(f => f.id));
    const asigAmb  = new Set((cat?.ambientes || []).map(a => a.id));

    llenarListaAsignar('lista-inst-todos',  'lista-inst-asig',  _catState.instructores, asigInst, 'instructor');
    llenarListaAsignar('lista-ficha-todos', 'lista-ficha-asig', _catState.fichas.map(f => ({...f, nombre: (f.codigo_sena?f.codigo_sena+' — ':'')+f.nombre})), asigFich, 'ficha');
    llenarListaAsignar('lista-amb-todos',   'lista-amb-asig',   _catState.ambientes, asigAmb, 'ambiente');

    openModal('modal-asignar');
}

function llenarListaAsignar(idTodos, idAsig, items, asigSet, tipo) {
    const ul1 = document.getElementById(idTodos);
    const ul2 = document.getElementById(idAsig);

    const disponibles = items.filter(i => !asigSet.has(i.id));
    const asignados   = items.filter(i => asigSet.has(i.id));

    ul1.innerHTML = disponibles.length
        ? disponibles.map(i => liItem(i, tipo, false)).join('')
        : '<li style="color:var(--text-3);font-size:.8rem;padding:8px;">Todos asignados</li>';

    ul2.innerHTML = asignados.length
        ? asignados.map(i => liItem(i, tipo, true)).join('')
        : '<li style="color:var(--text-3);font-size:.8rem;padding:8px;">Ninguno aún</li>';
}

function liItem(item, tipo, esAsignado) {
    return `<li onclick="toggleAsignacion(${item.id},'${tipo}',${esAsignado})">
        <span title="${item.nombre}">${item.nombre}</span>
        <span class="tag-accion">${esAsignado ? '✕ Quitar' : '+ Añadir'}</span>
    </li>`;
}

async function toggleAsignacion(itemId, tipo, estaAsignado) {
    const catId = _catState.asignandoCatId;
    try {
        if (estaAsignado) {
            await api.request('DELETE', `categorias.php?action=desasignar&categoria_id=${catId}&tipo=${tipo}&item_id=${itemId}`);
        } else {
            await api.post('categorias.php?action=asignar', { categoria_id: catId, tipo, item_id: itemId });
        }
        // Actualizar estado local sin recargar todo
        const cat = _catState.categorias.find(c => c.id === catId);
        const campo = tipo === 'instructor' ? 'instructores' : tipo === 'ficha' ? 'fichas' : 'ambientes';
        const lista = tipo === 'instructor' ? _catState.instructores : tipo === 'ficha' ? _catState.fichas : _catState.ambientes;
        if (estaAsignado) {
            cat[campo] = cat[campo].filter(x => x.id !== itemId);
        } else {
            const item = lista.find(x => x.id === itemId);
            if (item) cat[campo].push(item);
        }
        // Actualizar contadores
        cat[`n_${campo}`] = cat[campo].length;
        // Re-dibujar listas del modal
        abrirAsignar(catId);  // recarga modal en lugar de reabrir desde cero
        // Actualizar tarjeta en background
        renderCategorias();
    } catch(e) { showToast('Error: ' + e.message, 'error'); }
}

// ── Tabs del modal ────────────────────────────────────────────────────
function cambiarTab(btn, tabId) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-pane').forEach(p => p.style.display = 'none');
    btn.classList.add('active');
    document.getElementById(tabId).style.display = 'block';
}

// ── Filtro rápido de listas ───────────────────────────────────────────
function filtrarLista(listaId, inputId) {
    const q  = document.getElementById(inputId).value.toLowerCase();
    const lis = document.querySelectorAll(`#${listaId} li`);
    lis.forEach(li => {
        const txt = li.querySelector('span')?.textContent.toLowerCase() || '';
        li.style.display = txt.includes(q) ? '' : 'none';
    });
}

// ── Eventos ───────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    initCategorias();
    document.getElementById('btn-nueva-cat')?.addEventListener('click', () => abrirModalCat());
    document.getElementById('btn-guardar-cat')?.addEventListener('click', guardarCat);
    document.getElementById('cat-nombre')?.addEventListener('keydown', e => {
        if (e.key === 'Enter') guardarCat();
    });
});
