<?php
// api/categorias.php — CRUD Categorías + asignaciones (SQLite)
require_once '../config/database.php';
apiHeaders();

$db     = getDB();
migrateCategoriasIfNeeded($db);

$method = $_SERVER['REQUEST_METHOD'];
$body   = getJsonBody();
$id     = (int)($_GET['id'] ?? 0);
$action = $_GET['action'] ?? '';

// ─────────────────────────────────────────────────────────────
// GET /api/categorias.php
//   ?instructor_id=X   → categorías de un instructor
//   ?ficha_id=X        → categorías de una ficha
//   ?ambiente_id=X     → categorías de un ambiente
//   ?para_instructor=X → fichas+ambientes filtradas para ese instructor
//   (sin param)        → todas las categorías con conteos
// ─────────────────────────────────────────────────────────────
if ($method === 'GET') {

    // Fichas y ambientes compatibles con un instructor (auto-filtro)
    if (!empty($_GET['para_instructor'])) {
        $instId = (int)$_GET['para_instructor'];

        // Categorías del instructor
        $cats = $db->prepare("
            SELECT categoria_id FROM instructor_categorias WHERE instructor_id = ?
        ");
        $cats->execute([$instId]);
        $catIds = array_column($cats->fetchAll(), 'categoria_id');

        if (empty($catIds)) {
            // Sin categoría asignada → devolver todo
            $fichas   = $db->query("SELECT id, codigo_sena, nombre, es_especial FROM fichas ORDER BY nombre")->fetchAll();
            $ambientes = $db->query("SELECT id, nombre FROM ambientes ORDER BY nombre")->fetchAll();
        } else {
            $ph = implode(',', array_fill(0, count($catIds), '?'));
            $fichasStmt = $db->prepare("
                SELECT DISTINCT f.id, f.codigo_sena, f.nombre, f.es_especial
                FROM fichas f
                JOIN ficha_categorias fc ON fc.ficha_id = f.id
                WHERE fc.categoria_id IN ($ph)
                ORDER BY f.nombre
            ");
            $fichasStmt->execute($catIds);
            $fichas = $fichasStmt->fetchAll();

            $ambStmt = $db->prepare("
                SELECT DISTINCT a.id, a.nombre
                FROM ambientes a
                JOIN ambiente_categorias ac ON ac.ambiente_id = a.id
                WHERE ac.categoria_id IN ($ph)
                ORDER BY a.nombre
            ");
            $ambStmt->execute($catIds);
            $ambientes = $ambStmt->fetchAll();
        }

        jsonResponse([
            'instructor_id' => $instId,
            'categorias'    => $catIds,
            'fichas'        => $fichas,
            'ambientes'     => $ambientes,
            'filtrado'      => !empty($catIds),
        ]);
    }

    // Categorías de un instructor específico
    if (!empty($_GET['instructor_id'])) {
        $stmt = $db->prepare("
            SELECT c.id, c.nombre, c.color
            FROM categorias c
            JOIN instructor_categorias ic ON ic.categoria_id = c.id
            WHERE ic.instructor_id = ?
        ");
        $stmt->execute([(int)$_GET['instructor_id']]);
        jsonResponse(['data' => $stmt->fetchAll()]);
    }

    // Categorías de una ficha
    if (!empty($_GET['ficha_id'])) {
        $stmt = $db->prepare("
            SELECT c.id, c.nombre, c.color
            FROM categorias c
            JOIN ficha_categorias fc ON fc.categoria_id = c.id
            WHERE fc.ficha_id = ?
        ");
        $stmt->execute([(int)$_GET['ficha_id']]);
        jsonResponse(['data' => $stmt->fetchAll()]);
    }

    // Todas las categorías con conteos y miembros
    $cats = $db->query("
        SELECT
            c.id, c.nombre, c.color,
            (SELECT COUNT(*) FROM instructor_categorias ic WHERE ic.categoria_id = c.id) AS n_instructores,
            (SELECT COUNT(*) FROM ficha_categorias    fc WHERE fc.categoria_id = c.id)   AS n_fichas,
            (SELECT COUNT(*) FROM ambiente_categorias ac WHERE ac.categoria_id = c.id)   AS n_ambientes
        FROM categorias c
        ORDER BY c.nombre
    ")->fetchAll();

    // Añadir listas de miembros para la vista de gestión
    foreach ($cats as &$cat) {
        $instStmt = $db->prepare("
            SELECT i.id, i.nombre FROM instructores i
            JOIN instructor_categorias ic ON ic.instructor_id = i.id
            WHERE ic.categoria_id = ? ORDER BY i.nombre
        ");
        $instStmt->execute([$cat['id']]);
        $cat['instructores'] = $instStmt->fetchAll();

        $fichStmt = $db->prepare("
            SELECT f.id, f.nombre, f.codigo_sena FROM fichas f
            JOIN ficha_categorias fc ON fc.ficha_id = f.id
            WHERE fc.categoria_id = ? ORDER BY f.nombre
        ");
        $fichStmt->execute([$cat['id']]);
        $cat['fichas'] = $fichStmt->fetchAll();

        $ambStmt = $db->prepare("
            SELECT a.id, a.nombre FROM ambientes a
            JOIN ambiente_categorias ac ON ac.ambiente_id = a.id
            WHERE ac.categoria_id = ? ORDER BY a.nombre
        ");
        $ambStmt->execute([$cat['id']]);
        $cat['ambientes'] = $ambStmt->fetchAll();
    }
    unset($cat);

    jsonResponse(['data' => $cats]);
}

// ─────────────────────────────────────────────────────────────
// POST — Crear categoría  |  Asignar/desasignar miembro
// ─────────────────────────────────────────────────────────────
if ($method === 'POST') {

    // Asignar un elemento a una categoría
    if ($action === 'asignar') {
        $catId  = (int)($body['categoria_id'] ?? 0);
        $tipo   = $body['tipo']   ?? '';  // instructor | ficha | ambiente
        $itemId = (int)($body['item_id'] ?? 0);
        if (!$catId || !$tipo || !$itemId) jsonResponse(['error' => 'Faltan parámetros'], 400);

        $tablas = [
            'instructor' => 'instructor_categorias',
            'ficha'      => 'ficha_categorias',
            'ambiente'   => 'ambiente_categorias',
        ];
        $cols = [
            'instructor' => 'instructor_id',
            'ficha'      => 'ficha_id',
            'ambiente'   => 'ambiente_id',
        ];
        if (!isset($tablas[$tipo])) jsonResponse(['error' => 'Tipo inválido'], 400);

        $tabla = $tablas[$tipo];
        $col   = $cols[$tipo];
        try {
            $db->prepare("INSERT OR IGNORE INTO $tabla ($col, categoria_id) VALUES (?, ?)")
               ->execute([$itemId, $catId]);
            jsonResponse(['message' => 'Asignado']);
        } catch (PDOException $e) {
            jsonResponse(['error' => $e->getMessage()], 500);
        }
    }

    // Crear nueva categoría
    $nombre = trim(strtoupper($body['nombre'] ?? ''));
    $color  = $body['color'] ?? '#39A900';
    if (!$nombre) jsonResponse(['error' => 'Nombre requerido'], 400);
    try {
        $db->prepare("INSERT INTO categorias (nombre, color) VALUES (?, ?)")->execute([$nombre, $color]);
        jsonResponse(['message' => 'Categoría creada', 'id' => $db->lastInsertId()], 201);
    } catch (PDOException $e) {
        jsonResponse(['error' => 'Ya existe una categoría con ese nombre'], 409);
    }
}

// ─────────────────────────────────────────────────────────────
// PUT — Editar categoría
// ─────────────────────────────────────────────────────────────
if ($method === 'PUT') {
    if (!$id) jsonResponse(['error' => 'ID requerido'], 400);
    $nombre = trim(strtoupper($body['nombre'] ?? ''));
    $color  = $body['color'] ?? '#39A900';
    if (!$nombre) jsonResponse(['error' => 'Nombre requerido'], 400);
    $db->prepare("UPDATE categorias SET nombre = ?, color = ? WHERE id = ?")->execute([$nombre, $color, $id]);
    jsonResponse(['message' => 'Categoría actualizada']);
}

// ─────────────────────────────────────────────────────────────
// DELETE — Eliminar categoría  |  Desasignar miembro
// ─────────────────────────────────────────────────────────────
if ($method === 'DELETE') {

    // Desasignar un elemento
    if ($action === 'desasignar') {
        $catId  = (int)($_GET['categoria_id'] ?? 0);
        $tipo   = $_GET['tipo']    ?? '';
        $itemId = (int)($_GET['item_id'] ?? 0);
        if (!$catId || !$tipo || !$itemId) jsonResponse(['error' => 'Faltan parámetros'], 400);
        $tablas = ['instructor'=>'instructor_categorias','ficha'=>'ficha_categorias','ambiente'=>'ambiente_categorias'];
        $cols   = ['instructor'=>'instructor_id','ficha'=>'ficha_id','ambiente'=>'ambiente_id'];
        if (!isset($tablas[$tipo])) jsonResponse(['error' => 'Tipo inválido'], 400);
        $db->prepare("DELETE FROM {$tablas[$tipo]} WHERE {$cols[$tipo]} = ? AND categoria_id = ?")
           ->execute([$itemId, $catId]);
        jsonResponse(['message' => 'Desasignado']);
    }

    // Eliminar categoría completa (ON DELETE CASCADE limpia las relaciones)
    if (!$id) jsonResponse(['error' => 'ID requerido'], 400);
    $db->prepare("DELETE FROM categorias WHERE id = ?")->execute([$id]);
    jsonResponse(['message' => 'Categoría eliminada']);
}

jsonResponse(['error' => 'Método no permitido'], 405);
