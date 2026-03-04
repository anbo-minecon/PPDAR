<?php
$pageTitle  = 'Backup y Restauración';
$pageScript = 'backup.js';
include '_layout_top.php';
?>

<div class="topbar">
    <h1><?= icon('backup','icon icon-md') ?> Respaldo del Sistema</h1>
    <div class="topbar-actions">
        <button id="theme-toggle" title="Cambiar tema">
            <svg class="icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
            <svg class="icon-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>
    </div>
</div>

<div class="page-body">

<div class="card" style="border-top:4px solid var(--g);">
    <div class="card-title"><?= icon('chart') ?> Estado actual de la base de datos</div>
    <div class="stat-grid" style="margin:0;">
        <div class="stat-card">
            <span class="stat-label">Asignaciones</span>
            <span class="stat-value" id="info-registros">—</span>
            <?= icon('clipboard','icon icon-stat') ?>
        </div>
        <div class="stat-card blue">
            <span class="stat-label">Instructores</span>
            <span class="stat-value" id="info-instructores">—</span>
            <?= icon('teacher','icon icon-stat') ?>
        </div>
        <div class="stat-card orange">
            <span class="stat-label">Fichas</span>
            <span class="stat-value" id="info-fichas">—</span>
            <?= icon('graduation','icon icon-stat') ?>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-title"><?= icon('download') ?> Exportar Backup</div>
    <div class="alert alert-info" style="margin-bottom:16px;">
        <?= icon('info') ?> El backup incluye: instructores, fichas, ambientes, asignaciones y RAPs.
    </div>
    <div style="display:flex; gap:12px; flex-wrap:wrap;">
        <div style="flex:1; min-width:220px; padding:16px; border:2px solid var(--g); border-radius:10px; text-align:center;">
            <?= icon('package','icon icon-xl') ?>
            <h3 style="color:var(--sena-blue); margin:10px 0 8px;">Backup JSON</h3>
            <p style="font-size:0.82rem; color:#666; margin-bottom:14px;">
                Formato completo, compatible con la importación de este sistema.
            </p>
            <button class="btn btn-primary btn-full" id="btn-export-json"><?= icon('download') ?> Descargar JSON</button>
        </div>
        <div style="flex:1; min-width:220px; padding:16px; border:2px solid var(--sena-blue); border-radius:10px; text-align:center;">
            <?= icon('database','icon icon-xl') ?>
            <h3 style="color:var(--sena-blue); margin:10px 0 8px;">Backup SQL</h3>
            <p style="font-size:0.82rem; color:#666; margin-bottom:14px;">
                Script SQL para importar en phpMyAdmin o MySQL Workbench.
            </p>
            <button class="btn btn-blue btn-full" id="btn-export-sql"><?= icon('download') ?> Descargar SQL</button>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-title"><?= icon('upload') ?> Importar Backup</div>
    <div class="alert alert-warning" style="margin-bottom:16px;">
        <?= icon('warning') ?> <strong>ATENCIÓN:</strong> Importar un backup reemplazará completamente todos los datos actuales.
    </div>
    <div id="import-status"></div>
    <div style="border:2px dashed #ddd; border-radius:10px; padding:30px; text-align:center; cursor:pointer;"
         onclick="document.getElementById('file-import').click()">
        <?= icon('folder','icon icon-xl') ?>
        <p style="font-weight:600; color:var(--sena-blue); margin:10px 0 6px;">Haz clic para seleccionar archivo</p>
        <p style="font-size:0.8rem; color:#aaa;">Solo archivos .json generados por SIGAF</p>
        <input type="file" id="file-import" accept=".json" style="display:none;">
    </div>
    <button class="btn btn-orange btn-full" id="btn-import" style="margin-top:14px;">
        <?= icon('upload') ?> Importar Backup JSON
    </button>
</div>

<div class="card">
    <div class="card-title"><?= icon('list') ?> Procedimiento recomendado</div>
    <ol style="padding-left:20px; line-height:2.2; color:#555; font-size:0.875rem;">
        <li>Ir a <strong>Backup / Importar</strong> al menos una vez por semana.</li>
        <li>Hacer clic en <strong>"Descargar JSON"</strong> y guardar en una carpeta segura.</li>
        <li>Si migras de servidor: descargar SQL e importar en phpMyAdmin del nuevo servidor.</li>
        <li>Para restaurar: usar <strong>"Importar Backup JSON"</strong> con el archivo descargado.</li>
        <li>El archivo SQL inicial del esquema está en <code>/sql/programacion_sena.sql</code>.</li>
    </ol>
</div>

</div><!-- /page-body -->

<?php include '_layout_bot.php'; ?>
