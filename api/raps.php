<?php
// api/raps.php — CRUD Biblioteca de RAPs (SQLite)
// La tabla raps ya se crea en el esquema principal sqlite
require_once '../config/database.php';
apiHeaders();

$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];
$body   = getJsonBody();
$id     = (int)($_GET['id'] ?? 0);

// Crear tabla si no existe (por si se usó BD antigua)
$db->exec("CREATE TABLE IF NOT EXISTS raps (
    id        INTEGER PRIMARY KEY AUTOINCREMENT,
    ficha_id  INTEGER NOT NULL,
    fase      TEXT    NOT NULL,
    texto     TEXT    NOT NULL,
    creado_en TEXT    DEFAULT (datetime('now','localtime')),
    FOREIGN KEY (ficha_id) REFERENCES fichas(id) ON DELETE CASCADE
)");

switch ($method) {

    case 'GET':
        $where  = ['1=1'];
        $params = [];
        if (!empty($_GET['ficha_id'])) { $where[] = 'r.ficha_id = ?'; $params[] = (int)$_GET['ficha_id']; }
        if (!empty($_GET['fase']))     { $where[] = 'r.fase = ?';     $params[] = $_GET['fase']; }

        $stmt = $db->prepare("
            SELECT r.id, f.nombre AS ficha, f.codigo_sena, r.fase, r.texto, r.creado_en
            FROM raps r
            JOIN fichas f ON f.id = r.ficha_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY f.nombre, r.fase, r.id
        ");
        $stmt->execute($params);
        jsonResponse(['data' => $stmt->fetchAll()]);

    case 'POST':
        if (empty($body['ficha_id']) || empty($body['fase']) || empty($body['texto'])) {
            jsonResponse(['error' => 'ficha_id, fase y texto son requeridos'], 400);
        }
        $stmt = $db->prepare("INSERT INTO raps (ficha_id, fase, texto) VALUES (?,?,?)");
        $stmt->execute([$body['ficha_id'], $body['fase'], trim($body['texto'])]);
        jsonResponse(['message' => 'RAP guardado', 'id' => $db->lastInsertId()], 201);

    case 'PUT':
        if (!$id) jsonResponse(['error' => 'ID requerido'], 400);
        $db->prepare("UPDATE raps SET fase=?, texto=? WHERE id=?")
           ->execute([$body['fase'], trim($body['texto']), $id]);
        jsonResponse(['message' => 'RAP actualizado']);

    case 'DELETE':
        if (!$id) jsonResponse(['error' => 'ID requerido'], 400);
        $db->prepare("DELETE FROM raps WHERE id = ?")->execute([$id]);
        jsonResponse(['message' => 'RAP eliminado']);

    default:
        jsonResponse(['error' => 'Metodo no permitido'], 405);
}
