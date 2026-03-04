/* ═══════════════════════════════════════════════════════
   SIGAF — Splash Screen v5.1
   Se muestra UNA SOLA VEZ por sesión (sessionStorage)
   ═══════════════════════════════════════════════════════ */
(function () {
    const splash = document.getElementById('splash');
    if (!splash) return;

    /* Si ya se mostró en esta sesión → ocultar de inmediato sin animación */
    if (sessionStorage.getItem('sigaf_splash_done')) {
        splash.style.display = 'none';
        return;
    }

    /* Marcar como mostrado para el resto de la sesión */
    sessionStorage.setItem('sigaf_splash_done', '1');

    /* ── Canvas de partículas ── */
    const cv = document.getElementById('splash-canvas');
    let animId;
    if (cv) {
        const ctx = cv.getContext('2d');
        let W = cv.width  = innerWidth;
        let H = cv.height = innerHeight;
        window.addEventListener('resize', () => {
            W = cv.width  = innerWidth;
            H = cv.height = innerHeight;
        });
        const NODES = Array.from({length:22}, () => ({
            x: Math.random()*innerWidth,  y: Math.random()*innerHeight,
            vx: (Math.random()-.5)*.28,   vy: (Math.random()-.5)*.28
        }));
        const DUST = Array.from({length:88}, () => ({
            x: Math.random()*innerWidth,  y: Math.random()*innerHeight,
            r: Math.random()*1.4+.2,
            vy: -(Math.random()*.3+.055), vx: (Math.random()-.5)*.1,
            life: Math.random(), decay: Math.random()*.0022+.001,
            glow: Math.random() > .72
        }));
        function frame() {
            ctx.clearRect(0,0,W,H);
            for (let i=0;i<NODES.length;i++){
                const a=NODES[i]; a.x+=a.vx; a.y+=a.vy;
                if(a.x<0||a.x>W)a.vx*=-1; if(a.y<0||a.y>H)a.vy*=-1;
                for(let j=i+1;j<NODES.length;j++){
                    const b=NODES[j],dx=a.x-b.x,dy=a.y-b.y,d=Math.hypot(dx,dy);
                    if(d<168){ctx.beginPath();ctx.moveTo(a.x,a.y);ctx.lineTo(b.x,b.y);
                    ctx.strokeStyle=`rgba(57,169,0,${(1-d/168)*.065})`;ctx.lineWidth=.5;ctx.stroke();}
                }
                ctx.beginPath();ctx.arc(a.x,a.y,1.2,0,Math.PI*2);
                ctx.fillStyle='rgba(57,169,0,.15)';ctx.fill();
            }
            DUST.forEach(p=>{
                p.x+=p.vx;p.y+=p.vy;p.life-=p.decay;
                if(p.life<=0){p.x=Math.random()*W;p.y=H+5;p.life=1;}
                if(p.y<0)p.y=H;
                const a=Math.pow(p.life,.7)*(p.glow?.60:.24);
                if(a<.01)return;
                if(p.glow){const g=ctx.createRadialGradient(p.x,p.y,0,p.x,p.y,p.r*4.2);
                    g.addColorStop(0,`rgba(90,210,55,${a})`);g.addColorStop(1,'rgba(57,169,0,0)');
                    ctx.beginPath();ctx.arc(p.x,p.y,p.r*4.2,0,Math.PI*2);ctx.fillStyle=g;ctx.fill();
                }else{ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
                    ctx.fillStyle=`rgba(57,169,0,${a})`;ctx.fill();}
            });
            animId=requestAnimationFrame(frame);
        }
        frame();
    }

    /* ── Barra de progreso ── */
    const bar=document.getElementById('splash-bar-fill');
    const txt=document.getElementById('splash-bar-text');
    const pct=document.getElementById('splash-bar-pct');
    const STEPS=[
        {p:7,  t:'Iniciando SIGAF...'},
        {p:22, t:'Cargando módulos...'},
        {p:40, t:'Conectando base de datos...'},
        {p:57, t:'Verificando integridad...'},
        {p:75, t:'Preparando interfaz...'},
        {p:91, t:'Configurando sesión...'},
        {p:100,t:'Listo.'},
    ];
    let i=0;
    function step(){
        if(i>=STEPS.length)return;
        const s=STEPS[i++];
        if(bar)bar.style.width=s.p+'%';
        if(txt)txt.textContent=s.t;
        if(pct)pct.textContent=s.p+'%';
        if(i<STEPS.length){
            setTimeout(step,265+Math.random()*195);
        } else {
            const hide=()=>setTimeout(()=>{
                splash.classList.add('hidden');
                if(animId)cancelAnimationFrame(animId);
            },300);
            document.readyState==='complete'?hide():window.addEventListener('load',hide);
        }
    }
    setTimeout(step,160);
})();
