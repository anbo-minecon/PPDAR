<?php
$pageTitle  = 'Matriz Académica';
$pageScript = 'matriz.js';
include '_layout_top.php';

$matriz = [
    1 => ['ENERO'=>[1=>0,2=>0,3=>0,4=>1,5=>1],'FEBRERO'=>[1=>4,2=>4,3=>4,4=>4,5=>4],'MARZO'=>[1=>4,2=>5,3=>4,4=>4,5=>4],'ABRIL'=>[1=>2,2=>2,3=>2,4=>1,5=>1]],
    2 => ['ABRIL'=>[1=>2,2=>2,3=>2,4=>2,5=>1],'MAYO'=>[1=>3,2=>4,3=>4,4=>4,5=>4],'JUNIO'=>[1=>2,2=>5,3=>4,4=>4,5=>4],'JULIO'=>[1=>1,2=>0,3=>1,4=>1,5=>1]],
    3 => ['JULIO'=>[1=>2,2=>3,3=>3,4=>3,5=>4],'AGOSTO'=>[1=>4,2=>4,3=>4,4=>4,5=>3],'SEPTIEMBRE'=>[1=>3,2=>4,3=>4,4=>3,5=>3]],
    4 => ['OCTUBRE'=>[1=>3,2=>4,3=>4,4=>5,5=>5],'NOVIEMBRE'=>[1=>3,2=>4,3=>4,4=>4,5=>4],'DICIEMBRE'=>[1=>1,2=>1,3=>2,4=>2,5=>2]],
];
$diasNom  = ['Lun','Mar','Mié','Jue','Vie'];
?>

<div class="topbar">
    <h1><?= icon('calendar','icon icon-md') ?> Matriz Académica 2026</h1>
    <div class="topbar-actions no-print">
        <button id="theme-toggle" title="Cambiar tema">
            <svg class="icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
            <svg class="icon-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>
        <button class="btn btn-blue" onclick="window.print()"><?= icon('print') ?> Imprimir</button>
    </div>
</div>

<div class="mtz-tabs no-print">
    <button class="mtz-tab active" onclick="switchTab(this,'tab-semanas')"><?= icon('calendar') ?> Semanas Efectivas</button>
    <button class="mtz-tab"        onclick="switchTab(this,'tab-instructor')"><?= icon('teacher') ?> Horas por Instructor</button>
    <button class="mtz-tab"        onclick="switchTab(this,'tab-anual')"><?= icon('chart') ?> Resumen Anual</button>
</div>

<div class="page-body">

<!-- TAB 1: Semanas -->
<div id="tab-semanas">
    <div class="alert alert-info no-print" style="margin-bottom:20px;">
        <?= icon('info') ?> Verde ≥ 4 semanas | Naranja 1-3 | Gris = sin clase
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:16px;">
    <?php
    $coloresTri = ['','var(--g)','var(--blue-mid)','var(--orange)','var(--purple)'];
    foreach ($matriz as $numTri => $meses):
        $total=[1=>0,2=>0,3=>0,4=>0,5=>0];
        foreach($meses as $s) for($d=1;$d<=5;$d++) $total[$d]+=$s[$d];
        $nomTri=['','I','II','III','IV'][$numTri];
    ?>
    <div class="card" style="padding:0;overflow:hidden;">
        <div style="background:<?=$coloresTri[$numTri]?>;color:white;padding:12px 16px;display:flex;align-items:center;gap:8px;">
            <?= icon('calendar','icon icon-sm') ?>
            <strong>Trimestre <?=$nomTri?></strong>
            <span style="margin-left:auto;opacity:.75;font-size:.72rem;"><?=implode(', ',array_keys($meses))?></span>
        </div>
        <div class="table-wrapper">
            <table>
                <thead><tr>
                    <th style="text-align:left;">Mes</th>
                    <?php foreach($diasNom as $d): ?><th><?=$d?></th><?php endforeach; ?>
                    <th>Total</th>
                </tr></thead>
                <tbody>
                <?php foreach($meses as $mes => $semanas): $sumMes=array_sum($semanas); ?>
                <tr>
                    <td style="text-align:left;font-weight:700;font-size:.8rem;background:var(--bg2);"><?=$mes?></td>
                    <?php for($d=1;$d<=5;$d++):
                        $v=$semanas[$d];
                        $c=$v==0?'var(--bd)':($v>=4?'var(--g)':'var(--orange)');
                    ?>
                    <td><strong style="color:<?=$c?>;font-size:.9rem;"><?=$v?></strong></td>
                    <?php endfor; ?>
                    <td style="font-weight:700;background:var(--bg2);"><?=$sumMes?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background:var(--g-dim);">
                        <td style="font-weight:800;text-align:left;color:var(--blue);">TOTAL</td>
                        <?php for($d=1;$d<=5;$d++): ?>
                        <td style="font-weight:800;color:var(--g);"><?=$total[$d]?></td>
                        <?php endfor; ?>
                        <td style="font-weight:800;color:var(--blue);"><?=array_sum($total)?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php $t=array_sum($total); ?>
        <div style="padding:9px 16px;font-size:.72rem;color:var(--t3);background:var(--bg2);display:flex;gap:16px;">
            <span>Sem-día: <strong style="color:var(--blue);"><?=$t?></strong></span>
            <span>6h: <strong style="color:var(--g);"><?=$t*6?>h</strong></span>
            <span>3h: <strong style="color:var(--orange);"><?=$t*3?>h</strong></span>
        </div>
    </div>
    <?php endforeach; ?>
    </div>
</div>

<!-- TAB 2: Horas por instructor (dinámico) -->
<div id="tab-instructor" style="display:none;">
    <div class="card no-print" style="margin-bottom:16px;">
        <div class="card-title"><?= icon('filter') ?> Filtros</div>
        <div class="form-grid">
            <div class="form-group">
                <label>Trimestre</label>
                <select id="mtz-trimestre">
                    <option value="1">Trimestre I</option>
                    <option value="2">Trimestre II</option>
                    <option value="3">Trimestre III</option>
                    <option value="4">Trimestre IV</option>
                </select>
            </div>
            <div class="form-group">
                <label>Instructor (vacío = todos)</label>
                <input type="text" id="mtz-instructor" list="mtz-dl-inst" placeholder="Todos los instructores...">
                <datalist id="mtz-dl-inst"></datalist>
            </div>
            <div class="form-group" style="align-self:flex-end;">
                <button class="btn btn-blue" id="btn-mtz-buscar"><?= icon('search') ?> Consultar</button>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-title" id="mtz-tabla-titulo"><?= icon('teacher') ?> Horas trabajadas por instructor</div>
        <div id="area-mtz-tabla" style="text-align:center;padding:40px;color:var(--t3);">
            <?= icon('arrow-right','icon icon-lg') ?>
            <div style="font-size:.85rem;margin-top:10px;">Selecciona un trimestre y haz clic en Consultar</div>
        </div>
    </div>
</div>

<!-- TAB 3: Resumen anual estático -->
<div id="tab-anual" style="display:none;">
    <div class="card">
        <div class="card-title"><?= icon('chart') ?> Resumen Anual 2026</div>
        <div class="table-wrapper">
            <table>
                <thead><tr>
                    <th style="text-align:left;">Trimestre</th>
                    <th style="text-align:left;">Meses</th>
                    <?php foreach($diasNom as $d): ?><th><?=$d?></th><?php endforeach; ?>
                    <th>Total sem-día</th>
                    <th>Horas máx. (6h)</th>
                </tr></thead>
                <tbody>
                <?php
                $totalAnual=[1=>0,2=>0,3=>0,4=>0,5=>0];
                foreach($matriz as $numTri => $meses):
                    $tot=[1=>0,2=>0,3=>0,4=>0,5=>0];
                    foreach($meses as $s) for($d=1;$d<=5;$d++) $tot[$d]+=$s[$d];
                    for($d=1;$d<=5;$d++) $totalAnual[$d]+=$tot[$d];
                    $sumTot=array_sum($tot);
                ?>
                <tr>
                    <td style="text-align:left;">
                        <span style="display:inline-flex;align-items:center;gap:7px;">
                            <span style="width:10px;height:10px;border-radius:50%;background:<?=$coloresTri[$numTri]?>;display:inline-block;"></span>
                            <strong>Trimestre <?=['','I','II','III','IV'][$numTri]?></strong>
                        </span>
                    </td>
                    <td style="text-align:left;font-size:.78rem;color:var(--t3);"><?=implode(', ',array_keys($meses))?></td>
                    <?php for($d=1;$d<=5;$d++): ?>
                    <td style="font-weight:600;"><?=$tot[$d]?></td>
                    <?php endfor; ?>
                    <td style="font-weight:800;color:var(--blue);"><?=$sumTot?></td>
                    <td style="font-weight:800;color:var(--g);"><?=$sumTot*6?>h</td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background:var(--g-dim);">
                        <td colspan="2" style="font-weight:800;text-align:left;color:var(--blue);">TOTAL ANUAL</td>
                        <?php for($d=1;$d<=5;$d++): ?>
                        <td style="font-weight:800;"><?=$totalAnual[$d]?></td>
                        <?php endfor; ?>
                        <td style="font-weight:800;color:var(--blue);"><?=array_sum($totalAnual)?></td>
                        <td style="font-weight:800;color:var(--g);"><?=array_sum($totalAnual)*6?>h</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<style>
.mtz-tabs { display:flex; gap:4px; margin-bottom:20px; background:var(--bg1); padding:6px;
            border-radius:var(--radius); border:1px solid var(--bd); width:fit-content; }
.mtz-tab  { display:inline-flex; align-items:center; gap:6px; padding:8px 18px; border:none;
            background:transparent; border-radius:var(--radius-sm); cursor:pointer; font-size:.82rem;
            font-weight:600; color:var(--t3); font-family:var(--font); transition:var(--t); }
.mtz-tab:hover  { background:var(--bg2); color:var(--t); }
.mtz-tab.active { background:var(--blue); color:white; box-shadow:var(--shadow-sm); }
.tabla-horas thead th { font-size:.65rem; padding:6px 5px; }
.tabla-horas td { font-size:.8rem; }
.tabla-horas td.cel-cero { color:var(--bd); }
.tabla-horas td.cel-alto { color:var(--g); font-weight:700; }
</style>

<script>
const MATRIZ_SEMANAS = <?= json_encode($matriz) ?>;
function switchTab(btn, tabId) {
    document.querySelectorAll('.mtz-tab').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('#tab-semanas,#tab-instructor,#tab-anual').forEach(t=>t.style.display='none');
    btn.classList.add('active');
    document.getElementById(tabId).style.display='block';
}
</script>
</div><!-- /page-body -->

<?php include '_layout_bot.php'; ?>
