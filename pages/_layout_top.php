<?php
require_once '../config/icons.php';
$pageTitle  = $pageTitle  ?? 'SIGAF';
$pageScript = $pageScript ?? '';
$activePage = basename($_SERVER['PHP_SELF'], '.php');

function navLink(string $href, string $icon, string $label, string $active): string {
    $page = basename($href, '.php');
    $cls  = $page === $active ? ' class="active"' : '';
    return "<a href=\"{$href}\"{$cls}>" . icon($icon,'icon icon-nav') . "<span>{$label}</span></a>";
}

// Detectar logo
$logoExts2=['png','svg','jpg','jpeg','webp'];
$logoFound2=false; $logoSrc2='';
foreach($logoExts2 as $ext2){
    if(file_exists(__DIR__."/../assets/img/logo.$ext2")){
        $logoSrc2="../assets/img/logo.$ext2";
        $logoFound2=true; break;
    }
}
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?> · SIGAF</title>
<link rel="stylesheet" href="../assets/css/splash.css">
<link rel="stylesheet" href="../assets/css/main.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js" defer></script>
<script>
/* Aplicar tema guardado ANTES de pintar — evita flash */
(function(){
    const t = localStorage.getItem('sigaf_theme') || 'dark';
    document.documentElement.setAttribute('data-theme', t);
})();
</script>
</head>
<body>

<!-- ── SPLASH (una sola vez por sesión) ──────── -->
<div id="splash">
    <canvas id="splash-canvas"></canvas>
    <div class="splash-vignette"></div>
    <div class="splash-inner">
        <div class="splash-rings">
            <div class="ring ring-1"></div>
            <div class="ring ring-2"></div>
            <div class="ring ring-3"></div>
            <div class="splash-logo-wrap">
                <?php if($logoFound2): ?>
                <img src="<?= htmlspecialchars($logoSrc2) ?>" alt="SIGAF" class="splash-logo-img">
                <?php else: ?>
                <div class="splash-logo-fallback">S</div>
                <?php endif; ?>
            </div>
        </div>
        <div class="splash-name">SIGAF</div>
        <div class="splash-line"></div>
        <div class="splash-subtitle">Sistema Integral de Gestión Académica y de Formación</div>
        <div class="splash-bar-wrap">
            <div class="splash-bar-track">
                <div class="splash-bar-fill" id="splash-bar-fill"></div>
            </div>
            <div class="splash-bar-labels">
                <span class="splash-bar-text" id="splash-bar-text">Iniciando...</span>
                <span class="splash-bar-pct"  id="splash-bar-pct">0%</span>
            </div>
        </div>
    </div>
    <div class="splash-footer">CFPM Valledupar &nbsp;·&nbsp; v2.0 &nbsp;·&nbsp; <?= date('Y') ?></div>
</div>
<script src="../assets/js/splash.js"></script>
<!-- ── /SPLASH ───────────────────────────────── -->

<div id="toast"></div>

<div class="app-wrapper">

<aside class="sidebar">
    <div class="sidebar-brand">
        <?php if($logoFound2): ?>
        <img src="<?= htmlspecialchars($logoSrc2) ?>" alt="SIGAF" class="sidebar-brand-logo">
        <?php else: ?>
        <div class="sidebar-brand-icon">S</div>
        <?php endif; ?>
        <div class="sidebar-brand-text">
            <div class="sidebar-brand-name">SIGAF</div>
            <div class="sidebar-brand-sub">Gestión Académica</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-group">
            <span class="nav-section">Principal</span>
            <?= navLink('dashboard.php',   'dashboard',  'Dashboard',          $activePage) ?>
            <?= navLink('registro.php',    'register',   'Asignación',         $activePage) ?>
        </div>
        <div class="nav-group">
            <span class="nav-section">Análisis</span>
            <?= navLink('reportes.php',    'report',     'Horas',              $activePage) ?>
            <?= navLink('matriz.php',      'calendar',   'Matriz Académica',   $activePage) ?>
            <?= navLink('consulta.php',    'search',     'Consultar Horario',  $activePage) ?>
        </div>
        <div class="nav-group">
            <span class="nav-section">Gestión</span>
            <?= navLink('biblioteca.php',  'book',       'Biblioteca RAPs',    $activePage) ?>
            <?= navLink('colecciones.php', 'settings',   'Configuración',      $activePage) ?>
            <?= navLink('categorias.php',  'folder',     'Categorías',         $activePage) ?>
            <?= navLink('backup.php',      'backup',     'Respaldo',           $activePage) ?>
        </div>
        <div class="nav-group">
            <span class="nav-section">Soporte</span>
            <?= navLink('ayuda.php',       'info',       'Ayuda',              $activePage) ?>
        </div>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-status">
            <span class="status-dot"></span>
            <span class="status-text">Sistema activo</span>
        </div>
        <div class="sidebar-version">v2.0 · <?= date('Y') ?></div>
    </div>
</aside>

<div class="main-content">
