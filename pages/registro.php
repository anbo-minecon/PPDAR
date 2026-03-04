<?php
$pageTitle  = 'Asignación de Instructores';
$pageScript = 'registro.js';
include '_layout_top.php';
?>

<style>
/* ── Modal de asignaciones ──────────────────────────────────────── */
#modal-registro .modal { max-width: 980px; }

#modal-registro .modal-body {
    display: flex;
    gap: 28px;
    flex-wrap: nowrap;
    align-items: flex-start;
    padding: 24px;
}

/* Columna izquierda: formulario */
#modal-registro .modal-left {
    flex: 0 0 42%;
    min-width: 300px;
}
#modal-registro .modal-left .form-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
}
#modal-registro .modal-left .form-group.full {
    grid-column: 1 / -1;
}
#modal-registro .modal-left label {
    font-size: .8rem;
    font-weight: 600;
    color: var(--text-2);
    margin-bottom: 5px;
}

/* Columna derecha: resumen */
#modal-registro .modal-right {
    flex: 1;
    min-width: 0;
    background: var(--bg-2, #f8f9fa);
    border: 1px solid var(--bd2, #e2e8f0);
    border-radius: 10px;
    padding: 16px;
    max-height: 540px;
    overflow-y: auto;
}

/* Divisor vertical */
#modal-registro .modal-divider {
    width: 1px;
    background: var(--bd2, #e2e8f0);
    align-self: stretch;
    flex-shrink: 0;
}

/* Cabecera del panel de resumen */
.resumen-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
    gap: 10px;
    flex-wrap: wrap;
}
.resumen-title {
    font-weight: 700;
    font-size: .9rem;
    color: var(--text-1);
}
.resumen-stats {
    display: flex;
    gap: 12px;
}
.resumen-stat {
    text-align: center;
    background: var(--bg, #fff);
    border: 1px solid var(--bd2, #e2e8f0);
    border-radius: 8px;
    padding: 6px 12px;
    min-width: 64px;
}
.resumen-stat .stat-val {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--primary, #2563eb);
    line-height: 1.2;
}
.resumen-stat .stat-lbl {
    font-size: .68rem;
    color: var(--text-3);
    text-transform: uppercase;
    letter-spacing: .03em;
}

/* Toggle de vista */
.vista-toggle {
    display: flex;
    gap: 4px;
    background: var(--bg, #fff);
    border: 1px solid var(--bd2, #e2e8f0);
    border-radius: 8px;
    padding: 3px;
}
.vista-toggle button {
    border: none;
    background: transparent;
    padding: 5px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-size: .75rem;
    font-weight: 600;
    color: var(--text-3);
    transition: all .18s;
    display: flex;
    align-items: center;
    gap: 5px;
    white-space: nowrap;
}
.vista-toggle button.active {
    background: var(--primary, #2563eb);
    color: #fff;
    box-shadow: 0 1px 4px rgba(37,99,235,.25);
}
.vista-toggle button:not(.active):hover {
    background: var(--bg-hover, #f1f5f9);
    color: var(--text-1);
}

/* ── Vista horario semanal ────────────────────────────── */
.tabla-horario {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: .78rem;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid var(--bd2, #e2e8f0);
}
.tabla-horario thead th {
    background: var(--bg-3, #f1f5f9);
    padding: 8px 10px;
    font-weight: 700;
    font-size: .72rem;
    text-transform: uppercase;
    letter-spacing: .04em;
    color: var(--text-2);
    text-align: center;
    border-bottom: 1px solid var(--bd2, #e2e8f0);
}
.tabla-horario thead th:first-child { text-align: left; padding-left: 12px; }
.tabla-horario tbody td {
    padding: 8px 10px;
    vertical-align: top;
    border-bottom: 1px solid var(--bd2, #e2e8f0);
    text-align: center;
}
.tabla-horario tbody tr:last-child td { border-bottom: none; }
.tabla-horario tbody td:first-child {
    font-weight: 700;
    text-align: left;
    padding-left: 12px;
    color: var(--text-2);
    font-size: .75rem;
    white-space: nowrap;
}
.celda-asignada {
    background: var(--g-dim, #eff6ff);
    border-radius: 6px;
    padding: 5px 7px;
    border-left: 3px solid var(--primary, #2563eb);
    text-align: left;
    display: inline-block;
    width: 100%;
    box-sizing: border-box;
}
.celda-asignada.tarde {
    background: var(--orange-dim, #fff7ed);
    border-left-color: var(--orange, #f97316);
}
.celda-asignada .prog-nombre {
    font-weight: 600;
    font-size: .73rem;
    color: var(--text-1);
    line-height: 1.3;
    margin-bottom: 2px;
}
.celda-asignada .prog-meta {
    font-size: .68rem;
    color: var(--text-3);
}
.celda-vacia {
    color: var(--bd2, #cbd5e1);
    font-size: .85rem;
}

/* ── Vista horas ────────────────────────────────────────── */
.horas-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 8px;
    margin-bottom: 16px;
}
.dia-card {
    background: var(--bg, #fff);
    border: 1px solid var(--bd2, #e2e8f0);
    border-radius: 8px;
    overflow: hidden;
    text-align: center;
}
.dia-card-header {
    background: var(--bg-3, #f1f5f9);
    padding: 5px 4px;
    font-size: .68rem;
    font-weight: 700;
    color: var(--text-2);
    text-transform: uppercase;
    letter-spacing: .04em;
    border-bottom: 1px solid var(--bd2, #e2e8f0);
}
.dia-card-body { padding: 8px 4px; }
.dia-bloque {
    margin-bottom: 6px;
}
.dia-bloque:last-child { margin-bottom: 0; }
.dia-bloque-label {
    font-size: .62rem;
    text-transform: uppercase;
    color: var(--text-3);
    letter-spacing: .03em;
    margin-bottom: 2px;
}
.dia-bloque-horas {
    font-size: 1.1rem;
    font-weight: 800;
    line-height: 1;
}
.dia-bloque-horas.manana { color: var(--primary, #2563eb); }
.dia-bloque-horas.tarde  { color: var(--orange, #f97316); }
.dia-bloque-horas.vacio  { color: var(--bd2, #cbd5e1); font-size: .85rem; }
.dia-total {
    border-top: 1px solid var(--bd2, #e2e8f0);
    margin-top: 6px;
    padding-top: 5px;
    font-size: .72rem;
    color: var(--text-2);
}
.dia-total strong { font-size: .85rem; }

/* Meses en vista horas */
.meses-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
}
.mes-card {
    background: var(--bg, #fff);
    border: 1px solid var(--bd2, #e2e8f0);
    border-radius: 8px;
    padding: 10px;
    text-align: center;
}
.mes-card-nombre {
    font-size: .72rem;
    font-weight: 600;
    text-transform: uppercase;
    color: var(--text-3);
    letter-spacing: .05em;
    margin-bottom: 4px;
}
.mes-card-horas {
    font-size: 1.4rem;
    font-weight: 800;
    color: var(--primary, #2563eb);
    line-height: 1.1;
}
.mes-card-sub {
    font-size: .65rem;
    color: var(--text-3);
    margin-top: 1px;
}
.meses-section-title {
    font-size: .75rem;
    font-weight: 700;
    color: var(--text-2);
    text-transform: uppercase;
    letter-spacing: .05em;
    margin-bottom: 8px;
    margin-top: 4px;
}

/* Placeholder */
.info-placeholder {
    color: var(--text-3);
    font-size: .85rem;
    text-align: center;
    padding: 32px 16px;
}

/* Badge de categoría */
#badge-categoria {
    display: none;
    margin-top: 6px;
    background: var(--g-dim);
    border: 1px solid var(--g);
    color: var(--g);
    padding: 3px 10px;
    border-radius: 20px;
    font-size: .7rem;
    font-weight: 700;
    gap: 5px;
    align-items: center;
}
</style>


<div class="topbar">
    <h1><?= icon('register','icon icon-md') ?> Asignación de Instructores</h1>
    <div class="topbar-actions no-print">
        <button class="btn btn-primary" id="btn-nueva-asig"><?= icon('plus') ?> Nueva Asignación</button>
        <button class="btn btn-gray" onclick="exportCSV(window._lastRows||[], 'asignaciones.csv')"><?= icon('export') ?> Exportar CSV</button>
        <button id="theme-toggle" title="Cambiar tema">
            <svg class="icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
            <svg class="icon-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>
    </div>
</div>

<div class="page-body">

<div class="card no-print">
    <div class="card-title"><?= icon('filter') ?> Filtros</div>
    <div class="form-grid">
        <div class="form-group">
            <label>Trimestre</label>
            <select id="fil-trimestre">
                <option value="1">Trimestre I</option>
                <option value="2">Trimestre II</option>
                <option value="3">Trimestre III</option>
                <option value="4">Trimestre IV</option>
            </select>
        </div>
        <div class="form-group">
            <label>Instructor (opcional)</label>
            <input type="text" id="fil-instructor" list="dl-instructores-fil" placeholder="Filtrar por instructor...">
            <datalist id="dl-instructores-fil"></datalist>
        </div>
        <div class="form-group" style="align-self:flex-end;">
            <button class="btn btn-blue" id="btn-aplicar-filtro"><?= icon('search') ?> Aplicar filtro</button>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-title"><?= icon('clipboard') ?> Asignaciones registradas</div>
    <div class="table-wrapper">
        <table id="tabla-asignaciones">
            <thead>
                <tr>
                    <th>Instructor</th><th>Programa de formación</th><th>Ficha</th>
                    <th>Día</th><th>Jornada</th><th>Ambiente</th>
                    <th>Horas</th><th class="no-print">Acciones</th>
                </tr>
            </thead>
            <tbody><tr><td colspan="8"><div class="spinner"></div></td></tr></tbody>
        </table>
    </div>
</div>

<!-- MODAL -->
<div class="modal-backdrop" id="modal-registro">
    <div class="modal" style="max-width:980px; width:95vw;">
        <div class="modal-header">
            <span class="modal-title" id="modal-titulo">Nueva Asignación</span>
            <button class="modal-close" onclick="closeModal('modal-registro')"><?= icon('close') ?></button>
        </div>

        <div class="modal-body">

            <!-- ── Columna izquierda: formulario ── -->
            <div class="modal-left">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Trimestre *</label>
                        <select id="sel-trimestre">
                            <option value="1">I</option><option value="2">II</option>
                            <option value="3">III</option><option value="4">IV</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Horas sesión</label>
                        <select id="sel-horas">
                            <option value="6">6 Horas</option>
                            <option value="3">3 Horas</option>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Instructor *</label>
                        <input type="text" id="inp-instructor" list="dl-instructores" placeholder="Escriba el nombre...">
                        <datalist id="dl-instructores"></datalist>
                        <span id="badge-categoria" style="margin-top:5px;">
                            <?= icon('filter','icon icon-sm') ?> <span></span>
                        </span>
                    </div>
                    <div class="form-group full">
                        <label>Programa de formación *</label>
                        <select id="sel-ficha"><option value="">-- Seleccione programa --</option></select>
                    </div>
                    <div class="form-group">
                        <label>Día *</label>
                        <select id="sel-dia">
                            <option value="1">Lunes</option>
                            <option value="2">Martes</option>
                            <option value="3">Miércoles</option>
                            <option value="4">Jueves</option>
                            <option value="5">Viernes</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jornada *</label>
                        <select id="sel-bloque">
                            <option value="1">MAÑANA</option>
                            <option value="2">TARDE</option>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Ambiente</label>
                        <select id="sel-ambiente"><option value="">-- Sin ambiente --</option></select>
                    </div>
                </div>
            </div>

            <!-- Divisor -->
            <div class="modal-divider"></div>

            <!-- ── Columna derecha: resumen ── -->
            <div class="modal-right" id="info-asignaciones">

                <!-- Cabecera con stats y toggle -->
                <div class="resumen-header">
                    <div>
                        <div class="resumen-title">Carga actual del instructor</div>
                    </div>
                    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                        <div class="resumen-stats">
                            <div class="resumen-stat">
                                <div class="stat-val" id="resumen-sesiones">—</div>
                                <div class="stat-lbl">Sesiones</div>
                            </div>
                            <div class="resumen-stat">
                                <div class="stat-val" id="resumen-horas">—</div>
                                <div class="stat-lbl">h / semana</div>
                            </div>
                        </div>
                        <div class="vista-toggle">
                            <button id="btn-vista-horario" class="active" onclick="setVista('horario')">
                                <?= icon('clipboard','icon icon-sm') ?> Horario
                            </button>
                            <button id="btn-vista-horas" onclick="setVista('horas')">
                                <?= icon('clock','icon icon-sm') ?> Horas
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Contenido dinámico -->
                <div id="resumen-content">
                    <div class="info-placeholder">Seleccione un instructor para ver su carga actual</div>
                </div>

            </div>
        </div>

        <div class="modal-footer">
            <button class="btn btn-gray" onclick="closeModal('modal-registro')"><?= icon('close') ?> Cancelar</button>
            <button class="btn btn-primary" id="btn-guardar"><?= icon('save') ?> Guardar</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const observer = new MutationObserver(() => {
        const src = document.getElementById('dl-instructores');
        const dst = document.getElementById('dl-instructores-fil');
        if (src && dst && src.children.length > 0 && dst.children.length === 0)
            dst.innerHTML = src.innerHTML;
    });
    const dl = document.getElementById('dl-instructores');
    if (dl) observer.observe(dl, { childList: true });
});
</script>

</div><!-- /page-body -->

<?php include '_layout_bot.php'; ?>