// assets/js/reportes.js — Graficos y reportes con Chart.js

let charts = {};

async function initReportes() {
    await cargarInstructores();
    await cargarResumen();
    await cargarGraficos();
    await cargarConsolidado();
}

async function cargarInstructores() {
    try {
        const { data } = await api.get('reportes.php', { tipo: 'instructores' });
        const sel = document.getElementById('sel-instructor-rep');
        if (!sel) return;
        sel.innerHTML = '<option value="">Todos los instructores</option>' +
            data.map(i => `<option value="${i.nombre}">${i.nombre}</option>`).join('');
    } catch (e) { console.error('Error cargando instructores:', e); }
}

async function cargarResumen() {
    try {
        const { data } = await api.get('reportes.php', { tipo:'resumen' });
        document.getElementById('stat-instructores').textContent = data.total_instructores;
        document.getElementById('stat-fichas').textContent       = data.total_fichas;
        document.getElementById('stat-ambientes').textContent    = data.total_ambientes;
        document.getElementById('stat-horas').textContent        = (data.total_horas||0) + ' h';
    } catch(e) { console.error(e); }
}

async function cargarGraficos() {
    const tri = document.getElementById('sel-trimestre-rep')?.value || '1';
    const instr = document.getElementById('sel-instructor-rep')?.value || '';
    destroyCharts();
    await Promise.all([renderGraficoHoras(tri, instr), renderGraficoAmbientes(tri, instr)]);
}

function destroyCharts() {
    Object.values(charts).forEach(c => c?.destroy());
    charts = {};
}

async function renderGraficoHoras(tri, instr = '') {
    try {
        const { data } = await api.get('reportes.php', { tipo: 'horas_instructor', trimestre_id: tri, instr });
        const ctx = document.getElementById('chart-horas')?.getContext('2d');
        if (!ctx) return;
        const labels = data.labels.slice(0,20).map(l => { const p=l.split(' '); return p.slice(0,2).join(' '); });
        charts.horas = new Chart(ctx, {
            type:'bar',
            data:{ labels, datasets:[{ label:'Horas trimestrales', data:data.values.slice(0,20),
                backgroundColor:getPaleta(labels.length), borderRadius:4 }] },
            options:{ responsive:true, maintainAspectRatio:false, indexAxis:'y',
                plugins:{ legend:{display:false}, tooltip:{callbacks:{label:ctx=>` ${ctx.parsed.x} horas`}} },
                scales:{ x:{beginAtZero:true,grid:{display:false}}, y:{grid:{display:false},ticks:{font:{size:10}}} } }
        });
    } catch(e) { console.error('Error grafico horas:', e); }
}

// grafico de dias eliminado — se muestra el uso por ambientes y horas por instructor

async function renderGraficoAmbientes(tri, instr = '') {
    try {
        const { data } = await api.get('reportes.php', { tipo: 'uso_ambientes', trimestre_id: tri, instr });
        const ctx = document.getElementById('chart-ambientes')?.getContext('2d');
        if (!ctx) return;
        charts.ambientes = new Chart(ctx, {
            type:'bar',
            data:{ labels:data.map(d=>d.ambiente), datasets:[{ label:'Sesiones', data:data.map(d=>d.sesiones),
                backgroundColor:'#00324D', borderRadius:4 }] },
            options:{ responsive:true, maintainAspectRatio:false,
                plugins:{legend:{display:false}},
                scales:{ x:{ticks:{font:{size:9},maxRotation:45}}, y:{beginAtZero:true} } }
        });
    } catch(e) { console.error('Error grafico ambientes:', e); }
}

async function cargarConsolidado() {
    const tri = document.getElementById('sel-trimestre-rep')?.value || '1';
    const instr = document.getElementById('sel-instructor-rep')?.value || '';
    showLoading('tabla-consolidado');
    try {
        const { data, meses } = await api.get('reportes.php', { tipo: 'consolidado', trimestre_id: tri, instr });
        renderConsolidado(data, meses);
    } catch(e) {
        document.getElementById('tabla-consolidado').innerHTML =
            `<div class="alert alert-error">Error cargando consolidado: ${e.message}</div>`;
    }
}

function renderConsolidado(rows, meses) {
    const container = document.getElementById('tabla-consolidado');
    if (!rows.length) {
        container.innerHTML = '<div class="alert alert-info">No hay datos para este trimestre</div>'; return;
    }
    let html = `<div class="table-wrapper"><table>
        <thead><tr><th class="text-left">Instructor</th>
        ${meses.map(m=>`<th>${m}</th>`).join('')}<th>TOTAL</th></tr></thead><tbody>`;
    rows.forEach(r => {
        const color = r.total>=200?'#39A900':r.total>=100?'#FF6B00':'#333';
        html += `<tr><td class="text-left" style="font-weight:600;">${r.instructor}</td>
            ${meses.map(m=>`<td>${r[m]??0}</td>`).join('')}
            <td style="font-weight:700;color:${color};">${r.total}</td></tr>`;
    });
    html += '</tbody></table></div>';
    container.innerHTML = html;
}

async function exportarConsolidadoCSV() {
    const tri = document.getElementById('sel-trimestre-rep')?.value || '1';
    const instr = document.getElementById('sel-instructor-rep')?.value || '';
    const { data, meses } = await api.get('reportes.php', { tipo: 'consolidado', trimestre_id: tri, instr });
    const rows = data.map(r => {
        const obj = { Instructor:r.instructor };
        meses.forEach(m => obj[m] = r[m]??0);
        obj['TOTAL'] = r.total;
        return obj;
    });
    exportCSV(rows, `Consolidado_Trimestre${tri}.csv`);
}

document.addEventListener('DOMContentLoaded', () => {
    initReportes();
    document.getElementById('sel-trimestre-rep')?.addEventListener('change', () => {
        cargarGraficos(); cargarConsolidado(); cargarTablaSesionesInstructor(); cargarTablaAmbientes();
    });
    document.getElementById('sel-instructor-rep')?.addEventListener('change', () => {
        cargarGraficos(); cargarConsolidado(); cargarTablaSesionesInstructor(); cargarTablaAmbientes();
    });
    document.getElementById('btn-export-csv')?.addEventListener('click', exportarConsolidadoCSV);
    document.getElementById('btn-print-rep')?.addEventListener('click', () =>
        printSection('area-reportes', 'Reporte Consolidado SENA')
    );
});

// ── Tablas adicionales de datos ────────────────────────────────────────

async function cargarTablaSesionesInstructor() {
    const tri  = document.getElementById('sel-trimestre-rep')?.value || '1';
    const area = document.getElementById('tabla-sesiones-instructor');
    if (!area) return;

    try {
        const instr = document.getElementById('sel-instructor-rep')?.value || '';
        const { data } = await api.get('reportes.php', { tipo: 'horas_instructor', trimestre_id: tri, instr });
        if (!data || !data.labels?.length) {
            area.innerHTML = '<p style="color:var(--text-3);padding:16px;">Sin datos</p>';
            return;
        }

        const rows = data.labels.map((l,i) => ({ instructor: l, horas: data.values[i] }))
            .sort((a,b) => b.horas - a.horas);

        const maxH = rows[0]?.horas || 1;

        let html = `<div class="table-wrapper">
            <table>
                <thead><tr>
                    <th style="text-align:left;">Instructor</th>
                    <th>Horas totales</th>
                    <th style="min-width:160px;">Distribución</th>
                </tr></thead>
                <tbody>`;

        rows.forEach((r, i) => {
            const pct   = Math.round((r.horas / maxH) * 100);
            const color = r.horas >= 100 ? 'var(--green)' : r.horas >= 50 ? 'var(--orange)' : 'var(--text-3)';
            const medal = i < 3 ? ['🥇','🥈','🥉'][i] : '';
            html += `<tr>
                <td style="text-align:left;">${medal} <strong>${r.instructor}</strong></td>
                <td><span style="font-weight:800;font-size:1rem;color:${color};">${r.horas}</span> <span style="color:var(--text-3);font-size:.75rem;">h</span></td>
                <td>
                    <div style="height:6px;border-radius:6px;background:var(--border);">
                        <div style="height:100%;width:${pct}%;background:${color};border-radius:6px;transition:width .4s ease;"></div>
                    </div>
                </td>
            </tr>`;
        });

        html += '</tbody></table></div>';
        html += `<p style="font-size:.72rem;color:var(--text-3);margin-top:8px;padding:0 4px;">
            ${rows.length} instructores · Trimestre ${['I','II','III','IV'][tri-1]} · Total: ${rows.reduce((s,r)=>s+r.horas,0)} horas</p>`;
        area.innerHTML = html;

    } catch(e) {
        area.innerHTML = `<div class="alert alert-error">${ICONS.xCircle} Error: ${e.message}</div>`;
    }
}

async function cargarTablaAmbientes() {
    const tri  = document.getElementById('sel-trimestre-rep')?.value || '1';
    const area = document.getElementById('tabla-uso-ambientes');
    if (!area) return;

    try {
        const instr = document.getElementById('sel-instructor-rep')?.value || '';
        const { data } = await api.get('reportes.php', { tipo: 'uso_ambientes', trimestre_id: tri, instr });
        if (!data?.length) { area.innerHTML = '<p style="color:var(--text-3);padding:16px;">Sin datos</p>'; return; }

        const maxS = data[0]?.sesiones || 1;
        let html = `<div class="table-wrapper"><table>
            <thead><tr>
                <th style="text-align:left;">#</th>
                <th style="text-align:left;">Ambiente</th>
                <th>Sesiones</th>
                <th style="min-width:160px;">Ocupación</th>
            </tr></thead><tbody>`;

        data.forEach((r, i) => {
            const pct   = Math.round((r.sesiones / maxS) * 100);
            const color = pct >= 70 ? 'var(--green)' : pct >= 30 ? 'var(--orange)' : 'var(--text-3)';
            html += `<tr>
                <td style="color:var(--text-3);font-size:.78rem;">${i+1}</td>
                <td style="text-align:left;font-weight:600;">${r.ambiente}</td>
                <td style="font-weight:800;color:${color};">${r.sesiones}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <div style="flex:1;height:6px;border-radius:6px;background:var(--border);">
                            <div style="height:100%;width:${pct}%;background:${color};border-radius:6px;"></div>
                        </div>
                        <span style="font-size:.7rem;color:var(--text-3);width:3ch;">${pct}%</span>
                    </div>
                </td>
            </tr>`;
        });

        html += '</tbody></table></div>';
        area.innerHTML = html;

    } catch(e) {
        area.innerHTML = `<div class="alert alert-error">${ICONS.xCircle} Error: ${e.message}</div>`;
    }
}

// Llamar ambas al iniciar y al cambiar trimestre
const _initReportesOriginal = typeof initReportes === 'function' ? initReportes : null;
async function initReportesCompleto() {
    if (_initReportesOriginal) await _initReportesOriginal();
    cargarTablaSesionesInstructor();
    cargarTablaAmbientes();
}

// Re-hook al cambio de trimestre (añadir sin reemplazar)
document.addEventListener('DOMContentLoaded', () => {
    cargarTablaSesionesInstructor();
    cargarTablaAmbientes();
    document.getElementById('sel-trimestre-rep')?.addEventListener('change', () => {
        cargarTablaSesionesInstructor();
        cargarTablaAmbientes();
    });
    document.getElementById('sel-instructor-rep')?.addEventListener('change', () => {
        cargarTablaSesionesInstructor();
        cargarTablaAmbientes();
    });
});
