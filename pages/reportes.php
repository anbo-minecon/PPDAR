<?php
$pageTitle  = 'Horas por Instructor';
$pageScript = 'reportes.js';
include '_layout_top.php';
?>

<div class="topbar">
    <h1><?= icon('report','icon icon-md') ?> Horas por Instructor</h1>
    <div class="topbar-actions no-print">
        <select id="sel-trimestre-rep" style="width:auto; padding:8px 12px;">
            <option value="1">Trimestre I</option><option value="2">Trimestre II</option>
            <option value="3">Trimestre III</option><option value="4">Trimestre IV</option>
        </select>
        <select id="sel-instructor-rep" style="width:auto; padding:8px 12px;">
            <option value="">Todos los instructores</option>
        </select>
        <button class="btn btn-primary" id="btn-export-csv"><?= icon('export') ?> CSV</button>
        <button class="btn btn-blue"    id="btn-print-rep"><?= icon('print') ?> Imprimir</button>
    </div>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <span class="stat-label">Instructores</span>
        <span class="stat-value" id="stat-instructores">—</span>
        <?= icon('teacher','icon icon-stat') ?>
    </div>
    <div class="stat-card blue">
        <span class="stat-label">Programas de formación</span>
        <span class="stat-value" id="stat-fichas">—</span>
        <?= icon('graduation','icon icon-stat') ?>
    </div>
    <div class="stat-card orange">
        <span class="stat-label">Ambientes</span>
        <span class="stat-value" id="stat-ambientes">—</span>
        <?= icon('building','icon icon-stat') ?>
    </div>
    <div class="stat-card purple">
        <span class="stat-label">Horas totales</span>
        <span class="stat-value" id="stat-horas" style="font-size:1.3rem;">—</span>
        <?= icon('clock','icon icon-stat') ?>
    
        <button id="theme-toggle" title="Cambiar tema">
        <svg class="icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
        <svg class="icon-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
    </button>
    </div>
</div>

<div class="page-body">

<div id="area-reportes">
    <div class="chart-grid">
        <div class="chart-card" style="grid-column: 1/-1;">
            <div class="chart-title"><?= icon('chart') ?> Horas por instructor en el trimestre (Top 20)</div>
            <div class="chart-container" style="height:420px;"><canvas id="chart-horas"></canvas></div>
        </div>
        
        <div class="chart-card">
            <div class="chart-title"><?= icon('building') ?> Uso de ambientes (Top 15)</div>
            <div class="chart-container"><canvas id="chart-ambientes"></canvas></div>
        </div>
    </div>

    <div class="card" style="margin-top:20px;">
        <div class="card-title"><?= icon('clipboard') ?> Consolidado Mensual por Instructor</div>
        <p style="font-size:0.8rem; color:#888; margin-bottom:12px;">
            Horas calculadas según semanas efectivas de la matriz académica 2026
        </p>
        <div id="tabla-consolidado"><div class="spinner"></div></div>
    </div>
</div>


<!-- ═══ TABLAS DE DATOS ═══════════════════════════════════════ -->
<div class="card" style="margin-top:20px;">
    <div class="card-title"><?= icon('users') ?> Tabla: Sesiones por Instructor</div>
    <div id="tabla-sesiones-instructor">
        <div class="spinner"></div>
    </div>
</div>

<div class="card" style="margin-top:20px;">
    <div class="card-title"><?= icon('building') ?> Tabla: Uso de Ambientes</div>
    <div id="tabla-uso-ambientes">
        <div class="spinner"></div>
    </div>
</div>

</div><!-- /page-body -->

<?php include '_layout_bot.php'; ?>
