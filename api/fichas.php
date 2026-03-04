<?php
// api/fichas.php — CRUD Fichas (SQLite)
require_once '../config/database.php';
apiHeaders();

$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];
$body   = getJsonBody();
$id     = (int)($_GET['id'] ?? 0);

switch ($method) {

    case 'GET':
        $stmt = $db->query("
            SELECT f.id, f.codigo_sena, f.nombre, f.es_especial,
                   COUNT(a.id) AS total_sesiones
            FROM fichas f
            LEFT JOIN asignaciones a ON a.ficha_id = f.id
            GROUP BY f.id
            ORDER BY f.nombre
        ");
        jsonResponse(['data' => $stmt->fetchAll()]);

    case 'POST':
        $nombre      = trim(strtoupper($body['nombre'] ?? ''));
        $codigo_sena = trim($body['codigo_sena'] ?? '') ?: null;
        $es_especial = (int)($body['es_especial'] ?? 0);
        if (!$nombre) jsonResponse(['error' => 'Nombre requerido'], 400);
        try {
            $stmt = $db->prepare("INSERT INTO fichas (codigo_sena, nombre, es_especial) VALUES (?, ?, ?)");
            $stmt->execute([$codigo_sena, $nombre, $es_especial]);
            jsonResponse(['message' => 'Ficha creada', 'id' => $db->lastInsertId()], 201);
        } catch (PDOException $e) {
            jsonResponse(['error' => 'Error al crear la ficha: ' . $e->getMessage()], 409);
        }

    case 'PUT':
        $nombre      = trim(strtoupper($body['nombre'] ?? ''));
        $codigo_sena = trim($body['codigo_sena'] ?? '') ?: null;
        $es_especial = (int)($body['es_especial'] ?? 0);
        if (!$id || !$nombre) jsonResponse(['error' => 'ID y nombre requeridos'], 400);
        $db->prepare("UPDATE fichas SET codigo_sena=?, nombre=?, es_especial=? WHERE id=?")
           ->execute([$codigo_sena, $nombre, $es_especial, $id]);
        jsonResponse(['message' => 'Ficha actualizada']);

    case 'DELETE':
        if (!$id) jsonResponse(['error' => 'ID requerido'], 400);
        $check = $db->prepare("SELECT COUNT(*) FROM asignaciones WHERE ficha_id = ?");
        $check->execute([$id]);
        if ($check->fetchColumn() > 0) {
            jsonResponse(['error' => 'No se puede eliminar: tiene asignaciones activas'], 409);
        }
        $db->prepare("DELETE FROM fichas WHERE id = ?")->execute([$id]);
        jsonResponse(['message' => 'Ficha eliminada']);

    default:
        jsonResponse(['error' => 'Metodo no permitido'], 405);
}
