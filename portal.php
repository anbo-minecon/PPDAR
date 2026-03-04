<?php
/* SIGAF — Portal de acceso
   Viene del splash → va a pages/dashboard.php */
$year = date('Y');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SIGAF — Portal de Acceso</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@300;400;600;700&family=Inter:wght@300;400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
  <style>
  /* ── Overrides SIGAF sobre el portal base ──────────────── */

  /* Fade-in de entrada desde el splash */
  body { animation: portalIn .7s ease both; }
  @keyframes portalIn { from{opacity:0} to{opacity:1} }

  /* Fondo oscuro (sin foto — puede agregar una en assets/img/bg.png) */
  .bg {
    background:
      url('assets/img/bg.png') center/cover no-repeat fixed,
      radial-gradient(circle at center, rgba(57,169,0,.12), rgba(0,0,8,.35));
  }
  .bg::after { background:rgba(0,0,8,.25); }

  /* Nombre del sistema */
  .heading h1 {
    font-size: clamp(52px, 9vw, 96px);
    letter-spacing: 22px;
    text-shadow:
      0 0 100px rgba(57,169,0,.35),
      0 0  40px rgba(57,169,0,.20),
      0 0  12px rgba(255,255,255,.12);
  }
  .heading p {
    color: rgba(255,255,255,.22);
    letter-spacing: 4px;
    font-size: 10px;
  }

  /* Línea y botón — tono verde en lugar de azul */
  .divider {
    background: linear-gradient(90deg,
      transparent,
      rgba(57,169,0,.60),
      rgba(160,255,140,.45),
      rgba(57,169,0,.60),
      transparent
    );
  }
  .btn-enter {
    border-color: rgba(57,169,0,.35);
    color: rgba(180,255,160,.80);
  }
  .btn-enter::before {
    background: linear-gradient(90deg,
      transparent,
      rgba(57,169,0,.14),
      transparent
    );
  }
  .btn-enter:hover {
    border-color: rgba(57,169,0,.70);
    color: #fff;
    box-shadow:
      0 0 36px rgba(57,169,0,.22),
      0 0 12px rgba(57,169,0,.10);
  }

  /* Logo en top-bar */
  .logo-label { color: rgba(160,230,160,.90); }

  /* Botón salir → vuelve al splash */
  .btn-salir:hover {
    border-color: rgba(57,169,0,.40);
    color: rgba(180,255,160,.92);
    background: rgba(0,20,8,.60);
  }

  /* ── Logo imagen centrado encima del nombre ── */
  .portal-logo-wrap {
    display:flex; justify-content:center; margin-bottom:18px;
    opacity:0; animation:fadeUp 1s ease forwards .6s;
  }
  .portal-logo-img {
    width:72px; height:72px; object-fit:contain; border-radius:14px;
    filter:drop-shadow(0 0 20px rgba(57,169,0,.45));
  }
  .portal-logo-fallback {
    width:72px; height:72px; border-radius:14px;
    background:#39A900; display:flex; align-items:center; justify-content:center;
    font-family:'Rajdhani',sans-serif; font-size:1.8rem; font-weight:700; color:#000;
    box-shadow:0 0 32px rgba(57,169,0,.4);
  }

  /* ── Subtítulo largo debajo del nombre ── */
  .portal-fullname {
    font-family:'Inter',sans-serif; font-weight:300;
    font-size:9px; letter-spacing:3.5px; text-transform:uppercase;
    color:rgba(255,255,255,.15); margin-top:6px;
    opacity:0; animation:fadeUp 1s ease forwards 1.1s;
  }

  /* ── Footer del portal ── */
  .portal-footer {
    position:fixed; bottom:16px; left:50%; transform:translateX(-50%);
    font-family:'Rajdhani',sans-serif; font-size:9px;
    letter-spacing:4px; text-transform:uppercase;
    color:rgba(255,255,255,.10); z-index:25; white-space:nowrap;
    opacity:0; animation:fadeUp .6s ease forwards 2.1s;
  }

  @keyframes fadeUp {
    from{opacity:0;transform:translateY(16px)}
    to{opacity:1;transform:translateY(0)}
  }
  </style>
</head>
<body>

  <!-- FONDO -->
  <div class="bg"></div>

  <!-- CANVAS rayo de luz (beam.js) -->
  <canvas id="lightCanvas"></canvas>

  <!-- VIÑETA -->
  <div class="vignette"></div>

  <!-- UI -->
  <div class="ui">

    <!-- TOP BAR -->
    <header class="top-bar">
      <div class="logo-area">
        <span class="logo-label">SIGAF</span>
        <span class="logo-sub">Sistema Integral de Gestión Académica y de Formación</span>
      </div>
      <button class="btn-salir" onclick="window.location.href='index.php'">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>
        </svg>
        Salir
      </button>
    </header>

    <!-- CENTER -->
    <main class="center-area">
      <div class="main-card">

        <!-- Logo institucional -->
        <div class="portal-logo-wrap">
          <?php
          $logoExts=['png','svg','jpg','jpeg','webp'];
          $found=false;
          foreach($logoExts as $ext){
            if(file_exists(__DIR__."/assets/img/logo.$ext")){
              echo "<img src=\"assets/img/logo.$ext\" alt=\"SIGAF\" class=\"portal-logo-img\">";
              $found=true; break;
            }
          }
          if(!$found): ?>
          <div class="portal-logo-fallback">S</div>
          <?php endif; ?>
        </div>

        <div class="heading">
          <h1>SIGAF</h1>
          <p>Sistema Integral de Gestión Académica y de Formación</p>
          <div class="portal-fullname">CBC Valledupar &nbsp;·&nbsp; SENA Regional Cesar</div>
        </div>

        <div class="divider"></div>

        <button class="btn-enter" onclick="window.location.href='pages/dashboard.php'">
          Entrar al Sistema
        </button>

      </div>
    </main>

    <!-- BOTTOM NAV -->
    <nav class="bottom-nav">

      <div class="nav-item" onclick="window.location.href='pages/ayuda.php'">
        <div class="nav-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <circle cx="12" cy="12" r="10"/>
            <path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3M12 17h.01"/>
          </svg>
        </div>
        <span class="nav-label">Ayuda</span>
      </div>

      <div class="nav-item" onclick="window.location.href='pages/ayuda.php'">
        <div class="nav-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M4 19.5A2.5 2.5 0 016.5 17H20M4 19.5A2.5 2.5 0 006.5 22H20V2H6.5A2.5 2.5 0 004 4.5v15z"/>
          </svg>
        </div>
        <span class="nav-label">Manuales</span>
      </div>

      <div class="nav-item" onclick="window.location.href='pages/ayuda.php'">
        <div class="nav-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <rect x="2" y="3" width="20" height="14" rx="2"/>
            <path d="M8 21h8M12 17v4"/>
          </svg>
        </div>
        <span class="nav-label">Soporte Técnico</span>
      </div>

    </nav>
  </div>

  <div class="portal-footer">
    SIGAF v2.0 &nbsp;·&nbsp; CBC Valledupar &nbsp;·&nbsp; <?= $year ?>
  </div>

  <script src="beam.js"></script>
</body>
</html>
