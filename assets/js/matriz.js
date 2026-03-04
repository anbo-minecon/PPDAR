// assets/js/matriz.js — Lógica dinámica de la Matriz Académica

let _mtzInstructores = [];

async function initMatriz() {
    try {
        const { data } = await api.get('instructores.php');
        _mtzInstructores = data;
        const dl = document.getElementById('mtz-dl-inst');
        if (dl) data.forEach(i => { const o=document.createElement('option'); o.value=i.nombre; dl.appendChild(o); });
    } catch(e) { console.error('Error cargando instructores:', e); }
}

async function consultarHoras() {
    const tri     = document.getElementById('mtz-trimestre')?.value || '1';
    const instNom = document.getElementById('mtz-instructor')?.value?.trim() || '';
    const instId  = instNom ? (_mtzInstructores.find(i=>i.nombre===instNom.toUpperCase())?.id || null) : null;
    const area    = document.getElementById('area-mtz-tabla');
    const titulo  = document.getElementById('mtz-tabla-titulo');

    area.innerHTML = '<div class="spinner"></div>';

    try {
        const params = { tipo: 'consolidado', trimestre_id: tri };
        const { data, meses } = await api.get('reportes.php', params);

        let filas = data;
        if (instId) {
            filas = data.filter(r => {
                const inst = _mtzInstructores.find(i => i.id === instId);
                return inst && r.instructor === inst.nombre;
            });
            titulo.innerHTML = `${ICONS.teacher} Horas de: <strong>${instNom.toUpperCase()}</strong>`;
        } else {
            titulo.innerHTML = `${ICONS.teacher} Horas trabajadas — Trimestre ${'I II III IV'.split(' ')[tri-1]}`;
        }

        if (!filas.length) {
            area.innerHTML = `<div style="text-align:center;padding:32px;color:var(--text-3);">
                ${ICONS.info} No hay asignaciones para este período.</div>`;
            return;
        }

        renderTablaHoras(area, filas, meses, MATRIZ_SEMANAS[parseInt(tri)]);
    } catch(e) {
        area.innerHTML = `<div class="alert alert-error">${ICONS.xCircle} Error: ${e.message}</div>`;
    }
}

function renderTablaHoras(container, filas, meses, matrizMes) {
    // Construir encabezado con meses → días
    // Para cada mes hay 5 columnas (L M X J V) + subtotal
    let thead = `<thead>
        <tr>
            <th rowspan="2" style="text-align:left;vertical-align:middle;min-width:180px;">Instructor</th>`;

    meses.forEach(mes => {
        thead += `<th colspan="6" class="mes-header">${mes}</th>`;
    });
    thead += `<th rowspan="2" style="vertical-align:middle;">TOTAL<br>HORAS</th></tr><tr>`;

    const diasLabel = ['L','M','X','J','V','Σ'];
    meses.forEach(() => {
        diasLabel.forEach(d => {
            thead += `<th style="font-size:.62rem;padding:5px 4px;">${d}</th>`;
        });
    });
    thead += '</tr></thead>';

    // Filas de datos
    let maxHoras = Math.max(...filas.map(f => f.total || 0), 1);

    let tbody = '<tbody>';
    filas.forEach((row, idx) => {
        const bgAlt = idx % 2 === 0 ? '' : 'background:var(--surface-2);';
        tbody += `<tr style="${bgAlt}">`;
        tbody += `<td style="text-align:left;font-weight:600;font-size:.82rem;">${row.instructor}</td>`;

        let totalRow = 0;
        meses.forEach(mes => {
            const semanas  = matrizMes?.[mes] || {};
            const hMes     = row[mes] || 0;
            totalRow += hMes;

            // Calcular horas por día
            const asigs = {}; // dia_id → horas (no las tenemos aquí, usar hMes/semanas)
            // Por días: distribuir las horas del mes proporcionalmente por semanas
            const totalSem = Object.values(semanas).reduce((a,b)=>a+b,0) || 1;
            const diasMes  = [1,2,3,4,5];
            diasMes.forEach(d => {
                const semD = semanas[d] || 0;
                const hDia = semD > 0 ? Math.round((hMes * semD / totalSem)) : 0;
                const cls  = hDia === 0 ? 'cel-cero' : hDia >= 20 ? 'cel-alto' : '';
                tbody += `<td class="cel-dia ${cls}">${hDia > 0 ? hDia : '—'}</td>`;
            });
            // Subtotal del mes
            tbody += `<td style="font-weight:700;background:rgba(57,169,0,0.06);font-size:.82rem;">${hMes}</td>`;
        });

        // Color de la barra de total
        const pct   = Math.round((row.total / maxHoras) * 100);
        const color = row.total >= 150 ? 'var(--green)' : row.total >= 80 ? 'var(--orange)' : 'var(--text-3)';
        tbody += `<td class="cel-total">
            <span style="color:${color};font-size:.9rem;">${row.total}</span>
            <div style="height:3px;border-radius:3px;background:var(--border);margin-top:4px;">
                <div style="height:100%;width:${pct}%;background:${color};border-radius:3px;"></div>
            </div>
        </td>`;
        tbody += '</tr>';
    });

    // Fila de totales
    tbody += `<tr style="background:var(--green-dim);">`;
    tbody += `<td style="text-align:left;font-weight:800;color:var(--blue);">TOTALES</td>`;
    let granTotal = 0;
    meses.forEach(mes => {
        const semanas   = matrizMes?.[mes] || {};
        const totalSem  = Object.values(semanas).reduce((a,b)=>a+b,0) || 1;
        const totalMes  = filas.reduce((s,r) => s+(r[mes]||0), 0);
        granTotal += totalMes;
        [1,2,3,4,5].forEach(d => {
            const semD = semanas[d] || 0;
            const hDia = semD > 0 ? Math.round(totalMes * semD / totalSem) : 0;
            tbody += `<td style="font-weight:700;">${hDia > 0 ? hDia : '—'}</td>`;
        });
        tbody += `<td style="font-weight:800;color:var(--blue);">${totalMes}</td>`;
    });
    tbody += `<td style="font-weight:800;color:var(--green);font-size:1rem;">${granTotal}</td>`;
    tbody += '</tr></tbody>';

    container.innerHTML = `
        <div style="margin-bottom:10px;font-size:.78rem;color:var(--text-3);">
            ${filas.length} instructor(es) · Horas calculadas según semanas efectivas de la matriz 2026
        </div>
        <div class="table-wrapper">
            <table class="tabla-horas">${thead}${tbody}</table>
        </div>`;
}

document.addEventListener('DOMContentLoaded', () => {
    initMatriz();
    document.getElementById('btn-mtz-buscar')?.addEventListener('click', consultarHoras);
    document.getElementById('mtz-trimestre')?.addEventListener('change', () => {
        if (document.getElementById('area-mtz-tabla')?.querySelector('table')) {
            consultarHoras();
        }
    });
});
