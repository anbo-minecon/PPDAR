<?php
// api/reportes.php — Reportes y datos para graficos (SQLite)
require_once '../config/database.php';
apiHeaders();

$db   = getDB();
$tipo = $_GET['tipo'] ?? 'resumen';
$tri  = (int)($_GET['trimestre_id'] ?? 1);
$instr = trim($_GET['instr'] ?? '');

// helper for instructor filtering: returns SQL fragment and params
function buildInstrFilter($instr) {
    if ($instr === '') return ['', []];
    // comma separated list or wildcard
    $parts = array_map('trim', explode(',', $instr));
    $conds = [];
    $params = [];
    foreach ($parts as $p) {
        if ($p === '') continue;
        if (strpos($p, '%') !== false) {
            $conds[] = 'i.nombre LIKE ?';
            $params[] = $p;
        } else {
            $conds[] = 'i.nombre = ?';
            $params[] = $p;
        }
    }
    if (!$conds) return ['', []];
    return [' AND (' . implode(' OR ', $conds) . ')', $params];
}

// Matriz de semanas efectivas 2026
$matrizSemanas = [
    1 => ['ENERO'=>[1=>0,2=>0,3=>0,4=>1,5=>1],'FEBRERO'=>[1=>4,2=>4,3=>4,4=>4,5=>4],'MARZO'=>[1=>4,2=>5,3=>4,4=>4,5=>4],'ABRIL'=>[1=>2,2=>2,3=>2,4=>1,5=>1]],
    2 => ['ABRIL'=>[1=>2,2=>2,3=>2,4=>2,5=>1],'MAYO'=>[1=>3,2=>4,3=>4,4=>4,5=>4],'JUNIO'=>[1=>2,2=>5,3=>4,4=>4,5=>4],'JULIO'=>[1=>1,2=>0,3=>1,4=>1,5=>1]],
    3 => ['JULIO'=>[1=>2,2=>3,3=>3,4=>3,5=>4],'AGOSTO'=>[1=>4,2=>4,3=>4,4=>4,5=>3],'SEPTIEMBRE'=>[1=>3,2=>4,3=>4,4=>3,5=>3]],
    4 => ['OCTUBRE'=>[1=>3,2=>4,3=>4,4=>5,5=>5],'NOVIEMBRE'=>[1=>3,2=>4,3=>4,4=>4,5=>4],'DICIEMBRE'=>[1=>1,2=>1,3=>2,4=>2,5=>2]],
];

switch ($tipo) {

    case 'instructores':
        $stmt = $db->prepare("SELECT id, nombre FROM instructores ORDER BY nombre");
        $stmt->execute();
        jsonResponse(['data' => $stmt->fetchAll()]);

    case 'resumen':
        // build filter
        list($instrFilter, $instrParams) = buildInstrFilter($instr);
        // stats separated to allow binding the parameter correctly
        if ($instrFilter) {
            $total_instructores = $db->prepare("SELECT COUNT(DISTINCT i.id) FROM instructores i
                JOIN asignaciones a ON a.instructor_id=i.id
                WHERE 1=1 $instrFilter");
            $total_instructores->execute($instrParams);
            $total_instructores = $total_instructores->fetchColumn();

            $total_asignaciones = $db->prepare("SELECT COUNT(*) FROM asignaciones a
                JOIN instructores i ON i.id=a.instructor_id
                WHERE 1=1 $instrFilter");
            $total_asignaciones->execute($instrParams);
            $total_asignaciones = $total_asignaciones->fetchColumn();

            $total_horas = $db->prepare("SELECT COALESCE(SUM(a.horas_sesion),0) FROM asignaciones a
                JOIN instructores i ON i.id=a.instructor_id
                WHERE 1=1 $instrFilter");
            $total_horas->execute($instrParams);
            $total_horas = $total_horas->fetchColumn();

        } else {
            $total_instructores = $db->query("SELECT COUNT(*) FROM instructores")->fetchColumn();
            $total_asignaciones = $db->query("SELECT COUNT(*) FROM asignaciones")->fetchColumn();
            $total_horas = $db->query("SELECT COALESCE(SUM(horas_sesion),0) FROM asignaciones")->fetchColumn();
        }
        $total_fichas = $db->query("SELECT COUNT(*) FROM fichas WHERE es_especial=0")->fetchColumn();
        $total_ambientes = $db->query("SELECT COUNT(*) FROM ambientes")->fetchColumn();
        jsonResponse(['data' => [
            'total_instructores' => $total_instructores,
            'total_fichas'       => $total_fichas,
            'total_ambientes'    => $total_ambientes,
            'total_asignaciones' => $total_asignaciones,
            'total_horas'        => $total_horas,
        ]]);

    case 'horas_instructor':
        $meses = $matrizSemanas[$tri] ?? [];
        list($instrFilter, $instrParams) = buildInstrFilter($instr);
        $sql = "SELECT i.nombre AS instructor, a.dia_id, a.horas_sesion
            FROM asignaciones a
            JOIN instructores i ON i.id = a.instructor_id
            WHERE a.trimestre_id = ? " . $instrFilter . "
            ORDER BY i.nombre";
        $stmt = $db->prepare($sql);
        $params = array_merge([$tri], $instrParams);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $horasPorInst = [];
        foreach ($rows as $r) {
            $inst = $r['instructor'];
            $dia  = (int)$r['dia_id'];
            $hs   = (int)($r['horas_sesion'] ?? 6);
            if (!isset($horasPorInst[$inst])) $horasPorInst[$inst] = 0;
            foreach ($meses as $semanas) {
                $horasPorInst[$inst] += $hs * ($semanas[$dia] ?? 0);
            }
        }
        arsort($horasPorInst);
        jsonResponse(['data' => [
            'labels' => array_keys($horasPorInst),
            'values' => array_values($horasPorInst),
        ]]);

    case 'por_dia':
        $stmt = $db->prepare("
            SELECT d.nombre AS dia, d.id AS dia_id,
                   COUNT(*) AS sesiones,
                   SUM(a.horas_sesion) AS horas
            FROM asignaciones a
            JOIN dias_semana d ON d.id = a.dia_id
            WHERE a.trimestre_id = ?
            GROUP BY d.id, d.nombre
            ORDER BY d.id
        ");
        $stmt->execute([$tri]);
        jsonResponse(['data' => $stmt->fetchAll()]);

    case 'uso_ambientes':
        list($instrFilter, $instrParams) = buildInstrFilter($instr);
        // if filtering by instructor, we need to join instructores
        $join = '';
        if ($instrFilter) {
            $join = ' JOIN instructores i ON i.id = a.instructor_id ';
        }
        $sql = "SELECT am.nombre AS ambiente, COUNT(a.id) AS sesiones
            FROM asignaciones a
            {$join}
            JOIN ambientes am ON am.id = a.ambiente_id
            WHERE a.trimestre_id = ?" . $instrFilter . "
            GROUP BY am.id, am.nombre
            ORDER BY sesiones DESC
            LIMIT 15";
        $stmt = $db->prepare($sql);
        $params = array_merge([$tri], $instrParams);
        $stmt->execute($params);
        jsonResponse(['data' => $stmt->fetchAll()]);

    case 'consolidado':
        $meses    = $matrizSemanas[$tri] ?? [];
        list($instrFilter, $instrParams) = buildInstrFilter($instr);
        $instStmt = $db->prepare("SELECT DISTINCT i.nombre AS instructor
            FROM asignaciones a
            JOIN instructores i ON i.id = a.instructor_id
            WHERE a.trimestre_id = ?" . $instrFilter . "
            ORDER BY i.nombre");
        $params1 = array_merge([$tri], $instrParams);
        $instStmt->execute($params1);
        $instructores = array_column($instStmt->fetchAll(), 'instructor');

        $asigStmt = $db->prepare("SELECT i.nombre AS instructor, a.dia_id, a.horas_sesion
            FROM asignaciones a
            JOIN instructores i ON i.id = a.instructor_id
            WHERE a.trimestre_id = ?" . $instrFilter);
        $params2 = array_merge([$tri], $instrParams);
        $asigStmt->execute($params2);
        $asigs = $asigStmt->fetchAll();

        $resultado = [];
        foreach ($instructores as $inst) {
            $row     = ['instructor' => $inst, 'total' => 0];
            $misAsigs = array_filter($asigs, fn($a) => $a['instructor'] === $inst);
            foreach ($meses as $mes => $semanas) {
                $hMes = 0;
                foreach ($misAsigs as $a) {
                    $hMes += (int)($a['horas_sesion'] ?? 6) * ($semanas[(int)$a['dia_id']] ?? 0);
                }
                $row[$mes]     = $hMes;
                $row['total'] += $hMes;
            }
            $resultado[] = $row;
        }
        jsonResponse(['data' => $resultado, 'meses' => array_keys($meses)]);

    case 'horario_instructor':
        $instId = (int)($_GET['instructor_id'] ?? 0);
        if (!$instId) jsonResponse(['error' => 'instructor_id requerido'], 400);
        $stmt = $db->prepare("
            SELECT d.nombre AS dia, d.id AS dia_id,
                   b.nombre AS bloque, b.id AS bloque_id,
                   f.nombre AS programa_formacion, f.codigo_sena,
                   am.nombre AS ambiente, a.horas_sesion
            FROM asignaciones a
            JOIN dias_semana     d  ON d.id  = a.dia_id
            JOIN bloques_horario b  ON b.id  = a.bloque_id
            JOIN fichas          f  ON f.id  = a.ficha_id
            LEFT JOIN ambientes  am ON am.id = a.ambiente_id
            WHERE a.instructor_id = ? AND a.trimestre_id = ?
            ORDER BY a.dia_id, a.bloque_id
        ");
        $stmt->execute([$instId, $tri]);
        jsonResponse(['data' => $stmt->fetchAll()]);

    case 'horario_ficha':
        $fichaId = (int)($_GET['ficha_id'] ?? 0);
        if (!$fichaId) jsonResponse(['error' => 'programa_formacion_id requerido'], 400);
        $stmt = $db->prepare("
            SELECT d.nombre AS dia, d.id AS dia_id,
                   b.nombre AS bloque, b.id AS bloque_id,
                   i.nombre AS instructor,
                   am.nombre AS ambiente, a.horas_sesion
            FROM asignaciones a
            JOIN dias_semana     d  ON d.id  = a.dia_id
            JOIN bloques_horario b  ON b.id  = a.bloque_id
            JOIN instructores    i  ON i.id  = a.instructor_id
            LEFT JOIN ambientes  am ON am.id = a.ambiente_id
            WHERE a.ficha_id = ? AND a.trimestre_id = ?
            ORDER BY a.dia_id, a.bloque_id
        ");
        $stmt->execute([$fichaId, $tri]);
        jsonResponse(['data' => $stmt->fetchAll()]);

    default:
        jsonResponse(['error' => 'Tipo de reporte invalido'], 400);
}
