// assets/js/registro.js — Registro de Asignaciones con Auto-Filtro por Categoría

let state = {
    instructores: [], fichas: [], ambientes: [],
    editingId: null,
    fichasFiltradas: null, ambientesFiltrados: null,
    instructorActivo: null,
    vistaResumen: 'horario',   // 'horario' | 'horas'
    lastResumenRows: null,
};

// ── Vista toggle ────────────────────────────────────────────────────────
function setVista(modo) {
    state.vistaResumen = modo;
    ['horario','horas'].forEach(v => {
        const btn = document.getElementById(`btn-vista-${v}`);
        if (btn) btn.classList.toggle('active', v === modo);
    });
    if (state.lastResumenRows) renderResumen(state.lastResumenRows);
}

// ── Helpers tabla ──────────────────────────────────────────────────────
function tbodyLoading() {
    const t = obtenerTbody();
    if (t) t.innerHTML = `<tr><td colspan="8" style="padding:40px;text-align:center;">
        <div class="spinner" style="margin:0 auto 10px;"></div>
        <div style="color:var(--text-3);font-size:.85rem;">Cargando...</div></td></tr>`;
}
function tbodyError(msg) {
    const t = obtenerTbody();
    if (t) t.innerHTML = `<tr><td colspan="8">
        <div class="alert alert-error" style="margin:16px;">${ICONS.xCircle} ${msg}</div></td></tr>`;
}
function obtenerTbody() {
    const tabla = document.getElementById('tabla-asignaciones');
    if (!tabla) return null;
    let tb = tabla.querySelector('tbody');
    if (!tb) { tb = document.createElement('tbody'); tabla.appendChild(tb); }
    return tb;
}

// ── Init ───────────────────────────────────────────────────────────────
async function initRegistro() {
    tbodyLoading();
    try {
        const [inst, fich, amb] = await Promise.all([
            api.get('instructores.php'), api.get('fichas.php'), api.get('ambientes.php'),
        ]);
        state.instructores = inst.data;
        state.fichas       = fich.data;
        state.ambientes    = amb.data;
        poblarSelectoresFijos();
        await cargarTabla();
    } catch(e) {
        tbodyError('Error cargando datos: ' + e.message);
        showToast('Error: ' + e.message, 'error');
    }
}

function poblarSelectoresFijos() {
    ['dl-instructores','dl-instructores-fil'].forEach(id => {
        const dl = document.getElementById(id);
        if (!dl) return;
        dl.innerHTML = '';
        state.instructores.forEach(i => {
            const op = document.createElement('option');
            op.value = i.nombre; op.dataset.id = i.id;
            dl.appendChild(op);
        });
    });
    resetSelectFicha(state.fichas);
    resetSelectAmbiente(state.ambientes);
}

function resetSelectFicha(lista) {
    const sf = document.getElementById('sel-ficha');
    if (!sf) return;
    const v = sf.value;
    sf.innerHTML = '<option value="">-- Seleccione programa de formación --</option>';
    lista.forEach(f => sf.add(new Option(`${f.codigo_sena ? f.codigo_sena+' — ':'' }${f.nombre}`, f.id)));
    if (v) sf.value = v;
}

function resetSelectAmbiente(lista) {
    const sa = document.getElementById('sel-ambiente');
    if (!sa) return;
    const v = sa.value;
    sa.innerHTML = '<option value="">-- Sin ambiente --</option>';
    lista.forEach(a => sa.add(new Option(a.nombre, a.id)));
    if (v) sa.value = v;
}

// ── Auto-filtro por categoría ──────────────────────────────────────────
async function aplicarFiltroCategoria(nombreInstructor) {
    const instId = resolveInstructorId(nombreInstructor);
    if (!instId || instId === state.instructorActivo) return;
    state.instructorActivo = instId;
    const badge = document.getElementById('badge-categoria');
    try {
        const res = await api.get('categorias.php', { para_instructor: instId });
        if (res.filtrado) {
            state.fichasFiltradas    = res.fichas;
            state.ambientesFiltrados = res.ambientes;
            resetSelectFicha(res.fichas);
            resetSelectAmbiente(res.ambientes);
            if (badge) {
                badge.querySelector('span').textContent =
                    `Categoría: ${res.fichas.length} programas · ${res.ambientes.length} ambientes`;
                badge.style.display = 'inline-flex';
            }
        } else {
            state.fichasFiltradas = null;
            state.ambientesFiltrados = null;
            resetSelectFicha(state.fichas);
            resetSelectAmbiente(state.ambientes);
            if (badge) badge.style.display = 'none';
        }
    } catch(e) { limpiarFiltroCategoria(); }
}

function limpiarFiltroCategoria() {
    state.fichasFiltradas = null; state.ambientesFiltrados = null; state.instructorActivo = null;
    resetSelectFicha(state.fichas);
    resetSelectAmbiente(state.ambientes);
    const badge = document.getElementById('badge-categoria');
    if (badge) badge.style.display = 'none';
}

function limpiarResumenInstructor() {
    state.lastResumenRows = null;
    const el = document.getElementById('resumen-content');
    const sesiones = document.getElementById('resumen-sesiones');
    const horas    = document.getElementById('resumen-horas');
    if (el) el.innerHTML = '<div class="info-placeholder">Seleccione un instructor para ver su carga actual</div>';
    if (sesiones) sesiones.textContent = '—';
    if (horas)    horas.textContent    = '—';
}

async function actualizarResumenInstructor(nombre) {
    const instId = resolveInstructorId(nombre);
    if (!instId) { limpiarResumenInstructor(); return; }
    try {
        const { data } = await api.get('asignaciones.php', { instructor_id: instId });
        if (!data || !data.length) {
            state.lastResumenRows = [];
            document.getElementById('resumen-content').innerHTML =
                '<div class="info-placeholder">Este instructor no tiene asignaciones registradas</div>';
            document.getElementById('resumen-sesiones').textContent = '0';
            document.getElementById('resumen-horas').textContent    = '0';
        } else {
            state.lastResumenRows = data;
            renderResumen(data);
        }
    } catch (e) { limpiarResumenInstructor(); }
}

// ── Render resumen (despacha según vista) ──────────────────────────────
function renderResumen(rows) {
    const dias    = ['Lunes','Martes','Miércoles','Jueves','Viernes'];
    const totalSesiones = rows.length;
    const totalHoras    = rows.reduce((s,r) => s + (r.horas_sesion||0), 0);

    // Actualizar stats
    const sesEl = document.getElementById('resumen-sesiones');
    const horEl = document.getElementById('resumen-horas');
    if (sesEl) sesEl.textContent = totalSesiones;
    if (horEl) horEl.textContent = totalHoras;

    if (state.vistaResumen === 'horas') {
        renderVistaHoras(rows, dias);
    } else {
        renderVistaHorario(rows, dias);
    }
}

// ── Vista Horario semanal ──────────────────────────────────────────────
function renderVistaHorario(rows, dias) {
    // Construir mapa día → bloque → row
    const map = {};
    rows.forEach(r => {
        if (!dias.includes(r.dia)) return;
        map[r.dia] = map[r.dia] || {};
        // Un instructor puede tener varios programas el mismo día/bloque (poco común, pero lo mostramos todos)
        const b = (r.bloque||'').toUpperCase();
        map[r.dia][b] = map[r.dia][b] || [];
        map[r.dia][b].push(r);
    });

    let html = '<table class="tabla-horario"><thead><tr>';
    html += '<th>Día</th>';
    html += '<th style="color:var(--primary)">☀ Mañana</th>';
    html += '<th style="color:var(--orange,#f97316)">◑ Tarde</th>';
    html += '</tr></thead><tbody>';

    dias.forEach(d => {
        html += `<tr><td>${d.substring(0,3).toUpperCase()}</td>`;
        ['MAÑANA','TARDE'].forEach(bloque => {
            const esManana = bloque === 'MAÑANA';
            // buscar con variante MANANA también
            const clave = esManana
                ? (map[d]?.['MAÑANA'] || map[d]?.['MANANA'])
                : (map[d]?.['TARDE']);
            if (clave && clave.length) {
                html += '<td>';
                clave.forEach(rr => {
                    html += `<div class="celda-asignada${esManana ? '' : ' tarde'}">
                        <div class="prog-nombre">${abrevPrograma(rr.ficha_nombre)}</div>
                        <div class="prog-meta">${rr.horas_sesion||'?'}h${rr.ambiente ? ` · ${rr.ambiente}` : ''}</div>
                    </div>`;
                });
                html += '</td>';
            } else {
                html += '<td><span class="celda-vacia">—</span></td>';
            }
        });
        html += '</tr>';
    });

    html += '</tbody></table>';

    const content = document.getElementById('resumen-content');
    if (content) content.innerHTML = html;
}

// Abrevia el nombre del programa para que quepa mejor
function abrevPrograma(nombre) {
    if (!nombre) return '—';
    if (nombre.length <= 32) return nombre;
    return nombre.substring(0, 30) + '…';
}

// ── Vista Horas ────────────────────────────────────────────────────────
function renderVistaHoras(rows, dias) {
    // Calcular horas por día y bloque
    const porDia = {};
    dias.forEach(d => { porDia[d] = { manana: 0, tarde: 0 }; });

    rows.forEach(r => {
        if (!dias.includes(r.dia)) return;
        const b = (r.bloque||'').toUpperCase();
        const h = r.horas_sesion || 0;
        if (b.includes('MAÑANA') || b.includes('MANANA')) porDia[r.dia].manana += h;
        else if (b.includes('TARDE'))                      porDia[r.dia].tarde  += h;
    });

    // ── Grid de días ──
    let html = '<div class="horas-grid">';
    dias.forEach(d => {
        const { manana, tarde } = porDia[d];
        const total = manana + tarde;
        html += `<div class="dia-card">
            <div class="dia-card-header">${d.substring(0,3)}</div>
            <div class="dia-card-body">
                <div class="dia-bloque">
                    <div class="dia-bloque-label">Mañana</div>
                    <div class="dia-bloque-horas ${manana > 0 ? 'manana' : 'vacio'}">${manana > 0 ? manana+'h' : '—'}</div>
                </div>
                <div class="dia-bloque">
                    <div class="dia-bloque-label">Tarde</div>
                    <div class="dia-bloque-horas ${tarde > 0 ? 'tarde' : 'vacio'}">${tarde > 0 ? tarde+'h' : '—'}</div>
                </div>
                ${total > 0
                    ? `<div class="dia-total">Total <strong>${total}h</strong></div>`
                    : `<div class="dia-total" style="color:var(--bd2)">Libre</div>`
                }
            </div>
        </div>`;
    });
    html += '</div>';

    // ── Horas estimadas por mes ──
    const trim = parseInt(document.getElementById('sel-trimestre')?.value
        || rows[0]?.trimestre_id || 1, 10);
    const mesesPorTrim = {
        1: ['Enero','Febrero','Marzo'],
        2: ['Abril','Mayo','Junio'],
        3: ['Julio','Agosto','Septiembre'],
        4: ['Octubre','Noviembre','Diciembre']
    };
    const meses     = mesesPorTrim[trim] || [];
    const semanas   = [4, 4, 4];  // estimación simple
    const horasSemanales = rows.reduce((s,r) => s + (r.horas_sesion||0), 0);

    html += '<div class="meses-section-title">Horas estimadas por mes</div>';
    html += '<div class="meses-grid">';
    meses.forEach((m, i) => {
        const val = horasSemanales * semanas[i];
        html += `<div class="mes-card">
            <div class="mes-card-nombre">${m}</div>
            <div class="mes-card-horas">${val}</div>
            <div class="mes-card-sub">horas est.</div>
        </div>`;
    });
    html += '</div>';

    const content = document.getElementById('resumen-content');
    if (content) content.innerHTML = html;
}

function resolveInstructorId(nombre) {
    const f = state.instructores.find(i => i.nombre === nombre.trim().toUpperCase());
    return f ? f.id : null;
}

// ── Cargar tabla ───────────────────────────────────────────────────────
async function cargarTabla() {
    const tri   = document.getElementById('fil-trimestre')?.value || '1';
    const instN = document.getElementById('fil-instructor')?.value || '';
    const instId = instN ? resolveInstructorId(instN) : null;
    const params = { trimestre_id: tri };
    if (instId) params.instructor_id = instId;
    tbodyLoading();
    try {
        const { data } = await api.get('asignaciones.php', params);
        window._lastRows = data;
        renderTabla(data);
    } catch(e) { tbodyError('Error: ' + e.message); }
}

function renderTabla(rows) {
    const tbody = obtenerTbody();
    if (!rows || !rows.length) {
        tbody.innerHTML = `<tr><td colspan="8" style="color:var(--text-3);padding:36px;text-align:center;">
            ${ICONS.info} No hay asignaciones para este trimestre</td></tr>`;
        return;
    }
    tbody.innerHTML = rows.map(r => `
        <tr class="${r.bloque==='MAÑANA'||r.bloque==='MANANA'?'fila-manana':'fila-tarde'}">
            <td class="text-left"><strong>${r.instructor}</strong></td>
            <td class="text-left" style="font-size:.8rem;">${r.ficha_nombre}</td>
            <td style="font-size:.75rem;color:var(--text-3);">${r.ficha_codigo||'—'}</td>
            <td>${r.dia}</td>
            <td><span class="badge ${r.bloque==='MAÑANA'||r.bloque==='MANANA'?'badge-blue':'badge-orange'}">${r.bloque}</span></td>
            <td class="text-left" style="font-size:.8rem;">${r.ambiente||'—'}</td>
            <td><strong>${r.horas_sesion??'—'}</strong> h</td>
            <td class="no-print" style="white-space:nowrap;">
                <button class="btn btn-blue btn-sm btn-icon" onclick="editarAsignacion(${r.id})">${ICONS.edit}</button>
                <button class="btn btn-red  btn-sm btn-icon" onclick="eliminarAsignacion(${r.id})">${ICONS.trash}</button>
            </td>
        </tr>`).join('');
}

// ── Guardar ────────────────────────────────────────────────────────────
async function guardarAsignacion() {
    const instNombre = document.getElementById('inp-instructor').value.trim().toUpperCase();
    const instId     = resolveInstructorId(instNombre);
    if (!instId) { showToast('Instructor no encontrado en la lista', 'error'); return; }
    const fichaId = document.getElementById('sel-ficha').value;
    if (!fichaId) { showToast('Selecciona una ficha', 'error'); return; }
    const body = {
        trimestre_id:  document.getElementById('sel-trimestre').value,
        instructor_id: instId,
        ficha_id:      fichaId,
        dia_id:        document.getElementById('sel-dia').value,
        bloque_id:     document.getElementById('sel-bloque').value,
        ambiente_id:   document.getElementById('sel-ambiente').value || null,
        horas_sesion:  document.getElementById('sel-horas').value,
    };
    const btn = document.getElementById('btn-guardar');
    if (btn) btn.disabled = true;
    try {
        if (state.editingId) {
            await api.put('asignaciones.php', state.editingId, body);
            showToast('Asignación actualizada');
        } else {
            await api.post('asignaciones.php', body);
            showToast('Asignación guardada');
        }
        resetForm();
        closeModal('modal-registro');
        await cargarTabla();
    } catch(e) { showToast('Error: ' + e.message, 'error'); }
    finally    { if (btn) btn.disabled = false; }
}

function resetForm() {
    state.editingId = null; state.instructorActivo = null;
    document.getElementById('inp-instructor').value  = '';
    document.getElementById('sel-ficha').value       = '';
    document.getElementById('sel-ambiente').value    = '';
    document.getElementById('modal-titulo').textContent = 'Nueva Asignación';
    const btn = document.getElementById('btn-guardar');
    if (btn) btn.innerHTML = ICONS.save + ' Guardar';
    limpiarFiltroCategoria();
    limpiarResumenInstructor();
}

async function editarAsignacion(id) {
    try {
        const { data } = await api.get('asignaciones.php', { id });
        if (!data || !data.length) { showToast('No encontrada', 'error'); return; }
        const r = data[0];
        state.editingId = id;
        document.getElementById('inp-instructor').value  = r.instructor;
        document.getElementById('sel-trimestre').value   = r.trimestre_id;
        document.getElementById('sel-dia').value         = r.dia_id;
        document.getElementById('sel-bloque').value      = r.bloque_id;
        document.getElementById('sel-horas').value       = r.horas_sesion || 6;
        document.getElementById('modal-titulo').textContent = 'Editar Asignación';
        const btn = document.getElementById('btn-guardar');
        if (btn) btn.innerHTML = ICONS.refresh + ' Actualizar';
        await aplicarFiltroCategoria(r.instructor);
        actualizarResumenInstructor(r.instructor);
        document.getElementById('sel-ficha').value    = r.ficha_id;
        document.getElementById('sel-ambiente').value = r.ambiente_id || '';
        openModal('modal-registro');
    } catch(e) { showToast('Error: ' + e.message, 'error'); }
}

async function eliminarAsignacion(id) {
    if (!confirmDelete('¿Eliminar esta asignación?')) return;
    try {
        await api.delete('asignaciones.php', id);
        showToast('Asignación eliminada');
        await cargarTabla();
    } catch(e) { showToast('Error: ' + e.message, 'error'); }
}

// ── Eventos ────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    initRegistro();

    document.getElementById('fil-trimestre')?.addEventListener('change', cargarTabla);
    document.getElementById('btn-aplicar-filtro')?.addEventListener('click', cargarTabla);
    document.getElementById('btn-guardar')?.addEventListener('click', guardarAsignacion);
    document.getElementById('btn-nueva-asig')?.addEventListener('click', () => {
        resetForm();
        openModal('modal-registro');
    });

    // Cambiar trimestre dentro del modal → refrescar resumen
    document.getElementById('sel-trimestre')?.addEventListener('change', () => {
        const v = document.getElementById('inp-instructor').value.trim();
        if (v) actualizarResumenInstructor(v);
    });

    // Input del instructor: filtrar categoría y actualizar resumen con debounce
    const inpInst = document.getElementById('inp-instructor');
    if (inpInst) {
        let t;
        inpInst.addEventListener('input', () => {
            clearTimeout(t);
            const v = inpInst.value.trim();
            if (!v) { limpiarFiltroCategoria(); limpiarResumenInstructor(); return; }
            t = setTimeout(() => {
                aplicarFiltroCategoria(v);
                actualizarResumenInstructor(v);
            }, 300);
        });
        inpInst.addEventListener('change', () => {
            const v = inpInst.value.trim();
            if (v) { aplicarFiltroCategoria(v); actualizarResumenInstructor(v); }
            else   { limpiarFiltroCategoria(); limpiarResumenInstructor(); }
        });
    }
});