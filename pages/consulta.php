<?php
$pageTitle  = 'Consultar Horario';
$pageScript = 'consulta.js';
include '_layout_top.php';
?>

<div class="topbar">
    <h1><?= icon('search','icon icon-md') ?> Consultar Horario</h1>
    <div class="topbar-actions no-print">
        <button class="btn btn-blue" id="btn-imprimir-horario"><?= icon('print') ?> Imprimir / PDF</button>
    
        <button id="theme-toggle" title="Cambiar tema">
        <svg class="icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
        <svg class="icon-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
    </button>
    </div>
</div>

<div class="page-body">

<div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:20px;">
    <div class="card no-print">
        <div class="card-title"><?= icon('teacher') ?> Buscar por Instructor</div>
        <div class="form-group" style="margin-bottom:12px;">
            <label>Trimestre</label>
            <select id="sel-tri-consulta">
                <option value="1">Trimestre I</option><option value="2">Trimestre II</option>
                <option value="3">Trimestre III</option><option value="4">Trimestre IV</option>
            </select>
        </div>
        <div class="form-group" style="margin-bottom:12px;">
            <label>Instructor</label>
            <input type="text" id="inp-inst-consulta" list="dl-inst-consulta" placeholder="Escriba el nombre...">
            <datalist id="dl-inst-consulta"></datalist>
        </div>
        <button class="btn btn-primary btn-full" id="btn-buscar-inst"><?= icon('search') ?> Buscar Horario</button>
    </div>

    <div class="card no-print">
        <div class="card-title"><?= icon('graduation') ?> Buscar por Ficha</div>
        <div class="form-group" style="margin-bottom:12px;">
            <label>Trimestre</label>
            <select id="sel-tri-ficha">
                <option value="1">Trimestre I</option><option value="2">Trimestre II</option>
                <option value="3">Trimestre III</option><option value="4">Trimestre IV</option>
            </select>
        </div>
        <div class="form-group" style="margin-bottom:12px;">
            <label>Ficha</label>
            <select id="sel-ficha-consulta"><option value="">-- Seleccione ficha --</option></select>
        </div>
        <button class="btn btn-blue btn-full" id="btn-buscar-ficha"><?= icon('search') ?> Buscar Instructores</button>
    </div>
</div>

<div class="card" id="resultado-consulta">
    <div style="text-align:center; color:#aaa; padding:40px;">
        <?= icon('search','icon icon-xl') ?>
        <p style="margin-top:12px;">Realiza una búsqueda para ver el horario</p>
    </div>
</div>

<script>
document.getElementById('sel-tri-ficha')?.addEventListener('change', function() {
    document.getElementById('sel-tri-consulta').value = this.value;
});
document.getElementById('sel-tri-consulta')?.addEventListener('change', function() {
    document.getElementById('sel-tri-ficha').value = this.value;
});
</script>

</div><!-- /page-body -->

<?php include '_layout_bot.php'; ?>
