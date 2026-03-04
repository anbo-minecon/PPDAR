<?php
$pageTitle  = 'Ayuda y Documentación';
$pageScript = '';
include '_layout_top.php';
?>

<style>
/* ── Ayuda page styles ───────────────────────── */
.help-tabs { display:flex; gap:2px; border-bottom:1px solid var(--bd2); margin-bottom:24px; position:sticky; top:0; background:var(--bg); z-index:10; padding:16px 24px 0; margin:0 -24px 24px; padding-bottom:0; }
.help-tab  { padding:10px 18px; background:transparent; border:none; cursor:pointer; font-size:.8rem; font-weight:500; color:var(--t2); font-family:var(--font); border-bottom:2px solid transparent; margin-bottom:-1px; transition:.13s; display:flex; align-items:center; gap:7px; }
.help-tab svg { width:14px; height:14px; stroke:currentColor; fill:none; opacity:.7; }
.help-tab:hover { color:var(--t); }
.help-tab.active { color:var(--g); border-bottom-color:var(--g); font-weight:600; }
.help-tab.active svg { opacity:1; }
.help-panel { display:none; }
.help-panel.active { display:block; }

/* Módulos grid */
.modules-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(320px,1fr)); gap:14px; }
.module-card {
    background:var(--bg1); border:1px solid var(--bd); border-radius:var(--r2);
    overflow:hidden; transition:.15s;
}
.module-card:hover { border-color:rgba(57,169,0,.22); }
.mc-head {
    display:flex; align-items:center; gap:12px;
    padding:16px 18px; border-bottom:1px solid var(--bd2);
}
.mc-icon {
    width:38px; height:38px; border-radius:10px;
    background:var(--g-dim); display:flex; align-items:center; justify-content:center;
    flex-shrink:0;
}
.mc-icon svg { width:17px; height:17px; stroke:var(--g); fill:none; }
.mc-name { font-size:.85rem; font-weight:600; color:var(--t); letter-spacing:-.01em; }
.mc-tag  { font-size:.6rem; color:var(--t3); margin-top:2px; letter-spacing:.04em; text-transform:uppercase; }
.mc-body { padding:16px 18px; display:flex; flex-direction:column; gap:12px; }
.mc-desc { font-size:.8rem; color:var(--t2); line-height:1.65; }
.mc-steps { list-style:none; display:flex; flex-direction:column; gap:6px; }
.mc-steps li {
    display:flex; align-items:flex-start; gap:9px;
    font-size:.77rem; color:var(--t2); line-height:1.5;
}
.mc-steps li::before {
    content:counter(step);
    counter-increment:step;
    width:18px; height:18px; border-radius:50%;
    background:var(--g-dim); color:var(--g);
    font-size:.62rem; font-weight:700;
    display:flex; align-items:center; justify-content:center;
    flex-shrink:0; margin-top:1px;
}
.mc-steps { counter-reset:step; }

/* Tips grid */
.tips-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:14px; }
.tip-card {
    background:var(--bg1); border:1px solid var(--bd); border-radius:var(--r2);
    padding:18px; display:flex; flex-direction:column; gap:10px; transition:.15s;
}
.tip-card.danger { border-color:rgba(239,68,68,.15); }
.tip-card.warn   { border-color:rgba(245,158,11,.15); }
.tip-card.ok     { border-color:rgba(57,169,0,.15); }
.tip-head { display:flex; align-items:center; gap:9px; }
.tip-ico  { width:32px; height:32px; border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.tip-ico svg { width:15px; height:15px; stroke:currentColor; fill:none; }
.tip-ico.red    { background:rgba(239,68,68,.1); color:#f87171; }
.tip-ico.yellow { background:rgba(245,158,11,.1); color:#fbbf24; }
.tip-ico.green  { background:var(--g-dim); color:var(--g); }
.tip-title  { font-size:.82rem; font-weight:600; color:var(--t); }
.tip-body   { font-size:.78rem; color:var(--t2); line-height:1.65; }
.tip-code   { background:var(--bg2); border:1px solid var(--bd); border-radius:6px; padding:10px 12px; font-family:'Fira Code','Consolas',monospace; font-size:.73rem; color:var(--g); line-height:1.7; }

/* Recursos */
.recursos-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:12px; }
.recurso-card {
    background:var(--bg1); border:1px solid var(--bd); border-radius:var(--r2);
    padding:18px; display:flex; flex-direction:column; gap:10px;
    text-decoration:none; transition:.15s; cursor:pointer;
}
.recurso-card:hover { border-color:rgba(57,169,0,.25); transform:translateY(-2px); }
.recurso-icon { width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; }
.recurso-icon svg { width:20px; height:20px; stroke:currentColor; fill:none; }
.ri-pdf   { background:rgba(239,68,68,.1); color:#f87171; }
.ri-img   { background:rgba(59,130,246,.1); color:#60a5fa; }
.ri-video { background:rgba(139,92,246,.1); color:#a78bfa; }
.ri-link  { background:var(--g-dim); color:var(--g); }
.recurso-name { font-size:.8rem; font-weight:600; color:var(--t); }
.recurso-desc { font-size:.72rem; color:var(--t3); line-height:1.5; }
.recurso-badge { align-self:flex-start; }

/* Creadores */
.team-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(260px,1fr)); gap:14px; }
.team-card {
    background:var(--bg1); border:1px solid var(--bd); border-radius:var(--r2);
    padding:24px 20px; display:flex; flex-direction:column; align-items:center;
    gap:12px; text-align:center; transition:.15s;
}
.team-card:hover { border-color:rgba(57,169,0,.22); }
.team-avatar {
    width:64px; height:64px; border-radius:50%;
    background:linear-gradient(135deg,var(--bg3),var(--bg2));
    border:2px solid var(--bd);
    display:flex; align-items:center; justify-content:center;
    font-size:1.4rem; font-weight:700; color:var(--g);
    font-family:'Inter',sans-serif;
    flex-shrink:0;
}
.team-name  { font-size:.88rem; font-weight:700; color:var(--t); letter-spacing:-.01em; }
.team-role  { font-size:.68rem; color:var(--t3); letter-spacing:.06em; text-transform:uppercase; }
.team-bio   { font-size:.76rem; color:var(--t2); line-height:1.6; }
.team-links { display:flex; gap:8px; flex-wrap:wrap; justify-content:center; }
.team-link  {
    display:inline-flex; align-items:center; gap:6px;
    padding:6px 12px; border-radius:7px;
    background:rgba(255,255,255,.04); border:1px solid var(--bd);
    font-size:.72rem; font-weight:500; color:var(--t2);
    text-decoration:none; transition:.13s;
}
.team-link:hover { background:var(--g-dim); border-color:rgba(57,169,0,.2); color:var(--g); }
.team-link svg { width:13px; height:13px; stroke:currentColor; fill:none; }

/* Sección de resumen del sistema */
.sys-info-grid { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:24px; }
.info-block {
    background:var(--bg1); border:1px solid var(--bd); border-radius:var(--r2); padding:20px;
}
.info-block-title { font-size:.75rem; font-weight:600; color:var(--t3); text-transform:uppercase; letter-spacing:.08em; margin-bottom:12px; }
.info-list { display:flex; flex-direction:column; gap:8px; }
.info-row  { display:flex; gap:8px; font-size:.8rem; color:var(--t2); line-height:1.5; }
.info-row::before { content:'→'; color:var(--g); flex-shrink:0; font-weight:700; }
</style>

<!-- Topbar -->
<div class="topbar">
    <h1><?= icon('info','icon') ?> Ayuda y Documentación</h1>
    <div class="topbar-actions">
        <a href="dashboard.php" class="btn btn-ghost"><?= icon('arrow-right') ?> Ir al Sistema</a>
    
        <button id="theme-toggle" title="Cambiar tema">
        <svg class="icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
        <svg class="icon-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
    </button>
    </div>
</div>

<div class="page-body">

<!-- Tabs -->
<div class="help-tabs">
    <button class="help-tab active" data-tab="modulos">
        <?= icon('dashboard') ?> Módulos del Sistema
    </button>
    <button class="help-tab" data-tab="consejos">
        <?= icon('warning') ?> Solución de Problemas
    </button>
    <button class="help-tab" data-tab="recursos">
        <?= icon('book') ?> Recursos y Archivos
    </button>
    <button class="help-tab" data-tab="creadores">
        <?= icon('users') ?> Creadores
    </button>
</div>

<!-- ══════════════════════════════════════════════
     TAB 1: MÓDULOS
     ══════════════════════════════════════════════ -->
<div class="help-panel active" id="tab-modulos">

    <div class="sys-info-grid">
        <div class="info-block">
            <div class="info-block-title">¿Qué es SIGAF?</div>
            <div class="info-list">
                <div class="info-row">Sistema web de programación de instructores del CBC Valledupar.</div>
                <div class="info-row">Gestiona asignaciones instructor → ficha → ambiente → jornada.</div>
                <div class="info-row">Genera reportes, gráficos y PDF del horario individual.</div>
                <div class="info-row">Base de datos SQLite — sin configuración adicional.</div>
                <div class="info-row">Acceso local desde el navegador del servidor o PC de la red.</div>
            </div>
        </div>
        <div class="info-block">
            <div class="info-block-title">Flujo de trabajo recomendado</div>
            <div class="info-list">
                <div class="info-row">Primero: registrar instructores, fichas y ambientes en <strong>Colecciones</strong>.</div>
                <div class="info-row">Segundo: crear categorías temáticas en <strong>Categorías</strong>.</div>
                <div class="info-row">Tercero: usar <strong>Registro</strong> para asignar cada sesión.</div>
                <div class="info-row">Cuarto: revisar la distribución en <strong>Matriz Académica</strong>.</div>
                <div class="info-row">Quinto: generar y compartir <strong>Consultar Horario</strong> a cada instructor.</div>
            </div>
        </div>
    </div>

    <div class="section-header">
        <div class="section-title">Descripción de cada módulo</div>
    </div>

    <div class="modules-grid">

        <div class="module-card">
            <div class="mc-head">
                <div class="mc-icon"><?= icon('dashboard') ?></div>
                <div><div class="mc-name">Dashboard</div><div class="mc-tag">Vista general</div></div>
            </div>
            <div class="mc-body">
                <p class="mc-desc">Panel de control principal. Muestra en tiempo real el resumen del sistema: cantidad de instructores, fichas, ambientes, asignaciones y horas programadas. Incluye ranking de instructores por carga, distribución por día y actividad reciente.</p>
                <ul class="mc-steps">
                    <li>Al abrir el sistema, el dashboard es la primera pantalla.</li>
                    <li>Los contadores se animan automáticamente al cargar.</li>
                    <li>El ranking se actualiza cada vez que se agrega una asignación.</li>
                    <li>Desde los accesos rápidos puedes navegar a cualquier módulo.</li>
                </ul>
            </div>
        </div>

        <div class="module-card">
            <div class="mc-head">
                <div class="mc-icon"><?= icon('register') ?></div>
                <div><div class="mc-name">Asignación</div><div class="mc-tag">Asignaciones</div></div>
            </div>
            <div class="mc-body">
                <p class="mc-desc">Módulo central del sistema. Aquí se crean, editan y eliminan las asignaciones de instructor a ficha. Cada asignación vincula un instructor, una ficha, un día de la semana, una jornada (mañana/tarde), un ambiente y las horas de la sesión.</p>
                <ul class="mc-steps">
                    <li>Clic en <strong>Nueva Asignación</strong> para abrir el formulario.</li>
                    <li>Escribe el nombre del instructor — el sistema sugiere automáticamente.</li>
                    <li>Si el instructor tiene categorías, las fichas y ambientes se filtran solos.</li>
                    <li>Selecciona ficha, día, jornada, ambiente y horas.</li>
                    <li>Guarda — aparece en la tabla al instante.</li>
                    <li>Usa el ícono de lápiz para editar, la papelera para borrar.</li>
                </ul>
            </div>
        </div>

        <div class="module-card">
            <div class="mc-head">
                <div class="mc-icon"><?= icon('report') ?></div>
                <div><div class="mc-name">Horas</div><div class="mc-tag">Análisis y gráficos</div></div>
            </div>
            <div class="mc-body">
                <p class="mc-desc">Genera gráficos visuales de la distribución de sesiones por instructor y por ambiente. Permite filtrar por trimestre. Muestra tablas con rankings de horas y porcentaje de ocupación de ambientes.</p>
                <ul class="mc-steps">
                    <li>Selecciona el trimestre en el selector superior.</li>
                    <li>Los gráficos se actualizan automáticamente.</li>
                    <li>Desplázate hacia abajo para ver las tablas detalladas.</li>
                    <li>Usa el botón de impresión del navegador para exportar.</li>
                </ul>
            </div>
        </div>

        <div class="module-card">
            <div class="mc-head">
                <div class="mc-icon"><?= icon('calendar') ?></div>
                <div><div class="mc-name">Matriz Académica</div><div class="mc-tag">Semanas efectivas</div></div>
            </div>
            <div class="mc-body">
                <p class="mc-desc">Vista consolidada de las semanas efectivas por trimestre y mes. Permite ver la carga de horas por instructor en tabla dinámica, filtrando por trimestre e instructor. Esencial para la planificación académica semestral.</p>
                <ul class="mc-steps">
                    <li>Tab 1: Semanas efectivas por mes y trimestre.</li>
                    <li>Tab 2: Horas por instructor — selecciona trimestre y filtra.</li>
                    <li>Tab 3: Resumen anual con colores por carga.</li>
                    <li>Los colores indican: verde = óptimo, naranja = bajo, gris = sin carga.</li>
                </ul>
            </div>
        </div>

        <div class="module-card">
            <div class="mc-head">
                <div class="mc-icon"><?= icon('search') ?></div>
                <div><div class="mc-name">Consultar Horario</div><div class="mc-tag">Horario individual</div></div>
            </div>
            <div class="mc-body">
                <p class="mc-desc">Permite consultar el horario completo de un instructor específico y descargarlo o imprimirlo como PDF. Útil para entregar a cada instructor su programación semanal por trimestre.</p>
                <ul class="mc-steps">
                    <li>Escribe el nombre del instructor en el buscador.</li>
                    <li>Selecciona el trimestre a consultar.</li>
                    <li>El horario aparece en formato de tabla por días y jornadas.</li>
                    <li>Clic en <strong>Imprimir / Guardar PDF</strong> — usa el diálogo del navegador.</li>
                </ul>
            </div>
        </div>

        <div class="module-card">
            <div class="mc-head">
                <div class="mc-icon"><?= icon('book') ?></div>
                <div><div class="mc-name">Biblioteca RAPs</div><div class="mc-tag">Resultados de Aprendizaje</div></div>
            </div>
            <div class="mc-body">
                <p class="mc-desc">Repositorio de Resultados de Aprendizaje (RAPs) organizados por programa de formación. Sirve como referencia para que coordinadores e instructores conozcan los RAPs asociados a cada ficha.</p>
                <ul class="mc-steps">
                    <li>Busca por programa, código o palabra clave.</li>
                    <li>Expande cada programa para ver sus RAPs.</li>
                    <li>Los RAPs se pueden editar desde esta vista.</li>
                </ul>
            </div>
        </div>

        <div class="module-card">
            <div class="mc-head">
                <div class="mc-icon"><?= icon('settings') ?></div>
                <div><div class="mc-name">Configuración</div><div class="mc-tag">Datos maestros</div></div>
            </div>
            <div class="mc-body">
                <p class="mc-desc">Gestiona las tres colecciones principales del sistema: instructores, fichas de formación y ambientes. Aquí se agregan, editan y eliminan los registros base que se usan en el Registro de asignaciones.</p>
                <ul class="mc-steps">
                    <li>Tres pestañas: Instructores · Fichas · Ambientes.</li>
                    <li>Agrega nuevos registros con el botón <strong>+</strong>.</li>
                    <li>Edita con el ícono de lápiz, elimina con la papelera.</li>
                    <li>Si eliminas un instructor con asignaciones, estas también se eliminan.</li>
                </ul>
            </div>
        </div>

        <div class="module-card">
            <div class="mc-head">
                <div class="mc-icon"><?= icon('folder') ?></div>
                <div><div class="mc-name">Categorías</div><div class="mc-tag">Filtros inteligentes</div></div>
            </div>
            <div class="mc-body">
                <p class="mc-desc">Sistema de categorización que permite agrupar instructores, fichas y ambientes por área de conocimiento (Tecnología, Agropecuario, Comercio, etc.). Al asignar categorías, el módulo de Registro filtra automáticamente solo las fichas y ambientes compatibles con cada instructor.</p>
                <ul class="mc-steps">
                    <li>Crea una categoría con nombre y color representativo.</li>
                    <li>Haz clic en <strong>Asignar</strong> para vincular instructores, fichas y ambientes.</li>
                    <li>En Registro, al escribir un instructor, el filtro actúa automáticamente.</li>
                    <li>Si un instructor no tiene categoría, se muestran todas las opciones.</li>
                </ul>
            </div>
        </div>

        <div class="module-card">
            <div class="mc-head">
                <div class="mc-icon"><?= icon('backup') ?></div>
                <div><div class="mc-name">Respaldo</div><div class="mc-tag">Backup y restauración</div></div>
            </div>
            <div class="mc-body">
                <p class="mc-desc">Herramienta crítica de seguridad. Permite exportar todos los datos del sistema en formato JSON o SQL, y restaurar desde un archivo previo. También incluye la opción de backup automático programado.</p>
                <ul class="mc-steps">
                    <li>Exporta JSON — ideal para migrar a otro servidor.</li>
                    <li>Exporta SQL — crea un dump completo de la base de datos.</li>
                    <li>Haz backup <strong>antes de cualquier cambio masivo</strong>.</li>
                    <li>Para restaurar, usa el botón Importar y selecciona el archivo JSON.</li>
                </ul>
            </div>
        </div>

    </div>
</div>

<!-- ══════════════════════════════════════════════
     TAB 2: SOLUCIÓN DE PROBLEMAS
     ══════════════════════════════════════════════ -->
<div class="help-panel" id="tab-consejos">

    <div class="alert alert-info" style="margin-bottom:20px;">
        <?= icon('info') ?> <span>Antes de entrar en pánico: el 90% de los problemas se resuelven con un backup reciente y reiniciar el servidor. Haz backup <strong>todos los viernes</strong>.</span>
    </div>

    <div class="tips-grid">

        <div class="tip-card danger">
            <div class="tip-head">
                <div class="tip-ico red"><?= icon('x-circle') ?></div>
                <div class="tip-title">La página muestra "Error de Base de Datos"</div>
            </div>
            <p class="tip-body">El archivo <code>sena.db</code> puede estar corrupto, bloqueado o sin permisos de escritura.</p>
            <div class="tip-code">1. Verificar que la carpeta /database/ existe<br>2. Verificar permisos: chmod 775 database/<br>3. Verificar permisos del archivo: chmod 664 database/sena.db<br>4. Si está corrupto: restaurar desde backup JSON</div>
        </div>

        <div class="tip-card danger">
            <div class="tip-head">
                <div class="tip-ico red"><?= icon('warning') ?></div>
                <div class="tip-title">Las asignaciones no se guardan</div>
            </div>
            <p class="tip-body">Puede ser un problema de permisos del servidor web o que PHP no tiene extensión SQLite3 activa.</p>
            <div class="tip-code">En php.ini verificar:<br>extension=pdo_sqlite<br>extension=sqlite3<br><br>Reiniciar Apache/Nginx después de cambiar.</div>
        </div>

        <div class="tip-card danger">
            <div class="tip-head">
                <div class="tip-ico red"><?= icon('x-circle') ?></div>
                <div class="tip-title">El PDF no genera o sale en blanco</div>
            </div>
            <p class="tip-body">La consulta PDF usa la función de impresión del navegador. Si sale en blanco, probablemente el navegador está bloqueando el popup o no tiene datos ese instructor/trimestre.</p>
            <div class="tip-code">1. Verificar que el instructor tiene asignaciones<br>2. Verificar que el trimestre seleccionado es correcto<br>3. En Chrome: Configuración → Privacidad → Popups<br>4. Permitir popups para este sitio</div>
        </div>

        <div class="tip-card warn">
            <div class="tip-head">
                <div class="tip-ico yellow"><?= icon('warning') ?></div>
                <div class="tip-title">Los gráficos no aparecen en Reportes</div>
            </div>
            <p class="tip-body">Chart.js se carga desde CDN. Si no hay internet, los gráficos no renderizarán. También puede ser que no hay datos en ese trimestre.</p>
            <div class="tip-code">Solución offline:<br>Descarga chart.umd.min.js<br>Guárdalo en /assets/js/<br>Cambia el script en _layout_top.php<br>a la ruta local del archivo.</div>
        </div>

        <div class="tip-card warn">
            <div class="tip-head">
                <div class="tip-ico yellow"><?= icon('warning') ?></div>
                <div class="tip-title">El filtro de categorías no funciona en Registro</div>
            </div>
            <p class="tip-body">El auto-filtro depende de que el instructor tenga categorías asignadas. Si no hay categorías, se muestran todas las opciones (comportamiento normal).</p>
            <div class="tip-code">Pasos para verificar:<br>1. Ir a Categorías<br>2. Confirmar que hay categorías creadas<br>3. Confirmar que el instructor está asignado<br>4. Confirmar que fichas y ambientes están en esa categoría</div>
        </div>

        <div class="tip-card warn">
            <div class="tip-head">
                <div class="tip-ico yellow"><?= icon('clock') ?></div>
                <div class="tip-title">El sistema está muy lento</div>
            </div>
            <p class="tip-body">Con muchos datos (cientos de asignaciones) SQLite puede tardar. También puede ser el servidor o el navegador.</p>
            <div class="tip-code">Optimizaciones:<br>1. Usar Google Chrome (más rápido para web apps)<br>2. Vaciar caché: Ctrl+Shift+Delete<br>3. Reiniciar Apache: sudo service apache2 restart<br>4. Si hay +500 registros: archivar trimestres anteriores</div>
        </div>

        <div class="tip-card ok">
            <div class="tip-head">
                <div class="tip-ico green"><?= icon('check-circle') ?></div>
                <div class="tip-title">Cómo hacer un backup correcto</div>
            </div>
            <p class="tip-body">El backup protege todos los datos. Hazlo regularmente, especialmente antes de grandes cambios o al finalizar cada trimestre.</p>
            <div class="tip-code">1. Ir a módulo Respaldo<br>2. Clic en "Exportar JSON" — guarda en pc local<br>3. Renombra: backup_YYYY-MM-DD.json<br>4. Guarda en Drive o USB también<br>5. Para restaurar: Importar → selecciona el JSON</div>
        </div>

        <div class="tip-card ok">
            <div class="tip-head">
                <div class="tip-ico green"><?= icon('check-circle') ?></div>
                <div class="tip-title">Reinstalar el sistema desde cero</div>
            </div>
            <p class="tip-body">Si todo falla y necesitas reinstalar, el proceso es simple. Los datos se restauran desde el backup JSON.</p>
            <div class="tip-code">1. Hacer backup del sena.db actual (si responde)<br>2. Borrar la carpeta del sistema<br>3. Subir el ZIP del sistema nuevamente<br>4. Abrir en el navegador — auto-migra<br>5. Ir a Respaldo → Importar backup JSON<br>6. ¡Listo! Todos los datos restaurados</div>
        </div>

        <div class="tip-card ok">
            <div class="tip-head">
                <div class="tip-ico green"><?= icon('info') ?></div>
                <div class="tip-title">Buenas prácticas de uso diario</div>
            </div>
            <p class="tip-body">Seguir estas prácticas evita el 95% de los problemas.</p>
            <div class="tip-code">✓ Backup cada viernes antes de salir<br>✓ No eliminar instructores con asignaciones activas<br>✓ Verificar trimestre antes de registrar<br>✓ Usar nombres consistentes (sin abreviaciones distintas)<br>✓ No abrir el mismo formulario en dos pestañas<br>✓ Cerrar el sistema correctamente (no forzar el cierre)</div>
        </div>

    </div>
</div>

<!-- ══════════════════════════════════════════════
     TAB 3: RECURSOS
     ══════════════════════════════════════════════ -->
<div class="help-panel" id="tab-recursos">

    <div class="alert alert-info" style="margin-bottom:20px;">
        <?= icon('info') ?> <span>Agrega aquí los archivos de tu institución: manuales, formatos, resoluciones, imágenes del centro, etc. Edita este archivo PHP para personalizar los recursos.</span>
    </div>

    <div class="section-header" style="margin-bottom:14px;">
        <div class="section-title">Documentos y manuales</div>
    </div>
    <div class="recursos-grid" style="margin-bottom:28px;">

        <div class="recurso-card">
            <div class="recurso-icon ri-pdf"><?= icon('book') ?></div>
            <div class="recurso-name">Manual de Usuario</div>
            <p class="recurso-desc">Guía completa de uso del sistema. Procedimientos paso a paso para cada módulo.</p>
            <span class="badge badge-red recurso-badge">PDF</span>
        </div>

        <div class="recurso-card">
            <div class="recurso-icon ri-pdf"><?= icon('register') ?></div>
            <div class="recurso-name">Formato de Programación</div>
            <p class="recurso-desc">Formato oficial SENA para registro de programación de instructores por trimestre.</p>
            <span class="badge badge-red recurso-badge">PDF</span>
        </div>

        <div class="recurso-card">
            <div class="recurso-icon ri-img"><?= icon('calendar') ?></div>
            <div class="recurso-name">Calendario Académico 2026</div>
            <p class="recurso-desc">Semanas efectivas, festivos y periodos no lectivos del año en curso.</p>
            <span class="badge badge-blue recurso-badge">Imagen</span>
        </div>

        <div class="recurso-card">
            <div class="recurso-icon ri-link"><?= icon('graduation') ?></div>
            <div class="recurso-name">Estructura de Programas</div>
            <p class="recurso-desc">Listado de programas de formación CBC con sus respectivas fichas activas.</p>
            <span class="badge badge-gray recurso-badge">Interno</span>
        </div>

        <div class="recurso-card">
            <div class="recurso-icon ri-pdf"><?= icon('backup') ?></div>
            <div class="recurso-name">Política de Respaldo</div>
            <p class="recurso-desc">Procedimiento institucional para copias de seguridad y recuperación ante desastres.</p>
            <span class="badge badge-red recurso-badge">PDF</span>
        </div>

        <div class="recurso-card">
            <div class="recurso-icon ri-img"><?= icon('building') ?></div>
            <div class="recurso-name">Plano de Ambientes</div>
            <p class="recurso-desc">Mapa del centro de formación con ubicación de cada ambiente y laboratorio.</p>
            <span class="badge badge-blue recurso-badge">Imagen</span>
        </div>

    </div>

    <div class="section-header" style="margin-bottom:14px;">
        <div class="section-title">Información técnica del sistema</div>
    </div>
    <div class="modules-grid">
        <div class="module-card">
            <div class="mc-head">
                <div class="mc-icon"><?= icon('database') ?></div>
                <div><div class="mc-name">Base de Datos</div><div class="mc-tag">SQLite 3</div></div>
            </div>
            <div class="mc-body">
                <p class="mc-desc">El sistema usa SQLite — una base de datos de un solo archivo. No requiere instalación de MySQL ni configuración de servidor de base de datos.</p>
                <ul class="mc-steps">
                    <li>Archivo: <code>database/sena.db</code></li>
                    <li>Se crea automáticamente al primer acceso.</li>
                    <li>Tamaño típico: 1-5 MB con datos de un año.</li>
                    <li>Backup: copiar el archivo <code>sena.db</code> es suficiente.</li>
                </ul>
            </div>
        </div>
        <div class="module-card">
            <div class="mc-head">
                <div class="mc-icon"><?= icon('settings') ?></div>
                <div><div class="mc-name">Requisitos del Servidor</div><div class="mc-tag">PHP + Apache</div></div>
            </div>
            <div class="mc-body">
                <p class="mc-desc">SIGAF funciona sobre PHP con extensión SQLite3 habilitada. Compatible con XAMPP, WAMP, Laragon o cualquier servidor Apache/Nginx con PHP 8+.</p>
                <ul class="mc-steps">
                    <li>PHP 8.0 o superior.</li>
                    <li>Extensiones: <code>pdo_sqlite</code>, <code>sqlite3</code>.</li>
                    <li>Módulos Apache: <code>mod_rewrite</code>.</li>
                    <li>Carpeta <code>database/</code> con permisos de escritura.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════
     TAB 4: CREADORES
     ══════════════════════════════════════════════ -->
<div class="help-panel" id="tab-creadores">

    <div style="text-align:center;padding:12px 0 32px;">
        <div style="font-size:1.6rem;font-weight:700;color:var(--t);letter-spacing:-.02em;margin-bottom:6px;">
            Equipo de Desarrollo
        </div>
        <div style="font-size:.8rem;color:var(--t3);">
            SIGAF · v2.0 · Centro de Formación Profesional Multisectorial · Valledupar
        </div>
    </div>

    <div class="team-grid">

        <div class="team-card">
            <div class="team-avatar">CF</div>
            <div>
                <div class="team-name">Coordinación de Formación</div>
                <div class="team-role">Dirección del Proyecto</div>
            </div>
            <p class="team-bio">Área responsable de la gestión académica y programación de instructores del CBC Valledupar. Define los requerimientos y valida el funcionamiento del sistema.</p>
            <div class="team-links">
                <a href="mailto:coordinacion@sena.edu.co" class="team-link">
                    <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    Correo
                </a>
                <a href="tel:+5760000000" class="team-link">
                    <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.38 2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.56a16 16 0 0 0 6 6l.92-.92a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 16l.29.92z"/></svg>
                    Teléfono
                </a>
            </div>
        </div>

        <div class="team-card">
            <div class="team-avatar">SI</div>
            <div>
                <div class="team-name">Área de Sistemas</div>
                <div class="team-role">Desarrollo e Implementación</div>
            </div>
            <p class="team-bio">Equipo técnico responsable del desarrollo, mantenimiento y soporte del sistema SIGAF. Atiende solicitudes de mejoras, errores y actualizaciones.</p>
            <div class="team-links">
                <a href="mailto:sistemas@sena.edu.co" class="team-link">
                    <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    Correo
                </a>
                <a href="#" class="team-link">
                    <svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                    Soporte
                </a>
            </div>
        </div>

        <div class="team-card">
            <div class="team-avatar">CF</div>
            <div>
                <div class="team-name">CBC Valledupar</div>
                <div class="team-role">Centro de Formación</div>
            </div>
            <p class="team-bio">Centro de Formación Profesional Multisectorial de Valledupar. SENA Regional Cesar. Sistema desarrollado para optimizar la gestión académica interna del centro.</p>
            <div class="team-links">
                <a href="https://www.sena.edu.co" target="_blank" class="team-link">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    sena.edu.co
                </a>
                <a href="https://maps.google.com" target="_blank" class="team-link">
                    <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    Ubicación
                </a>
            </div>
        </div>

    </div>

    <!-- Versión y créditos -->
    <div style="margin-top:32px;">
        <div class="card">
            <div class="card-header">
                <div class="card-header-left">
                    <?= icon('info') ?>
                    <div class="card-title">Información del Sistema</div>
                </div>
            </div>
            <div class="card-body">
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;">
                    <?php
                    try { $db2=getDB(); $sv=$db2->query("SELECT sqlite_version()")->fetchColumn(); } catch(Throwable $e){$sv='N/A';}
                    $infos=[
                        ['Versión','v2.0'],['Motor','SQLite '.$sv],
                        ['Plataforma','PHP '.PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION],
                        ['Centro','CBC Valledupar'],['Año',date('Y')],['Licencia','Uso Institucional'],
                    ];
                    foreach($infos as [$k,$v]):?>
                    <div style="display:flex;flex-direction:column;gap:3px;">
                        <span style="font-size:.6rem;color:var(--t3);text-transform:uppercase;letter-spacing:.08em;"><?=$k?></span>
                        <span style="font-size:.85rem;font-weight:600;color:var(--t);"><?=htmlspecialchars($v)?></span>
                    </div>
                    <?php endforeach;?>
                </div>
            </div>
        </div>
    </div>

</div><!-- /tab-creadores -->

</div><!-- /page-body -->

<script>
// Tabs
document.querySelectorAll('.help-tab').forEach(btn => {
    btn.addEventListener('click', () => {
        const id = btn.dataset.tab;
        document.querySelectorAll('.help-tab').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.help-panel').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        const panel = document.getElementById('tab-' + id);
        if (panel) panel.classList.add('active');
    });
});
</script>

<?php include '_layout_bot.php'; ?>
