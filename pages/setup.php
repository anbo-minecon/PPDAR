<?php
// pages/setup.php — Diagnóstico y setup del sistema SIGAF SQLite
$checks = [];

// 1. PHP Version
$phpOk = version_compare(PHP_VERSION, '8.0', '>=');
$checks[] = [
    'label'  => 'PHP versión',
    'valor'  => PHP_VERSION,
    'ok'     => $phpOk,
    'fix'    => 'Actualiza PHP a 8.0 o superior',
];

// 2. Extensión PDO SQLite
$pdoOk = extension_loaded('pdo_sqlite');
$checks[] = [
    'label'  => 'Extensión pdo_sqlite',
    'valor'  => $pdoOk ? 'Habilitada' : 'NO disponible',
    'ok'     => $pdoOk,
    'fix'    => 'En php.ini descomenta: extension=pdo_sqlite  (luego reinicia Apache/PHP)',
];

// 3. Extensión SQLite3
$sq3Ok = extension_loaded('sqlite3');
$checks[] = [
    'label'  => 'Extensión sqlite3',
    'valor'  => $sq3Ok ? 'Habilitada' : 'No disponible (pdo_sqlite es suficiente)',
    'ok'     => $sq3Ok,
    'fix'    => 'Opcional: extension=sqlite3 en php.ini',
];

// 4. Directorio /database
$dbDir = __DIR__ . '/../database';
$dirOk = is_dir($dbDir) && is_writable($dbDir);
$checks[] = [
    'label'  => 'Directorio /database (escritura)',
    'valor'  => is_dir($dbDir) ? (is_writable($dbDir) ? 'Existe y con escritura ✓' : 'Existe pero SIN escritura') : 'No existe',
    'ok'     => $dirOk,
    'fix'    => 'Ejecuta: mkdir database && chmod 755 database  (en la raíz del proyecto)',
];

// 5. Archivo de esquema SQL
$sqlFile = __DIR__ . '/../sql/programacion_sena_sqlite.sql';
$sqlOk   = file_exists($sqlFile);
$checks[] = [
    'label'  => 'Esquema SQL SQLite',
    'valor'  => $sqlOk ? 'sql/programacion_sena_sqlite.sql ✓' : 'No encontrado',
    'ok'     => $sqlOk,
    'fix'    => 'Asegúrate de copiar el archivo sql/programacion_sena_sqlite.sql',
];

// 6. Archivo .db
$dbFile = $dbDir . '/sena.db';
$dbExists = file_exists($dbFile);
$checks[] = [
    'label'  => 'Base de datos sena.db',
    'valor'  => $dbExists ? 'Creada (' . number_format(filesize($dbFile) / 1024, 1) . ' KB)' : 'Pendiente de crear',
    'ok'     => $dbExists,
    'fix'    => 'Se crea automáticamente al abrir index.php por primera vez',
];

// 7. Intentar crear/abrir la BD
$dbError = null;
$dbStats = null;
if ($pdoOk && $dirOk && $sqlOk) {
    try {
        require_once '../config/database.php';
        $db = getDB();
        $dbStats = [
            'instructores' => $db->query("SELECT COUNT(*) FROM instructores")->fetchColumn(),
            'fichas'       => $db->query("SELECT COUNT(*) FROM fichas")->fetchColumn(),
            'ambientes'    => $db->query("SELECT COUNT(*) FROM ambientes")->fetchColumn(),
            'asignaciones' => $db->query("SELECT COUNT(*) FROM asignaciones")->fetchColumn(),
        ];
        $checks[] = ['label'=>'Conexión a BD','valor'=>'OK','ok'=>true,'fix'=>''];
    } catch (Throwable $e) {
        $dbError = $e->getMessage();
        $checks[] = ['label'=>'Conexión a BD','valor'=>$dbError,'ok'=>false,'fix'=>'Revisa permisos del directorio /database'];
    }
}

$allOk = array_reduce($checks, fn($c, $ch) => $c && $ch['ok'], true);

require_once 'config/icons.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup — SIGAF</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <style>
        body { background: #f5f7fa; }
        .setup-wrapper { max-width: 760px; margin: 40px auto; padding: 0 20px; }
        .setup-header { text-align:center; margin-bottom:32px; }
        .setup-header h1 { color: var(--sena-blue); font-size:2rem; margin-bottom:6px; }
        .setup-header p { color:#666; }
        .check-row { display:flex; align-items:flex-start; gap:14px; padding:14px 16px;
                     border-radius:8px; margin-bottom:10px; background:white;
                     box-shadow:0 1px 4px rgba(0,0,0,.07); }
        .check-icon { font-size:1.3rem; flex-shrink:0; margin-top:2px; }
        .check-icon.ok  { color: #39A900; }
        .check-icon.err { color: #e53935; }
        .check-info { flex:1; }
        .check-label { font-weight:700; color:#333; font-size:.9rem; }
        .check-valor { font-size:.82rem; color:#555; margin:3px 0; }
        .check-fix   { font-size:.79rem; color:#e53935; background:#fff3f3;
                       padding:4px 8px; border-radius:4px; margin-top:5px; display:inline-block; }
        .all-ok { background:#e8f5e9; border:1px solid #a5d6a7; border-radius:10px;
                  padding:24px; text-align:center; margin:24px 0; }
        .all-ok h2 { color:#39A900; margin-bottom:8px; }
        .stat-row { display:flex; gap:12px; flex-wrap:wrap; margin-top:16px; }
        .stat-mini { flex:1; min-width:100px; background:white; border-radius:8px;
                     padding:12px; text-align:center; }
        .stat-mini .n { font-size:1.6rem; font-weight:700; color:var(--sena-blue); }
        .stat-mini .l { font-size:.75rem; color:#888; }
        .btn-go { display:inline-block; margin-top:20px; padding:12px 32px;
                  background:var(--g); color:white; border-radius:8px;
                  text-decoration:none; font-weight:700; font-size:1rem; }
        code { background:#f0f0f0; padding:2px 6px; border-radius:4px; font-size:.8rem; }
        .section-title { font-weight:700; color:#888; font-size:.75rem; text-transform:uppercase;
                         letter-spacing:.08em; margin:20px 0 8px; }
    </style>
</head>
<body>
<div class="setup-wrapper">
    <div class="setup-header">
        <?php require_once '../config/icons.php'; ?>
        <?= icon('graduation','icon icon-xl') ?>
        <h1>SIGAF</h1>
        <p>Diagnóstico del sistema &mdash; SQLite</p>
    </div>

    <div class="section-title">Verificación del entorno</div>

    <?php foreach ($checks as $ch): ?>
    <div class="check-row">
        <div class="check-icon <?= $ch['ok'] ? 'ok' : 'err' ?>">
            <?= $ch['ok'] ? icon('check-circle','icon icon-md') : icon('x-circle','icon icon-md') ?>
        </div>
        <div class="check-info">
            <div class="check-label"><?= htmlspecialchars($ch['label']) ?></div>
            <div class="check-valor"><?= htmlspecialchars($ch['valor']) ?></div>
            <?php if (!$ch['ok'] && $ch['fix']): ?>
            <div class="check-fix"><?= icon('info','icon icon-sm') ?> <?= htmlspecialchars($ch['fix']) ?></div>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>

    <?php if ($allOk && $dbStats): ?>
    <div class="all-ok">
        <?= icon('check-circle','icon icon-lg') ?>
        <h2>Sistema listo</h2>
        <p>La base de datos SQLite está operativa con los datos iniciales cargados.</p>
        <div class="stat-row">
            <div class="stat-mini"><div class="n"><?= $dbStats['instructores'] ?></div><div class="l">Instructores</div></div>
            <div class="stat-mini"><div class="n"><?= $dbStats['fichas'] ?></div><div class="l">Fichas</div></div>
            <div class="stat-mini"><div class="n"><?= $dbStats['ambientes'] ?></div><div class="l">Ambientes</div></div>
            <div class="stat-mini"><div class="n"><?= $dbStats['asignaciones'] ?></div><div class="l">Asignaciones</div></div>
        </div>
        <a href="dashboard.php" class="btn-go"><?= icon('dashboard') ?> Ir al Dashboard</a>
    </div>
    <?php elseif (!$allOk): ?>
    <div class="alert alert-warning" style="margin-top:24px;">
        <?= icon('warning') ?> <strong>Corrige los errores marcados en rojo</strong> antes de usar el sistema.
        Luego recarga esta página para verificar.
    </div>

    <div class="section-title" style="margin-top:24px;">Guía de instalación rápida</div>
    <div class="card" style="margin-top:0;">
        <ol style="line-height:2.2; color:#555; font-size:.875rem; padding-left:20px;">
            <li>Copia la carpeta <code>sena-pro/</code> dentro de <code>htdocs/</code> (XAMPP) o <code>/var/www/html/</code></li>
            <li>Verifica que PHP 8.0+ esté activo y tenga <code>extension=pdo_sqlite</code> habilitada</li>
            <li>El directorio <code>sena-pro/database/</code> debe tener permisos de escritura</li>
            <li>Abre <code>http://localhost/sena-pro/</code> — la BD se crea automáticamente</li>
            <li>Regresa a esta página: <code>http://localhost/sena-pro/pages/setup.php</code></li>
        </ol>
    </div>
    <?php endif; ?>

    <div class="section-title">Información del entorno</div>
    <div class="card" style="margin-top:0; font-size:.8rem; color:#666;">
        <table style="width:100%;">
            <tr><td style="padding:4px 0; font-weight:600;">PHP</td><td><?= PHP_VERSION ?></td></tr>
            <tr><td style="padding:4px 0; font-weight:600;">SQLite</td><td><?= class_exists('SQLite3') ? SQLite3::version()['versionString'] : (extension_loaded('pdo_sqlite') ? 'PDO SQLite disponible' : 'No disponible') ?></td></tr>
            <tr><td style="padding:4px 0; font-weight:600;">Ruta BD</td><td><?= realpath($dbDir) ?? $dbDir ?>/sena.db</td></tr>
            <tr><td style="padding:4px 0; font-weight:600;">Servidor</td><td><?= $_SERVER['SERVER_SOFTWARE'] ?? 'N/A' ?></td></tr>
            <tr><td style="padding:4px 0; font-weight:600;">OS</td><td><?= PHP_OS_FAMILY ?></td></tr>
        </table>
    </div>
</div>
</body>
</html>
