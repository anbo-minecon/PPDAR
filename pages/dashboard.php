<?php
$pageTitle  = 'Dashboard';
$pageScript = '';
include '_layout_top.php';

require_once '../config/database.php';
try {
    $db = getDB();
    migrateCategoriasIfNeeded($db);
    $s = $db->query("
        SELECT
            (SELECT COUNT(*) FROM instructores)  AS inst,
            (SELECT COUNT(*) FROM fichas)         AS fichas,
            (SELECT COUNT(*) FROM ambientes)      AS amb,
            (SELECT COUNT(*) FROM asignaciones)   AS asig,
            (SELECT COALESCE(SUM(horas_sesion),0) FROM asignaciones) AS horas
    ")->fetch();

    $top = $db->query("
        SELECT i.nombre, COALESCE(SUM(a.horas_sesion),0) AS h
        FROM instructores i LEFT JOIN asignaciones a ON a.instructor_id=i.id
        GROUP BY i.id ORDER BY h DESC LIMIT 6
    ")->fetchAll();

    $dias = $db->query("
        SELECT d.nombre AS d, COUNT(a.id) AS n
        FROM asignaciones a JOIN dias_semana d ON d.id=a.dia_id
        GROUP BY d.id ORDER BY d.id
    ")->fetchAll();

    $recientes = $db->query("
        SELECT i.nombre AS inst, f.nombre AS ficha, d.nombre AS dia, b.nombre AS bloque, a.horas_sesion AS h
        FROM asignaciones a
        JOIN instructores i ON i.id=a.instructor_id
        JOIN fichas f       ON f.id=a.ficha_id
        JOIN dias_semana d  ON d.id=a.dia_id
        JOIN bloques_horario b ON b.id=a.bloque_id
        ORDER BY a.id DESC LIMIT 6
    ")->fetchAll();

    $dbOk = true;
} catch(Throwable $e) {
    $s=['inst'=>0,'fichas'=>0,'amb'=>0,'asig'=>0,'horas'=>0];
    $top=[]; $dias=[]; $recientes=[];
    $dbOk=false;
}
$hora = (int)date('H');
$saludo = $hora<12 ? 'Buenos días' : ($hora<18 ? 'Buenas tardes' : 'Buenas noches');
$maxH = max(array_column($top,'h') ?: [1]);
?>
<style>
.db-grid    { display:grid; grid-template-columns:1fr 300px; gap:16px; }
.rank-row   { display:flex; align-items:center; gap:12px; padding:10px 20px; transition:.12s; }
.rank-row:hover { background:rgba(255,255,255,.025); }
.rank-n     { font-size:.75rem; font-weight:700; color:var(--t3); width:20px; text-align:right; flex-shrink:0; }
.rank-n.g1  { color:#fbbf24; } .rank-n.g2 { color:#94a3b8; } .rank-n.g3 { color:#b87333; }
.rank-info  { flex:1; min-width:0; }
.rank-name  { font-size:.77rem; font-weight:600; color:var(--t); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.rank-bar   { height:3px; background:rgba(255,255,255,.05); border-radius:3px; margin-top:5px; overflow:hidden; }
.rank-fill  { height:100%; border-radius:3px; background:var(--g); width:0%; transition:width 1.2s var(--ease); }
.rank-val   { font-size:.8rem; font-weight:700; color:var(--t); flex-shrink:0; }
.rank-val small { font-size:.62rem; color:var(--t3); }

.dia-chart  { display:flex; gap:10px; align-items:flex-end; padding:20px; height:150px; }
.dia-col    { flex:1; display:flex; flex-direction:column; align-items:center; gap:6px; height:100%; justify-content:flex-end; }
.dia-num    { font-size:.7rem; font-weight:600; color:var(--t2); }
.dia-wrap   { width:28px; border-radius:6px; overflow:hidden; background:rgba(255,255,255,.04); display:flex; align-items:flex-end; }
.dia-fill   { width:100%; border-radius:6px; background:var(--g); height:0%; transition:height 1.2s var(--ease); }
.dia-lbl    { font-size:.58rem; color:var(--t3); text-transform:uppercase; letter-spacing:.06em; }

.act-row    { display:flex; align-items:flex-start; gap:11px; padding:10px 20px; border-bottom:1px solid var(--bd2); transition:.12s; }
.act-row:last-child { border-bottom:none; }
.act-row:hover { background:rgba(255,255,255,.025); }
.act-pip    { width:7px; height:7px; border-radius:50%; flex-shrink:0; margin-top:4px; }
.act-body   { flex:1; min-width:0; }
.act-name   { font-size:.75rem; font-weight:600; color:var(--t); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.act-meta   { font-size:.62rem; color:var(--t3); margin-top:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }

.r-col      { display:flex; flex-direction:column; gap:16px; }
.sys-row    { display:flex; justify-content:space-between; align-items:center; padding:10px 20px; border-bottom:1px solid var(--bd2); }
.sys-row:last-child { border-bottom:none; }
.sys-label  { font-size:.75rem; color:var(--t2); display:flex; align-items:center; gap:7px; }
.sys-dot    { width:5px; height:5px; border-radius:50%; flex-shrink:0; }
.sys-val    { font-size:.82rem; font-weight:600; color:var(--t); }

.qa-grid    { display:grid; grid-template-columns:1fr 1fr; gap:6px; padding:14px; }
.qa-btn     { display:flex; align-items:center; gap:8px; padding:10px 12px; border-radius:var(--r); text-decoration:none; background:rgba(255,255,255,.03); border:1px solid var(--bd2); color:var(--t2); font-size:.75rem; font-weight:500; transition:.13s; }
.qa-btn:hover { background:var(--g-dim); border-color:rgba(57,169,0,.2); color:var(--t); }
.qa-btn:hover svg { color:var(--g); opacity:1; }
.qa-btn svg { width:14px; height:14px; stroke:currentColor; fill:none; flex-shrink:0; opacity:.5; transition:.13s; }
</style>

<!-- Topbar -->
<div class="topbar">
    <h1><?= icon('dashboard','icon') ?> <?= $saludo ?> · Trimestre I <?= date('Y') ?></h1>
    <div class="topbar-actions">
        <span id="dash-clock" style="font-size:.75rem;color:var(--t3);letter-spacing:.06em;"></span>
        <a href="registro.php" class="btn btn-primary"><?= icon('plus') ?> Nueva Asignación</a>
        <a href="reportes.php" class="btn btn-ghost"><?= icon('chart') ?> Horas</a>
    
        <button id="theme-toggle" title="Cambiar tema">
        <svg class="icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
        <svg class="icon-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
    </button>
    </div>
</div>

<div class="page-body">

    <!-- Stats -->
    <div class="stat-grid">
        <?php
        $stats = [
            [$s['inst'],  'Instructores', 'teacher'],
            [$s['fichas'],'Fichas',       'graduation'],
            [$s['amb'],   'Ambientes',    'building'],
            [$s['asig'],  'Asignaciones', 'clipboard'],
            [$s['horas'], 'Horas',        'clock'],
        ];
        foreach($stats as [$v,$l,$ic]):
        ?>
        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon"><?= icon($ic) ?></div>
            </div>
            <div class="stat-value" data-val="<?= $v ?>">0</div>
            <div class="stat-label"><?= $l ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Grid -->
    <div class="db-grid">

        <!-- Izquierda -->
        <div>
            <!-- Ranking -->
            <div class="card">
                <div class="card-header">
                    <div class="card-header-left">
                        <?= icon('trophy') ?>
                        <div>
                            <div class="card-title">Ranking de Instructores</div>
                            <div class="card-subtitle">Por horas asignadas</div>
                        </div>
                    </div>
                    <span class="badge badge-gray"><?= count($top) ?> activos</span>
                </div>
                <?php if($top): ?>
                <?php
                $medals=['g1','g2','g3','','',''];
                foreach($top as $i=>$r):
                    $pct = $maxH>0 ? round($r['h']/$maxH*100) : 0;
                ?>
                <div class="rank-row">
                    <span class="rank-n <?= $medals[$i] ?>"><?= $i+1 ?></span>
                    <div class="rank-info">
                        <div class="rank-name"><?= htmlspecialchars(strtoupper($r['nombre'])) ?></div>
                        <div class="rank-bar"><div class="rank-fill" data-pct="<?= $pct ?>"></div></div>
                    </div>
                    <span class="rank-val"><?= $r['h'] ?><small>h</small></span>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <div style="padding:24px;text-align:center;color:var(--t3);font-size:.8rem;">Sin asignaciones registradas</div>
                <?php endif; ?>
            </div>

            <!-- Días -->
            <div class="card">
                <div class="card-header">
                    <div class="card-header-left">
                        <?= icon('chart') ?>
                        <div class="card-title">Sesiones por Día</div>
                    </div>
                </div>
                <?php
                $diasMap=['Lun'=>0,'Mar'=>0,'Mié'=>0,'Jue'=>0,'Vie'=>0];
                $map=['Lunes'=>'Lun','Martes'=>'Mar','Miércoles'=>'Mié','Jueves'=>'Jue','Viernes'=>'Vie'];
                foreach($dias as $d){ $k=$map[$d['d']]??null; if($k) $diasMap[$k]=(int)$d['n']; }
                $maxD=max($diasMap?:[1]);
                ?>
                <div class="dia-chart">
                    <?php foreach($diasMap as $dn=>$dv):
                        $ph = $maxD>0 ? max(4,round($dv/$maxD*90)) : 4;
                    ?>
                    <div class="dia-col">
                        <div class="dia-num"><?= $dv ?></div>
                        <div class="dia-wrap" style="height:90px;">
                            <div class="dia-fill" data-h="<?= $ph ?>"></div>
                        </div>
                        <div class="dia-lbl"><?= $dn ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Derecha -->
        <div class="r-col">

            <!-- Actividad -->
            <div class="card">
                <div class="card-header">
                    <div class="card-header-left">
                        <?= icon('clock') ?>
                        <div>
                            <div class="card-title">Actividad Reciente</div>
                            <div class="card-subtitle">Últimas asignaciones</div>
                        </div>
                    </div>
                    <span class="badge badge-green">Live</span>
                </div>
                <?php if($recientes): foreach($recientes as $r):
                    $am = strpos(strtolower($r['bloque']),'ma')!==false;
                    $c  = $am ? '#60a5fa' : '#fbbf24';
                ?>
                <div class="act-row">
                    <div class="act-pip" style="background:<?=$c?>"></div>
                    <div class="act-body">
                        <div class="act-name"><?= htmlspecialchars($r['inst']) ?></div>
                        <div class="act-meta"><?= htmlspecialchars(mb_substr($r['ficha'],0,28)) ?> · <?= htmlspecialchars($r['dia']) ?> · <?= $r['h'] ?>h</div>
                    </div>
                    <span class="badge <?= $am?'badge-blue':'badge-orange' ?>"><?= $am?'AM':'PM' ?></span>
                </div>
                <?php endforeach;
                else: ?>
                <div style="padding:20px;text-align:center;color:var(--t3);font-size:.78rem;">Sin actividad</div>
                <?php endif; ?>
            </div>

            <!-- Sistema -->
            <div class="card">
                <div class="card-header">
                    <div class="card-header-left">
                        <?= icon('database') ?>
                        <div class="card-title">Sistema</div>
                    </div>
                    <span class="badge badge-green">Online</span>
                </div>
                <?php
                $sys=[
                    ['Instructores',$s['inst'],'var(--g)'],
                    ['Fichas',$s['fichas'],'#60a5fa'],
                    ['Ambientes',$s['amb'],'#fbbf24'],
                    ['Horas totales',$s['horas'].'h','var(--g)'],
                ];
                foreach($sys as [$l,$v,$c]):?>
                <div class="sys-row">
                    <span class="sys-label"><span class="sys-dot" style="background:<?=$c?>"></span><?=$l?></span>
                    <span class="sys-val"><?=$v?></span>
                </div>
                <?php endforeach;?>
            </div>

            <!-- Accesos rápidos -->
            <div class="card">
                <div class="card-header">
                    <div class="card-header-left">
                        <?= icon('zap') ?>
                        <div class="card-title">Acceso Rápido</div>
                    </div>
                </div>
                <div class="qa-grid">
                    <?php
                    $qa=[
                        ['registro.php','register','Asignación'],
                        ['reportes.php','chart','Horas'],
                        ['matriz.php','calendar','Matriz'],
                        ['consulta.php','search','Consultar Horario'],
                        ['categorias.php','folder','Categorías'],
                        ['backup.php','backup','Backup'],
                    ];
                    foreach($qa as [$h,$ic,$n]):?>
                    <a href="<?=$h?>" class="qa-btn"><?=icon($ic)?><?=$n?></a>
                    <?php endforeach;?>
                </div>
            </div>

        </div>
    </div>
</div><!-- /page-body -->

<script>
function tick(){
    const n=new Date(),p=x=>String(x).padStart(2,'0');
    const el=document.getElementById('dash-clock');
    if(el) el.textContent=`${p(n.getHours())}:${p(n.getMinutes())}:${p(n.getSeconds())}`;
}
setInterval(tick,1000); tick();

function countUp(el,t,d=1000){
    const s=performance.now();
    (function f(ts){
        const p=Math.min((ts-s)/d,1),e=1-Math.pow(1-p,3);
        el.textContent=Math.floor(e*t);
        p<1?requestAnimationFrame(f):el.textContent=t;
    })(performance.now());
}
document.querySelectorAll('[data-val]').forEach(el=>countUp(el,parseInt(el.dataset.val)||0));

setTimeout(()=>{
    document.querySelectorAll('.rank-fill[data-pct]').forEach(el=>el.style.width=el.dataset.pct+'%');
    document.querySelectorAll('.dia-fill[data-h]').forEach(el=>el.style.height=el.dataset.h+'px');
},200);
</script>

<?php include '_layout_bot.php'; ?>
