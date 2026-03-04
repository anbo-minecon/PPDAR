<?php
// api/ambientes.php — CRUD Ambientes (SQLite)
require_once '../config/database.php';
apiHeaders();

$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];
$body   = getJsonBody();
$id     = (int)($_GET['id'] ?? 0);

switch ($method) {

    case 'GET':
        $stmt = $db->query("
            SELECT am.id, am.nombre, COUNT(a.id) AS total_usos
            FROM ambientes am
            LEFT JOIN asignaciones a ON a.ambiente_id = am.id
            GROUP BY am.id, am.nombre
            ORDER BY am.nombre
        ");
        jsonResponse(['data' => $stmt->fetchAll()]);

    case 'POST':
        $nombre = trim(strtoupper($body['nombre'] ?? ''));
        if (!$nombre) jsonResponse(['error' => 'Nombre requerido'], 400);
        try {
            $db->prepare("INSERT INTO ambientes (nombre) VALUES (?)")->execute([$nombre]);
            jsonResponse(['message' => 'Ambiente creado', 'id' => $db->lastInsertId()], 201);
        } catch (PDOException $e) {
            jsonResponse(['error' => 'Ya existe un ambiente con ese nombre'], 409);
        }

    case 'PUT':
        $nombre = trim(strtoupper($body['nombre'] ?? ''));
        if (!$id || !$nombre) jsonResponse(['error' => 'ID y nombre requeridos'], 400);
        $db->prepare("UPDATE ambientes SET nombre=? WHERE id=?")->execute([$nombre, $id]);
        jsonResponse(['message' => 'Ambiente actualizado']);

    case 'DELETE':
        if (!$id) jsonResponse(['error' => 'ID requerido'], 400);
        $check = $db->prepare("SELECT COUNT(*) FROM asignaciones WHERE ambiente_id = ?");
        $check->execute([$id]);
        if ($check->fetchColumn() > 0) {
            jsonResponse(['error' => 'No se puede eliminar: tiene asignaciones activas'], 409);
        }
        $db->prepare("DELETE FROM ambientes WHERE id = ?")->execute([$id]);
        jsonResponse(['message' => 'Ambiente eliminado']);

    default:
        jsonResponse(['error' => 'Metodo no permitido'], 405);
}
