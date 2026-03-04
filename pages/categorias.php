<?php
$pageTitle  = 'Categorías';
$pageScript = 'categorias.js';
include '_layout_top.php';
?>

<div class="topbar">
    <h1><?= icon('folder','icon icon-md') ?> Gestión de Categorías</h1>
    <div class="topbar-actions no-print">
        <button class="btn btn-primary" id="btn-nueva-cat"><?= icon('plus') ?> Nueva Categoría</button>
    </div>
</div>

<div class="alert alert-info no-print" style="margin-bottom:20px;">
    <?= icon('info') ?>
    <div>
        <strong>¿Cómo funciona?</strong> Crea una categoría (ej: <em>TECNOLOGÍA</em>), luego asígnale instructores, fichas y ambientes.
        Al registrar una asignación, cuando elijas un instructor, <strong>solo aparecerán las fichas y ambientes de su categoría</strong>.
    
        <button id="theme-toggle" title="Cambiar tema">
        <svg class="icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
        <svg class="icon-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
    </button>
    </div>
</div>

<div class="page-body">

<!-- Lista de categorías -->
<div id="area-categorias">
    <div class="spinner"></div>
</div>

<!-- MODAL: Nueva/Editar categoría -->
<div class="modal-backdrop" id="modal-cat">
    <div class="modal" style="max-width:420px;">
        <div class="modal-header">
            <span class="modal-title" id="modal-cat-titulo">Nueva Categoría</span>
            <button class="modal-close" onclick="closeModal('modal-cat')"><?= icon('close') ?></button>
        </div>
        <div class="form-grid">
            <div class="form-group full">
                <label>Nombre de la categoría *</label>
                <input type="text" id="cat-nombre" placeholder="Ej: TECNOLOGÍA, AGROPECUARIO...">
            </div>
            <div class="form-group full">
                <label>Color identificador</label>
                <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;" id="cat-colores">
                    <?php foreach(['#39A900','#FF6B00','#0077b6','#e67e22','#27ae60','#7B2D8B','#e03131','#1a73e8','#0f766e','#b45309'] as $c): ?>
                    <button type="button" class="color-btn" data-color="<?=$c?>"
                        style="width:30px;height:30px;border-radius:50%;background:<?=$c?>;border:3px solid transparent;cursor:pointer;transition:.15s;"
                        onclick="selColor('<?=$c?>')"></button>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" id="cat-color" value="#39A900">
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('modal-cat')"><?= icon('close') ?> Cancelar</button>
            <button class="btn btn-primary" id="btn-guardar-cat"><?= icon('save') ?> Guardar</button>
        </div>
    </div>
</div>

<!-- MODAL: Asignar miembros a categoría -->
<div class="modal-backdrop" id="modal-asignar">
    <div class="modal" style="max-width:700px;">
        <div class="modal-header">
            <span class="modal-title" id="modal-asignar-titulo">Asignar miembros</span>
            <button class="modal-close" onclick="closeModal('modal-asignar')"><?= icon('close') ?></button>
        </div>

        <!-- Tabs -->
        <div style="display:flex;gap:0;border-bottom:2px solid var(--bd);margin-bottom:18px;">
            <button class="tab-btn active" data-tab="tab-inst"  onclick="cambiarTab(this,'tab-inst')"><?= icon('teacher') ?> Instructores</button>
            <button class="tab-btn"        data-tab="tab-ficha" onclick="cambiarTab(this,'tab-ficha')"><?= icon('graduation') ?> Fichas</button>
            <button class="tab-btn"        data-tab="tab-amb"   onclick="cambiarTab(this,'tab-amb')"><?= icon('building') ?> Ambientes</button>
        </div>

        <div id="tab-inst" class="tab-pane active">
            <div class="form-group" style="margin-bottom:12px;">
                <input type="text" id="q-inst-asignar" placeholder="Buscar instructor..." oninput="filtrarLista('lista-inst-todos','q-inst-asignar')">
            </div>
            <div class="asignar-layout">
                <div class="asignar-col">
                    <div class="asignar-col-title">Disponibles</div>
                    <ul id="lista-inst-todos" class="asignar-lista"></ul>
                </div>
                <div class="asignar-col">
                    <div class="asignar-col-title" style="color:var(--g);">En esta categoría</div>
                    <ul id="lista-inst-asig" class="asignar-lista asig-activos"></ul>
                </div>
            </div>
        </div>

        <div id="tab-ficha" class="tab-pane" style="display:none;">
            <div class="form-group" style="margin-bottom:12px;">
                <input type="text" id="q-ficha-asignar" placeholder="Buscar ficha..." oninput="filtrarLista('lista-ficha-todos','q-ficha-asignar')">
            </div>
            <div class="asignar-layout">
                <div class="asignar-col">
                    <div class="asignar-col-title">Disponibles</div>
                    <ul id="lista-ficha-todos" class="asignar-lista"></ul>
                </div>
                <div class="asignar-col">
                    <div class="asignar-col-title" style="color:var(--g);">En esta categoría</div>
                    <ul id="lista-ficha-asig" class="asignar-lista asig-activos"></ul>
                </div>
            </div>
        </div>

        <div id="tab-amb" class="tab-pane" style="display:none;">
            <div class="form-group" style="margin-bottom:12px;">
                <input type="text" id="q-amb-asignar" placeholder="Buscar ambiente..." oninput="filtrarLista('lista-amb-todos','q-amb-asignar')">
            </div>
            <div class="asignar-layout">
                <div class="asignar-col">
                    <div class="asignar-col-title">Disponibles</div>
                    <ul id="lista-amb-todos" class="asignar-lista"></ul>
                </div>
                <div class="asignar-col">
                    <div class="asignar-col-title" style="color:var(--g);">En esta categoría</div>
                    <ul id="lista-amb-asig" class="asignar-lista asig-activos"></ul>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('modal-asignar')"><?= icon('check') ?> Listo</button>
        </div>
    </div>
</div>

<style>
/* ── Tarjetas de categoría ─────────────────────── */
.cat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 16px;
}
.cat-card {
    background: var(--bg1);
    border-radius: var(--radius);
    border: 1px solid var(--bd);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    transition: var(--t-spring);
    animation: cardIn .35s var(--t-spring) both;
}
.cat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow); }

.cat-card-header {
    padding: 14px 16px 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    color: white;
    position: relative;
}
.cat-card-header::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.15), transparent);
    pointer-events: none;
}

.cat-nombre {
    font-weight: 800;
    font-size: .95rem;
    letter-spacing: .04em;
    text-transform: uppercase;
}
.cat-acciones { display: flex; gap: 5px; position: relative; z-index: 1; }
.cat-acciones button {
    background: rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.3);
    color: white;
    border-radius: 5px;
    padding: 4px 8px;
    cursor: pointer;
    font-size: .72rem;
    display: flex;
    align-items: center;
    gap: 4px;
    transition: var(--t);
    font-family: var(--font);
    font-weight: 600;
}
.cat-acciones button:hover { background: rgba(255,255,255,0.35); }
.cat-acciones button.btn-del { background: rgba(220,38,38,0.3); border-color: rgba(220,38,38,0.5); }
.cat-acciones button.btn-del:hover { background: rgba(220,38,38,0.55); }

.cat-stats {
    padding: 12px 16px;
    display: flex;
    gap: 14px;
    border-bottom: 1px solid var(--bd);
    background: var(--bg2);
}
.cat-stat { text-align: center; flex: 1; }
.cat-stat .n { font-size: 1.4rem; font-weight: 800; color: var(--blue); line-height: 1; }
.cat-stat .l { font-size: .62rem; color: var(--t3); text-transform: uppercase; letter-spacing: .06em; }

.cat-miembros { padding: 12px 16px; }
.cat-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    min-height: 32px;
}
.cat-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 20px;
    font-size: .68rem;
    font-weight: 600;
    background: var(--bg2);
    border: 1px solid var(--bd);
    color: var(--t2);
    max-width: 180px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.cat-tag-label {
    font-size: .58rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--t3);
    margin-bottom: 5px;
}
.cat-tag-mas {
    background: transparent;
    border: 1px dashed var(--bd);
    color: var(--t3);
    font-size: .68rem;
    padding: 3px 9px;
    border-radius: 20px;
}

/* ── Modal asignar ─────────────────────────────── */
.tab-btn {
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 9px 16px;
    background: none;
    border: none;
    border-bottom: 2px solid transparent;
    margin-bottom: -2px;
    cursor: pointer;
    font-size: .8rem;
    font-weight: 600;
    color: var(--t3);
    font-family: var(--font);
    transition: var(--t);
}
.tab-btn:hover { color: var(--t); }
.tab-btn.active { color: var(--blue); border-bottom-color: var(--g); }

.asignar-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    max-height: 320px;
}
.asignar-col-title {
    font-size: .72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--t3);
    margin-bottom: 8px;
}
.asignar-lista {
    list-style: none;
    border: 1px solid var(--bd);
    border-radius: var(--radius-sm);
    overflow-y: auto;
    max-height: 280px;
    padding: 4px;
}
.asignar-lista li {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 6px 9px;
    border-radius: 5px;
    font-size: .8rem;
    color: var(--t);
    cursor: pointer;
    transition: background var(--t);
    gap: 8px;
}
.asignar-lista li:hover { background: var(--bg2); }
.asignar-lista li .tag-accion {
    font-size: .65rem;
    font-weight: 700;
    color: var(--g);
    white-space: nowrap;
    flex-shrink: 0;
}
.asig-activos li .tag-accion { color: var(--red); }
.asignar-lista li span { flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

/* ── Color picker ─────────────────────────────── */
.color-btn.selected {
    border-color: var(--blue) !important;
    transform: scale(1.15);
    box-shadow: 0 0 0 2px white, 0 0 0 4px var(--blue);
}
</style>

</div><!-- /page-body -->

<?php include '_layout_bot.php'; ?>
