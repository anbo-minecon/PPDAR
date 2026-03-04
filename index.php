<?php
/* SIGAF — Punto de entrada principal
   Splash cinemático → portal.php → pages/dashboard.php */
require_once 'config/database.php';
$db = getDB(); // Inicializa BD si no existe

// Detectar logo
$logoExts = ['png','svg','jpg','jpeg','webp'];
$logoSrc  = null;
foreach ($logoExts as $ext) {
    if (file_exists(__DIR__ . "/assets/img/logo.$ext")) {
        $logoSrc = "assets/img/logo.$ext";
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>SIGAF — Sistema Integral de Gestión Académica y de Formación</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@300;400;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
<style>
/* ═══════════════════════════════════════════════════
   SIGAF SPLASH — Cinemático
   ═══════════════════════════════════════════════════ */
*, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
html, body { width:100%; height:100%; overflow:hidden; background:#000306; }

/* ── Cuerpo del splash ── */
#splash {
    position:fixed; inset:0; z-index:9999;
    display:flex; flex-direction:column;
    align-items:center; justify-content:center;
    background:#000306;
    transition:opacity .8s ease, visibility .8s ease;
    overflow:hidden;
}
#splash.out { opacity:0; visibility:hidden; pointer-events:none; }

/* Canvas de partículas */
#cv { position:absolute; inset:0; pointer-events:none; }

/* Grid flotante */
.grid {
    position:absolute; inset:0; pointer-events:none;
    background-image:
        linear-gradient(rgba(57,169,0,.032) 1px, transparent 1px),
        linear-gradient(90deg, rgba(57,169,0,.032) 1px, transparent 1px);
    background-size:44px 44px;
    animation:gridScroll 22s linear infinite;
}
@keyframes gridScroll { to { background-position:0 44px; } }

/* Luz radial central */
.glow-bg {
    position:absolute; inset:0; pointer-events:none;
    background:radial-gradient(ellipse 50% 50% at 50% 52%,
        rgba(57,169,0,.07) 0%, rgba(0,30,60,.05) 40%, transparent 68%);
    animation:breathe 4.5s ease infinite;
}
@keyframes breathe { 0%,100%{opacity:.7;transform:scale(1)} 50%{opacity:1;transform:scale(1.1)} }

/* Viñeta */
.vignette {
    position:absolute; inset:0; pointer-events:none;
    background:radial-gradient(ellipse 78% 78% at 50% 50%,
        transparent 30%, rgba(0,1,8,.7) 100%);
}

/* ── Centro ── */
.center {
    position:relative; z-index:2;
    display:flex; flex-direction:column;
    align-items:center;
}

/* ── Anillos orbitales ── */
.rings {
    position:relative;
    width:180px; height:180px;
    display:flex; align-items:center; justify-content:center;
    margin-bottom:38px;
    opacity:0;
    animation:ringsIn 1s cubic-bezier(.22,1,.36,1) .3s forwards;
}
@keyframes ringsIn { from{opacity:0;transform:scale(.5)} to{opacity:1;transform:scale(1)} }

.ring {
    position:absolute; border-radius:50%;
    border:1px solid transparent;
}
.r1 { width:180px; height:180px;
      border-color:rgba(57,169,0,.28) transparent transparent rgba(57,169,0,.10);
      animation:spin1 9s linear infinite; }
.r2 { width:146px; height:146px;
      border-color:transparent rgba(57,169,0,.22) rgba(57,169,0,.08) transparent;
      animation:spin1 6.5s linear infinite reverse; }
.r3 { width:114px; height:114px;
      border-color:rgba(57,169,0,.18) transparent rgba(57,169,0,.12) transparent;
      animation:spin1 12s linear infinite; }
@keyframes spin1 { to{ transform:rotate(360deg); } }

/* Punto luminoso en cada anillo */
.ring::before {
    content:''; position:absolute;
    width:5px; height:5px; border-radius:50%;
    background:#39A900;
    box-shadow:0 0 10px #39A900, 0 0 20px rgba(57,169,0,.5);
    top:-2.5px; left:50%; transform:translateX(-50%);
}

/* ── Logo central ── */
.logo-wrap {
    position:absolute; inset:0;
    display:flex; align-items:center; justify-content:center;
}
.logo-img {
    width:78px; height:78px;
    object-fit:contain; border-radius:16px;
    opacity:0;
    animation:logoIn .9s cubic-bezier(.22,1,.36,1) .9s forwards,
              logoBeat 3.2s ease 2s infinite;
    /* Reflejo verde suave */
    filter:drop-shadow(0 0 18px rgba(57,169,0,.35));
}
.logo-fallback {
    width:78px; height:78px; border-radius:16px;
    background:#39A900;
    display:flex; align-items:center; justify-content:center;
    font-family:'Rajdhani',sans-serif;
    font-size:2rem; font-weight:700; color:#000;
    opacity:0;
    animation:logoIn .9s cubic-bezier(.22,1,.36,1) .9s forwards,
              logoBeat 3.2s ease 2s infinite;
    box-shadow:0 0 32px rgba(57,169,0,.4);
}
@keyframes logoIn  { from{opacity:0;transform:scale(.5) rotate(-20deg)} to{opacity:1;transform:scale(1) rotate(0)} }
@keyframes logoBeat { 0%,100%{filter:drop-shadow(0 0 14px rgba(57,169,0,.3))} 50%{filter:drop-shadow(0 0 34px rgba(57,169,0,.7))} }

/* ── Nombre ── */
.name {
    font-family:'Rajdhani',sans-serif;
    font-size:clamp(3rem,7.5vw,5rem);
    font-weight:700; letter-spacing:.28em;
    text-transform:uppercase; color:#fff; line-height:1;
    text-shadow:0 0 80px rgba(57,169,0,.4), 0 0 24px rgba(57,169,0,.18);
    opacity:0;
    animation:nameIn 1.1s cubic-bezier(.22,1,.36,1) 1.2s forwards;
}
@keyframes nameIn {
    from { opacity:0; letter-spacing:.6em; }
    to   { opacity:1; letter-spacing:.28em; }
}

/* ── Línea ── */
.line {
    width:0; height:1px; margin:16px 0 12px;
    background:linear-gradient(90deg,
        transparent, rgba(57,169,0,.75),
        rgba(180,255,160,.6), rgba(57,169,0,.75), transparent);
    animation:lineGrow 1.2s cubic-bezier(.22,1,.36,1) 1.8s forwards;
    box-shadow:0 0 8px rgba(57,169,0,.4);
}
@keyframes lineGrow { to{ width:280px; } }

/* ── Subtítulo ── */
.sub {
    font-family:'Inter',sans-serif; font-weight:300;
    font-size:.7rem; letter-spacing:.16em;
    text-transform:uppercase; color:rgba(226,234,244,.3);
    margin-bottom:48px;
    opacity:0;
    animation:fadeUp .9s ease 2.1s forwards;
}
@keyframes fadeUp { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }

/* ── Barra ── */
.bar-wrap { width:260px; opacity:0; animation:fadeUp .9s ease 2.2s forwards; }
.bar-track {
    height:2px; background:rgba(255,255,255,.06);
    border-radius:2px; overflow:hidden; position:relative; margin-bottom:11px;
}
.bar-track::after {
    content:''; position:absolute; top:0; left:-60%; width:60%; height:100%;
    background:linear-gradient(90deg,transparent,rgba(255,255,255,.28),transparent);
    animation:sheen 1.6s ease infinite;
}
@keyframes sheen { to{ left:110%; } }
.bar-fill {
    height:100%; width:0%;
    background:linear-gradient(90deg, #39A900, #8fff50);
    border-radius:2px;
    box-shadow:0 0 14px rgba(57,169,0,.65);
    transition:width .38s cubic-bezier(.22,1,.36,1);
}
.bar-labels {
    display:flex; justify-content:space-between;
    font-family:'Inter',sans-serif; font-size:.58rem;
    letter-spacing:.07em; text-transform:uppercase;
}
.bar-txt { color:rgba(226,234,244,.28); }
.bar-pct { color:#39A900; font-weight:600; }

/* ── Footer ── */
.footer {
    position:absolute; bottom:22px;
    font-family:'Rajdhani',sans-serif; font-weight:400;
    font-size:.65rem; letter-spacing:.14em;
    text-transform:uppercase; color:rgba(226,234,244,.14);
    opacity:0; animation:fadeUp .6s ease 2.4s forwards;
}
</style>
</head>
<body>
<div id="splash">
    <canvas id="cv"></canvas>
    <div class="grid"></div>
    <div class="glow-bg"></div>
    <div class="vignette"></div>

    <div class="center">
        <!-- Anillos con logo -->
        <div class="rings">
            <div class="ring r1"></div>
            <div class="ring r2"></div>
            <div class="ring r3"></div>
            <div class="logo-wrap">
                <?php if ($logoSrc): ?>
                <img src="<?= htmlspecialchars($logoSrc) ?>" alt="SIGAF" class="logo-img">
                <?php else: ?>
                <div class="logo-fallback">S</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Nombre -->
        <div class="name">SIGAF</div>
        <div class="line"></div>
        <div class="sub">Sistema Integral de Gestión Académica y de Formación</div>

        <!-- Barra de progreso -->
        <div class="bar-wrap">
            <div class="bar-track">
                <div class="bar-fill" id="bfill"></div>
            </div>
            <div class="bar-labels">
                <span class="bar-txt" id="btxt">Iniciando SIGAF...</span>
                <span class="bar-pct" id="bpct">0%</span>
            </div>
        </div>
    </div>

    <div class="footer">CFPM Valledupar &nbsp;·&nbsp; SENA Regional Cesar &nbsp;·&nbsp; v2.0 &nbsp;·&nbsp; <?= date('Y') ?></div>
</div>

<script>
/* ── Canvas de partículas ── */
(function(){
    const cv = document.getElementById('cv');
    const ctx = cv.getContext('2d');
    let W, H;
    function resize(){ W=cv.width=innerWidth; H=cv.height=innerHeight; }
    window.addEventListener('resize',resize); resize();

    const NODES = Array.from({length:24},()=>({
        x:Math.random()*innerWidth, y:Math.random()*innerHeight,
        vx:(Math.random()-.5)*.3, vy:(Math.random()-.5)*.3
    }));
    const DUST = Array.from({length:100},()=>({
        x:Math.random()*innerWidth, y:Math.random()*innerHeight,
        r:Math.random()*1.4+.2,
        vy:-(Math.random()*.32+.05), vx:(Math.random()-.5)*.1,
        life:Math.random(), decay:Math.random()*.0022+.0009,
        glow:Math.random()>.7
    }));

    function frame(){
        ctx.clearRect(0,0,W,H);
        /* Nodos + líneas */
        for(let i=0;i<NODES.length;i++){
            const a=NODES[i];
            a.x+=a.vx; a.y+=a.vy;
            if(a.x<0||a.x>W)a.vx*=-1;
            if(a.y<0||a.y>H)a.vy*=-1;
            for(let j=i+1;j<NODES.length;j++){
                const b=NODES[j],dx=a.x-b.x,dy=a.y-b.y,d=Math.sqrt(dx*dx+dy*dy);
                if(d<170){
                    ctx.beginPath();ctx.moveTo(a.x,a.y);ctx.lineTo(b.x,b.y);
                    ctx.strokeStyle=`rgba(57,169,0,${(1-d/170)*.065})`;
                    ctx.lineWidth=.5;ctx.stroke();
                }
            }
            ctx.beginPath();ctx.arc(a.x,a.y,1.3,0,Math.PI*2);
            ctx.fillStyle='rgba(57,169,0,.16)';ctx.fill();
        }
        /* Polvo */
        DUST.forEach(p=>{
            p.x+=p.vx;p.y+=p.vy;p.life-=p.decay;
            if(p.life<=0){p.x=Math.random()*W;p.y=H+5;p.life=1;}
            if(p.y<0)p.y=H;
            const a=Math.pow(p.life,.7)*(p.glow?.62:.26);
            if(a<.01)return;
            if(p.glow){
                const g=ctx.createRadialGradient(p.x,p.y,0,p.x,p.y,p.r*4.5);
                g.addColorStop(0,`rgba(100,220,60,${a})`);
                g.addColorStop(1,'rgba(57,169,0,0)');
                ctx.beginPath();ctx.arc(p.x,p.y,p.r*4.5,0,Math.PI*2);
                ctx.fillStyle=g;ctx.fill();
            } else {
                ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
                ctx.fillStyle=`rgba(57,169,0,${a})`;ctx.fill();
            }
        });
        requestAnimationFrame(frame);
    }
    frame();
})();

/* ── Barra de progreso + redirección ── */
(function(){
    const fill=document.getElementById('bfill');
    const txt=document.getElementById('btxt');
    const pct=document.getElementById('bpct');
    const STEPS=[
        {p:6,  t:'Iniciando SIGAF...'},
        {p:20, t:'Cargando módulos del sistema...'},
        {p:38, t:'Conectando base de datos...'},
        {p:55, t:'Verificando integridad de datos...'},
        {p:72, t:'Preparando interfaz académica...'},
        {p:88, t:'Aplicando configuración...'},
        {p:100,t:'Sistema listo. Bienvenido.'},
    ];
    let i=0;
    function step(){
        if(i>=STEPS.length)return;
        const s=STEPS[i++];
        fill.style.width=s.p+'%';
        txt.textContent=s.t;
        pct.textContent=s.p+'%';
        if(i<STEPS.length){
            setTimeout(step, 280+Math.random()*220);
        } else {
            /* Al terminar: esperar y redirigir al portal */
            setTimeout(()=>{
                document.getElementById('splash').classList.add('out');
                setTimeout(()=>{ window.location.href='portal.php'; }, 750);
            }, 500);
        }
    }
    /* Esperar a que las animaciones CSS arranquen */
    setTimeout(step, 400);
})();
</script>
</body>
</html>
