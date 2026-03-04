<?php
// api/asignaciones.php — CRUD Asignaciones (SQLite)
require_once '../config/database.php';
apiHeaders();

$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];
$body   = getJsonBody();
$id     = (int)($_GET['id'] ?? 0);

switch ($method) {

    case 'GET':
        $where  = ['1=1'];
        $params = [];

        if (!empty($_GET['trimestre_id']))  { $where[] = 'a.trimestre_id = ?';  $params[] = (int)$_GET['trimestre_id']; }
        if (!empty($_GET['instructor_id'])) { $where[] = 'a.instructor_id = ?'; $params[] = (int)$_GET['instructor_id']; }
        if (!empty($_GET['ficha_id']))      { $where[] = 'a.ficha_id = ?';      $params[] = (int)$_GET['ficha_id']; }
        if (!empty($_GET['dia_id']))        { $where[] = 'a.dia_id = ?';        $params[] = (int)$_GET['dia_id']; }
        // Búsqueda por ID individual
        if ($id) { $where[] = 'a.id = ?'; $params[] = $id; }

        $sql = "
            SELECT a.id,
                   t.descripcion  AS trimestre,    a.trimestre_id,
                   i.nombre       AS instructor,   a.instructor_id,
                   f.codigo_sena  AS ficha_codigo, f.nombre AS ficha_nombre,
                   f.es_especial, a.ficha_id,
                   d.nombre       AS dia,          a.dia_id,
                   b.nombre       AS bloque,       a.bloque_id,
                   am.nombre      AS ambiente,     a.ambiente_id,
                   a.horas_sesion
            FROM asignaciones a
            JOIN trimestres      t  ON t.id  = a.trimestre_id
            JOIN instructores    i  ON i.id  = a.instructor_id
            JOIN fichas          f  ON f.id  = a.ficha_id
            JOIN dias_semana     d  ON d.id  = a.dia_id
            JOIN bloques_horario b  ON b.id  = a.bloque_id
            LEFT JOIN ambientes  am ON am.id = a.ambiente_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY i.nombre, a.dia_id, a.bloque_id
        ";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        jsonResponse(['data' => $stmt->fetchAll()]);

    case 'POST':
        $required = ['trimestre_id','instructor_id','ficha_id','dia_id','bloque_id','horas_sesion'];
        foreach ($required as $f) {
            if (empty($body[$f])) jsonResponse(['error' => "Campo requerido: $f"], 400);
        }

        // Detectar conflicto de horario
        $conflict = $db->prepare("
            SELECT COUNT(*) FROM asignaciones
            WHERE instructor_id=? AND dia_id=? AND bloque_id=? AND trimestre_id=?
        ");
        $conflict->execute([$body['instructor_id'], $body['dia_id'], $body['bloque_id'], $body['trimestre_id']]);
        if ($conflict->fetchColumn() > 0) {
            jsonResponse(['error' => 'Conflicto: el instructor ya tiene asignacion en ese dia y jornada'], 409);
        }

        $stmt = $db->prepare("
            INSERT INTO asignaciones
                (trimestre_id, instructor_id, ficha_id, dia_id, bloque_id, ambiente_id, horas_sesion)
            VALUES (?,?,?,?,?,?,?)
        ");
        $stmt->execute([
            $body['trimestre_id'],  $body['instructor_id'], $body['ficha_id'],
            $body['dia_id'],        $body['bloque_id'],
            $body['ambiente_id'] ?: null, $body['horas_sesion']
        ]);
        jsonResponse(['message' => 'Asignacion creada', 'id' => $db->lastInsertId()], 201);

    case 'PUT':
        if (!$id) jsonResponse(['error' => 'ID requerido'], 400);
        $db->prepare("
            UPDATE asignaciones
            SET trimestre_id=?, instructor_id=?, ficha_id=?,
                dia_id=?, bloque_id=?, ambiente_id=?, horas_sesion=?
            WHERE id=?
        ")->execute([
            $body['trimestre_id'],  $body['instructor_id'], $body['ficha_id'],
            $body['dia_id'],        $body['bloque_id'],
            $body['ambiente_id'] ?: null, $body['horas_sesion'], $id
        ]);
        jsonResponse(['message' => 'Asignacion actualizada']);

    case 'DELETE':
        if (!$id) jsonResponse(['error' => 'ID requerido'], 400);
        $db->prepare("DELETE FROM asignaciones WHERE id = ?")->execute([$id]);
        jsonResponse(['message' => 'Asignacion eliminada']);

    default:
        jsonResponse(['error' => 'Metodo no permitido'], 405);
}
