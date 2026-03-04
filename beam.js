/* ═══════════════════════════════════════════════════════════════
   SENA PORTAL — beam.js  (ULTRA REALISTA v2)
   
   Objetivo: replicar la foto de referencia lo más cerca posible:
   ① Rayo vertical CASI paralelo — núcleo finísimo, casi sin cono
   ② Halo de dispersión atmosférica muy suave a lo largo del rayo
   ③ Zona de impacto con "nebulosa" de luz difusa en el suelo
   ④ Pool de luz amplio y elíptico con smoke/mist effect
   ⑤ Partículas tipo "polvo estelar" — lentas, flotantes, brillantes
   ⑥ Flicker orgánico mínimo — luz que "respira"
   ═══════════════════════════════════════════════════════════════ */

'use strict';

(function () {

  const canvas = document.getElementById('lightCanvas');
  const ctx    = canvas.getContext('2d');

  let W, H;

  /* Posición del rayo — ajusta según tu foto */
  const BEAM_X_RATIO   = 0.501;
  const IMPACT_Y_RATIO = 0.578;

  let cx, impactY;

  function resize() {
    W = canvas.width  = window.innerWidth;
    H = canvas.height = window.innerHeight;
    cx      = W * BEAM_X_RATIO;
    impactY = H * IMPACT_Y_RATIO;
  }
  window.addEventListener('resize', resize);
  resize();


  /* ═══════════════════════════════════════════
     PARTÍCULAS DE POLVO FLOTANTE
     Lentas, casi estáticas, como polvo en aire
  ═══════════════════════════════════════════ */
  class DustParticle {
    constructor() { this.reset(true); }

    reset(init = false) {
      /* Se generan en el cono de luz — más cerca del centro = más
         probable, para que parezcan iluminadas por el rayo          */
      const spread = 120 + Math.random() * 200;
      const side   = (Math.random() - 0.5) * 2;
      this.x = cx + side * spread * (0.3 + Math.random() * 0.7);

      if (init) {
        this.y = Math.random() * (impactY * 1.1);
      } else {
        /* renacer desde el suelo */
        this.y = impactY + Math.random() * 60;
      }

      /* velocidad ascendente muy lenta — convección de calor */
      this.vy  = -(Math.random() * 0.35 + 0.05);
      this.vx  = (Math.random() - 0.5) * 0.12;
      this.life   = Math.random();
      this.maxLife = 1.0;
      this.decay   = Math.random() * 0.003 + 0.001;

      /* tamaño variable */
      this.r = Math.random() * 1.8 + 0.3;

      /* brillo depende de cuán cerca está del eje central */
      const distFromCenter = Math.abs(this.x - cx);
      this.brightness = Math.max(0, 1 - distFromCenter / (spread * 0.9));
    }

    update() {
      this.x  += this.vx;
      this.y  += this.vy;
      this.life -= this.decay;
      /* efecto de viento muy leve */
      this.vx += (Math.random() - 0.5) * 0.008;
      if (this.life <= 0) this.reset();
    }

    draw() {
      const a = Math.pow(this.life, 0.7) * this.brightness * 0.75;
      if (a < 0.01) return;
      ctx.save();
      ctx.globalAlpha = a;
      const g = ctx.createRadialGradient(this.x, this.y, 0, this.x, this.y, this.r * 3);
      g.addColorStop(0,   'rgba(255,255,255,1)');
      g.addColorStop(0.5, 'rgba(210,235,255,0.4)');
      g.addColorStop(1,   'rgba(140,190,255,0)');
      ctx.fillStyle = g;
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.r * 3, 0, Math.PI * 2);
      ctx.fill();
      ctx.restore();
    }
  }

  /* ═══════════════════════════════════════════
     CHISPAS DE IMPACTO
     Salen del punto de impacto horizontalmente
  ═══════════════════════════════════════════ */
  class Spark {
    constructor() { this.reset(); }

    reset() {
      this.x    = cx + (Math.random() - 0.5) * 60;
      this.y    = impactY - Math.random() * 12;
      this.vx   = (Math.random() - 0.5) * 4.5;
      this.vy   = -(Math.random() * 1.8 + 0.2);
      this.life  = 1.0;
      this.decay = Math.random() * 0.022 + 0.012;
      this.r     = Math.random() * 1.5 + 0.3;
    }

    update() {
      this.x  += this.vx;
      this.y  += this.vy;
      this.vy += 0.055;
      this.vx *= 0.992;
      this.life -= this.decay;
      if (this.life <= 0) this.reset();
    }

    draw() {
      const a = Math.pow(this.life, 2.0) * 0.90;
      if (a < 0.01) return;
      ctx.save();
      ctx.globalAlpha = a;
      const g = ctx.createRadialGradient(this.x, this.y, 0, this.x, this.y, this.r * 2.5);
      g.addColorStop(0,   'rgba(255,255,255,1)');
      g.addColorStop(0.4, 'rgba(200,235,255,0.5)');
      g.addColorStop(1,   'rgba(120,180,255,0)');
      ctx.fillStyle = g;
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.r * 2.5, 0, Math.PI * 2);
      ctx.fill();
      ctx.restore();
    }
  }

  /* ═══════════════════════════════════════════
     MIST — nebulosa difusa en zona de impacto
     Bolas de niebla iluminada que emergen del suelo
  ═══════════════════════════════════════════ */
  class MistBlob {
    constructor() { this.reset(true); }

    reset(init = false) {
      this.x     = cx + (Math.random() - 0.5) * 260;
      this.y     = init ? (impactY - Math.random() * 120) : impactY + 20;
      this.vy    = -(Math.random() * 0.25 + 0.06);
      this.vx    = (Math.random() - 0.5) * 0.18;
      this.r     = Math.random() * 80 + 40;
      this.life  = Math.random();
      this.decay = Math.random() * 0.0025 + 0.0008;
      const distFromCenter = Math.abs(this.x - cx);
      this.alpha = Math.max(0.02, 0.18 - distFromCenter / 500);
    }

    update() {
      this.x    += this.vx;
      this.y    += this.vy;
      this.life -= this.decay;
      if (this.life <= 0) this.reset();
    }

    draw() {
      const a = Math.pow(this.life, 0.5) * this.alpha;
      if (a < 0.005) return;
      ctx.save();
      ctx.globalAlpha = a;
      const g = ctx.createRadialGradient(this.x, this.y, 0, this.x, this.y, this.r);
      g.addColorStop(0,   'rgba(200,230,255,0.6)');
      g.addColorStop(0.5, 'rgba(160,210,255,0.2)');
      g.addColorStop(1,   'rgba(100,160,255,0)');
      ctx.fillStyle = g;
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.r, 0, Math.PI * 2);
      ctx.fill();
      ctx.restore();
    }
  }

  /* Instanciar todas las partículas */
  const DUST_COUNT = 280;
  const SPARK_COUNT = 120;
  const MIST_COUNT  = 35;

  const dust  = Array.from({ length: DUST_COUNT  }, () => new DustParticle());
  const sparks = Array.from({ length: SPARK_COUNT }, () => new Spark());
  const mist   = Array.from({ length: MIST_COUNT  }, () => new MistBlob());


  /* ═══════════════════════════════════════════
     POOL DE LUZ EN EL SUELO
     Gran elipse difusa — el halo del impacto
  ═══════════════════════════════════════════ */
  function drawGroundPool(pulse) {
    /* Pool externo muy grande — simula la iluminación del suelo en la foto */
    const rx = 340 + pulse * 40;
    const ry  =  55 + pulse * 10;

    ctx.save();
    ctx.translate(cx, impactY);
    ctx.scale(1, ry / rx);

    let g = ctx.createRadialGradient(0, 0, 0, 0, 0, rx);
    g.addColorStop(0,    `rgba(255,255,255,${0.55 + pulse * 0.15})`);
    g.addColorStop(0.08, `rgba(230,245,255,${0.45 + pulse * 0.10})`);
    g.addColorStop(0.25, `rgba(180,220,255,${0.28})`);
    g.addColorStop(0.55, `rgba(120,185,255,${0.10})`);
    g.addColorStop(1,    'rgba(60,120,255,0)');

    ctx.beginPath();
    ctx.arc(0, 0, rx, 0, Math.PI * 2);
    ctx.fillStyle = g;
    ctx.fill();
    ctx.restore();

    /* Pool interno extra brillante — el "punto caliente" */
    const rx2 = 60 + pulse * 15;
    const ry2 = 14 + pulse * 4;

    ctx.save();
    ctx.translate(cx, impactY);
    ctx.scale(1, ry2 / rx2);

    g = ctx.createRadialGradient(0, 0, 0, 0, 0, rx2);
    g.addColorStop(0,    `rgba(255,255,255,${0.90 + pulse * 0.10})`);
    g.addColorStop(0.3,  `rgba(240,250,255,${0.70})`);
    g.addColorStop(0.7,  `rgba(200,235,255,${0.30})`);
    g.addColorStop(1,    'rgba(160,210,255,0)');

    ctx.beginPath();
    ctx.arc(0, 0, rx2, 0, Math.PI * 2);
    ctx.fillStyle = g;
    ctx.fill();
    ctx.restore();
  }


  /* ═══════════════════════════════════════════
     HALO ATMOSFÉRICO a lo largo del rayo
     Simula la dispersión de luz en el aire
     (efecto "God ray" / volumétrico)
  ═══════════════════════════════════════════ */
  function drawAtmosphericGlow(pulse) {
    const topY = -30;

    /* En la foto el rayo es CASI paralelo — el ancho cambia muy poco
       de arriba a abajo. Modelamos esto con una diferencia mínima.   */
    const atmTop  = 22  + pulse * 4;   // muy angosto arriba
    const atmBase = 90  + pulse * 18;  // moderado abajo

    /* Capas de bloom externo */
    [
      { m: 5.0, a: 0.008 },
      { m: 3.2, a: 0.016 },
      { m: 2.0, a: 0.030 },
      { m: 1.35,a: 0.055 },
      { m: 1.0, a: 0.090 },
    ].forEach(({ m, a }) => {
      const bTop  = atmTop  * m;
      const bBase = atmBase * m;

      const bg = ctx.createLinearGradient(cx - bBase, 0, cx + bBase, 0);
      bg.addColorStop(0,    'rgba(60,110,220,0)');
      bg.addColorStop(0.30, `rgba(110,170,240,${a})`);
      bg.addColorStop(0.50, `rgba(200,228,255,${a * 1.8})`);
      bg.addColorStop(0.70, `rgba(110,170,240,${a})`);
      bg.addColorStop(1,    'rgba(60,110,220,0)');

      ctx.save();
      ctx.beginPath();
      ctx.moveTo(cx - bTop,  topY);
      ctx.lineTo(cx + bTop,  topY);
      ctx.lineTo(cx + bBase, impactY);
      ctx.lineTo(cx - bBase, impactY);
      ctx.closePath();
      ctx.fillStyle = bg;
      ctx.fill();
      ctx.restore();
    });
  }


  /* ═══════════════════════════════════════════
     NÚCLEO DEL RAYO
     El filamento central brillante
  ═══════════════════════════════════════════ */
  function drawCore(pulse) {
    const topY = -30;

    /* Cuerpo luminoso del núcleo — ancho medio */
    const mTop  = 2.8 + pulse * 0.8;
    const mBase = 9   + pulse * 3;

    const mg = ctx.createLinearGradient(0, topY, 0, impactY);
    mg.addColorStop(0.00, 'rgba(255,255,255,0)');
    mg.addColorStop(0.02, 'rgba(255,255,255,0.92)');
    mg.addColorStop(0.70, 'rgba(255,255,255,0.88)');
    mg.addColorStop(0.90, 'rgba(255,255,255,0.50)');
    mg.addColorStop(1.00, 'rgba(255,255,255,0)');

    ctx.save();
    ctx.beginPath();
    ctx.moveTo(cx - mTop,  topY);
    ctx.lineTo(cx + mTop,  topY);
    ctx.lineTo(cx + mBase, impactY);
    ctx.lineTo(cx - mBase, impactY);
    ctx.closePath();
    ctx.fillStyle = mg;
    ctx.globalAlpha = 0.95 + pulse * 0.05;
    ctx.fill();
    ctx.restore();

    /* Hilo central perfecto de 1–2 px */
    const lg = ctx.createLinearGradient(0, topY, 0, impactY);
    lg.addColorStop(0.00, 'rgba(255,255,255,0)');
    lg.addColorStop(0.02, 'rgba(255,255,255,1)');
    lg.addColorStop(0.82, 'rgba(255,255,255,0.95)');
    lg.addColorStop(1.00, 'rgba(255,255,255,0)');

    ctx.save();
    ctx.beginPath();
    ctx.moveTo(cx, topY);
    ctx.lineTo(cx, impactY);
    ctx.strokeStyle = lg;
    ctx.lineWidth   = 1.4 + pulse * 0.5;
    ctx.globalAlpha = 0.98;
    ctx.stroke();
    ctx.restore();

    /* Halo de color frío muy fino alrededor del núcleo */
    const cg = ctx.createLinearGradient(cx - mBase * 1.5, 0, cx + mBase * 1.5, 0);
    cg.addColorStop(0,    'rgba(100,160,255,0)');
    cg.addColorStop(0.35, `rgba(160,210,255,${0.28 + pulse * 0.08})`);
    cg.addColorStop(0.50, `rgba(230,245,255,${0.55 + pulse * 0.12})`);
    cg.addColorStop(0.65, `rgba(160,210,255,${0.28 + pulse * 0.08})`);
    cg.addColorStop(1,    'rgba(100,160,255,0)');

    ctx.save();
    ctx.beginPath();
    ctx.moveTo(cx - mTop * 2,   topY);
    ctx.lineTo(cx + mTop * 2,   topY);
    ctx.lineTo(cx + mBase * 1.5, impactY);
    ctx.lineTo(cx - mBase * 1.5, impactY);
    ctx.closePath();
    ctx.fillStyle = cg;
    ctx.globalAlpha = 0.80;
    ctx.fill();
    ctx.restore();
  }


  /* ═══════════════════════════════════════════
     LOOP PRINCIPAL
  ═══════════════════════════════════════════ */
  let time = 0;

  function loop() {
    ctx.clearRect(0, 0, W, H);

    time += 0.009; // ligeramente más lento = más orgánico

    /* Pulso: suma de senoides de diferente frecuencia */
    const pulse = (
      Math.sin(time * 0.85)  * 0.38 +
      Math.sin(time * 2.10)  * 0.12 +
      Math.sin(time * 5.40)  * 0.04 +
      Math.sin(time * 11.00) * 0.01 +
      0.55
    ) / 1.10;

    /* Vaivén horizontal mínimo — casi imperceptible */
    cx = W * BEAM_X_RATIO + Math.sin(time * 0.22) * 1.2;

    /* Orden de dibujado: de atrás hacia adelante */
    drawAtmosphericGlow(pulse);
    drawGroundPool(pulse);
    mist.forEach(m  => { m.update();  m.draw();  });
    drawCore(pulse);
    sparks.forEach(s => { s.update(); s.draw(); });
    dust.forEach(d   => { d.update(); d.draw();  });

    requestAnimationFrame(loop);
  }

  loop();

})();