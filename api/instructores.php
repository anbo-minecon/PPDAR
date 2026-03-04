<?php
// api/instructores.php — CRUD Instructores (SQLite)
require_once '../config/database.php';
apiHeaders();

$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];
$body   = getJsonBody();
$id     = (int)($_GET['id'] ?? 0);

switch ($method) {

    case 'GET':
        $stmt = $db->query("
            SELECT i.id, i.nombre,
                   COUNT(a.id)              AS total_sesiones,
                   COALESCE(SUM(a.horas_sesion), 0) AS horas_asignadas
            FROM instructores i
            LEFT JOIN asignaciones a ON a.instructor_id = i.id
            GROUP BY i.id, i.nombre
            ORDER BY i.nombre
        ");
        jsonResponse(['data' => $stmt->fetchAll()]);

    case 'POST':
        $nombre = trim(strtoupper($body['nombre'] ?? ''));
        if (!$nombre) jsonResponse(['error' => 'Nombre requerido'], 400);
        try {
            $stmt = $db->prepare("INSERT INTO instructores (nombre) VALUES (?)");
            $stmt->execute([$nombre]);
            jsonResponse(['message' => 'Instructor creado', 'id' => $db->lastInsertId()], 201);
        } catch (PDOException $e) {
            jsonResponse(['error' => 'Ya existe un instructor con ese nombre'], 409);
        }

    case 'PUT':
        $nombre = trim(strtoupper($body['nombre'] ?? ''));
        if (!$id || !$nombre) jsonResponse(['error' => 'ID y nombre requeridos'], 400);
        $db->prepare("UPDATE instructores SET nombre = ? WHERE id = ?")->execute([$nombre, $id]);
        jsonResponse(['message' => 'Instructor actualizado']);

    case 'DELETE':
        if (!$id) jsonResponse(['error' => 'ID requerido'], 400);
        $check = $db->prepare("SELECT COUNT(*) FROM asignaciones WHERE instructor_id = ?");
        $check->execute([$id]);
        if ($check->fetchColumn() > 0) {
            jsonResponse(['error' => 'No se puede eliminar: tiene asignaciones activas'], 409);
        }
        $db->prepare("DELETE FROM instructores WHERE id = ?")->execute([$id]);
        jsonResponse(['message' => 'Instructor eliminado']);

    default:
        jsonResponse(['error' => 'Metodo no permitido'], 405);
}
