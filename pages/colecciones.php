<?php
$pageTitle  = 'Configuración del Sistema';
$pageScript = 'colecciones.js';
include '_layout_top.php';
?>

<div class="topbar">
    <h1><?= icon('settings','icon icon-md') ?> Configuración del Sistema</h1>
    <div class="topbar-actions no-print">
        <button class="btn btn-primary" id="btn-agregar-instructor"><?= icon('plus') ?> Instructor</button>
        <button class="btn btn-blue"    id="btn-agregar-ficha"><?= icon('plus') ?> Ficha</button>
        <button class="btn btn-gray"    id="btn-agregar-ambiente"><?= icon('plus') ?> Ambiente</button>
    
        <button id="theme-toggle" title="Cambiar tema">
        <svg class="icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
        <svg class="icon-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
    </button>
    </div>
</div>

<div class="page-body">

<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:16px;">
    <div class="card">
        <div class="card-title"><?= icon('teacher') ?> Instructores</div>
        <div class="form-group" style="margin-bottom:10px;">
            <input type="text" id="q-instructores" placeholder="Buscar instructor...">
        </div>
        <ul id="lista-instructores" class="col-lista"><li class="spinner-inline">Cargando...</li></ul>
    </div>
    <div class="card">
        <div class="card-title"><?= icon('graduation') ?> Fichas de Formación</div>
        <div class="form-group" style="margin-bottom:10px;">
            <input type="text" id="q-fichas" placeholder="Buscar ficha...">
        </div>
        <ul id="lista-fichas" class="col-lista"><li class="spinner-inline">Cargando...</li></ul>
    </div>
    <div class="card">
        <div class="card-title"><?= icon('building') ?> Ambientes</div>
        <div class="form-group" style="margin-bottom:10px;">
            <input type="text" id="q-ambientes" placeholder="Buscar ambiente...">
        </div>
        <ul id="lista-ambientes" class="col-lista"><li class="spinner-inline">Cargando...</li></ul>
    </div>
</div>

<div class="card" style="margin-top:10px;">
    <div class="card-title"><?= icon('import') ?> Importación Masiva</div>
    <div class="alert alert-info" style="margin-bottom:14px;">
        <?= icon('info') ?> Pega una lista de nombres (uno por línea) para importar varios registros. Los duplicados se ignoran.
    </div>
    <div class="form-grid">
        <div class="form-group">
            <label>Tipo de dato</label>
            <select id="sel-importar-tipo">
                <option value="instructores">Instructores</option>
                <option value="fichas">Fichas</option>
                <option value="ambientes">Ambientes</option>
            </select>
        </div>
        <div class="form-group" style="grid-column: 1/-1;">
            <label>Lista (uno por línea)</label>
            <textarea id="txt-importar" rows="6" placeholder="NOMBRE APELLIDO UNO&#10;NOMBRE APELLIDO DOS&#10;..."></textarea>
        </div>
    </div>
    <button class="btn btn-primary" id="btn-importar-masivo" style="margin-top:10px;"><?= icon('import') ?> Importar</button>
</div>

<div class="modal-backdrop" id="modal-col">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title" id="modal-col-titulo">Agregar</span>
            <button class="modal-close" onclick="closeModal('modal-col')"><?= icon('close') ?></button>
        </div>
        <div class="form-group" style="margin-bottom:12px;">
            <label>Nombre *</label>
            <input type="text" id="inp-col-nombre" placeholder="Nombre en mayúsculas">
        </div>
        <div id="extra-ficha" style="display:none;">
            <div class="form-group" style="margin-bottom:12px;">
                <label>Código SENA (opcional)</label>
                <input type="text" id="inp-col-codigo" placeholder="Ej: 3387713">
            </div>
            <div class="form-group" style="margin-bottom:12px; flex-direction:row; align-items:center; gap:8px;">
                <input type="checkbox" id="inp-col-especial" style="width:auto;">
                <label for="inp-col-especial" style="cursor:pointer;">¿Es ficha especial? (SENNOVA, Permiso, etc.)</label>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-gray" onclick="closeModal('modal-col')"><?= icon('close') ?> Cancelar</button>
            <button class="btn btn-primary" id="btn-guardar-col"><?= icon('save') ?> Guardar</button>
        </div>
    </div>
</div>

<style>
.col-lista { list-style:none; max-height:350px; overflow-y:auto; padding:0; border:1px solid #eee; border-radius:7px; }
.col-lista li { display:flex; justify-content:space-between; align-items:center; padding:8px 10px; border-bottom:1px solid #f0f0f0; font-size:0.83rem; gap:8px; }
.col-lista li:last-child { border-bottom:none; }
.col-lista li span { flex:1; }
.spinner-inline { color:#aaa; justify-content:center; }
</style>

</div><!-- /page-body -->

<?php include '_layout_bot.php'; ?>
