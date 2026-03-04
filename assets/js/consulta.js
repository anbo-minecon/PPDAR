// assets/js/consulta.js — Busqueda de horarios

let dataInst = [], dataFich = [];
let tituloPDF = 'HORARIO';

async function initConsulta() {
    try {
        const [ri, rf] = await Promise.all([api.get('instructores.php'), api.get('fichas.php')]);
        dataInst = ri.data;
        dataFich = rf.data;

        const dl = document.getElementById('dl-inst-consulta');
        if (dl) {
            dl.innerHTML = '';
            dataInst.forEach(i => dl.appendChild(Object.assign(document.createElement('option'), { value: i.nombre })));
        }
        const sf = document.getElementById('sel-ficha-consulta');
        if (sf) {
            sf.innerHTML = '<option value="">-- Todas las fichas --</option>';
            dataFich.forEach(f => sf.add(new Option(f.nombre, f.id)));
        }
    } catch(e) { showToast('Error cargando datos: ' + e.message, 'error'); }
}

async function buscarPorInstructor() {
    const nombre = document.getElementById('inp-inst-consulta')?.value.trim().toUpperCase();
    const tri    = document.getElementById('sel-tri-consulta')?.value || '1';
    if (!nombre) return;
    const inst = dataInst.find(i => i.nombre === nombre);
    if (!inst) { showToast('Instructor no encontrado', 'error'); return; }
    const partes = nombre.split(' ');
    tituloPDF = `${partes[0]}_${partes[partes.length-1][0]}_T${tri}`;
    showLoading('resultado-consulta');
    try {
        const { data } = await api.get('reportes.php', { tipo:'horario_instructor', instructor_id:inst.id, trimestre_id:tri });
        renderHorario(data, nombre, 'instructor');
    } catch(e) {
        document.getElementById('resultado-consulta').innerHTML = `<div class="alert alert-error">Error: ${e.message}</div>`;
    }
}

async function buscarPorFicha() {
    const fichaId = document.getElementById('sel-ficha-consulta')?.value;
    const tri     = document.getElementById('sel-tri-consulta')?.value || '1';
    if (!fichaId) return;
    const ficha = dataFich.find(f => f.id == fichaId);
    showLoading('resultado-consulta');
    try {
        const { data } = await api.get('reportes.php', { tipo:'horario_ficha', ficha_id:fichaId, trimestre_id:tri });
        renderHorario(data, ficha?.nombre || '', 'ficha');
    } catch(e) {
        document.getElementById('resultado-consulta').innerHTML = `<div class="alert alert-error">Error: ${e.message}</div>`;
    }
}

function renderHorario(data, titulo, modo) {
    const container = document.getElementById('resultado-consulta');
    if (!data.length) {
        container.innerHTML = `<div class="alert alert-info">No hay horario registrado para <strong>${titulo}</strong> en este trimestre</div>`;
        return;
    }

    const DIAS    = ['Lunes','Martes','Miercoles','Jueves','Viernes'];
    const BLOQUES = ['MANANA','TARDE'];
    const BLOQUE_LABELS = { 'MANANA':'MANANA', 'TARDE':'TARDE' };

    const grilla = {};
    BLOQUES.forEach(b => { grilla[b] = {}; DIAS.forEach((_,i) => grilla[b][i+1] = []); });

    data.forEach(r => {
        const bl = (r.bloque||'').replace('Ñ','N').replace('ñ','n').toUpperCase();
        if (grilla[bl]?.[r.dia_id] !== undefined) grilla[bl][r.dia_id].push(r);
    });

    let html = `<h3 style="color:var(--sena-blue);margin-bottom:15px;font-size:1.1rem;">
        ${ICONS.calendar} Horario — ${titulo}</h3>
        <div class="table-wrapper">
        <table class="horario-tabla">
            <thead><tr><th>Jornada</th>${DIAS.map(d=>`<th class="dia">${d}</th>`).join('')}</tr></thead>
            <tbody>`;

    BLOQUES.forEach(bloque => {
        const tieneContenido = DIAS.some((_,i) => grilla[bloque][i+1].length > 0);
        if (!tieneContenido) return;
        const bloqueLabel = bloque === 'MANANA' ? 'MAÑANA' : 'TARDE';
        html += `<tr><td><span class="badge ${bloque==='MANANA'?'badge-blue':'badge-orange'}">${bloqueLabel}</span></td>`;
        DIAS.forEach((_,di) => {
            const celdas = grilla[bloque][di+1];
            html += '<td>';
            celdas.forEach(c => {
                const info = modo==='instructor'
                    ? `<strong>${c.ficha}</strong>${c.codigo_sena?` <small>(${c.codigo_sena})</small>`:''}<br><small>${ICONS.building} ${c.ambiente||'—'}</small>`
                    : `<strong>${c.instructor}</strong><br><small>${ICONS.building} ${c.ambiente||'—'}</small>`;
                html += `<div class="horario-celda ${bloque==='TARDE'?'tarde':''}">${info}<br><small>${ICONS.clock} ${c.horas_sesion}h</small></div>`;
            });
            html += '</td>';
        });
        html += '</tr>';
    });

    html += '</tbody></table></div>';
    container.innerHTML = html;
}

function imprimirHorario() {
    const content = document.getElementById('resultado-consulta')?.innerHTML;
    if (!content || content.includes('alert-info')) { showToast('Primero realiza una busqueda', 'error'); return; }
    const oldTitle = document.title;
    document.title = tituloPDF;
    window.print();
    document.title = oldTitle;
}

document.addEventListener('DOMContentLoaded', () => {
    initConsulta();
    document.getElementById('btn-buscar-inst')?.addEventListener('click', buscarPorInstructor);
    document.getElementById('btn-buscar-ficha')?.addEventListener('click', buscarPorFicha);
    document.getElementById('btn-imprimir-horario')?.addEventListener('click', imprimirHorario);
    document.getElementById('inp-inst-consulta')?.addEventListener('keydown', e => {
        if (e.key === 'Enter') buscarPorInstructor();
    });
});
