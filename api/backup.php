<?php
// api/backup.php — Backup y restauración (SQLite)
// SQLite NO tiene: TRUNCATE, SET FOREIGN_KEY_CHECKS, backtick identifiers
require_once '../config/database.php';
apiHeaders();

$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'export';

// ─────────────────────────────────────────────────────────────
// EXPORT
// ─────────────────────────────────────────────────────────────
if ($method === 'GET' && $action === 'export') {
    $formato = $_GET['formato'] ?? 'json';

    // ── JSON ──────────────────────────────────────────────────
    if ($formato === 'json') {
        $backup = [
            'version'      => '2.0-sqlite',
            'generado_en'  => date('Y-m-d H:i:s'),
            'instructores' => $db->query("SELECT * FROM instructores ORDER BY nombre")->fetchAll(),
            'fichas'       => $db->query("SELECT * FROM fichas ORDER BY nombre")->fetchAll(),
            'ambientes'    => $db->query("SELECT * FROM ambientes ORDER BY nombre")->fetchAll(),
            'trimestres'   => $db->query("SELECT * FROM trimestres")->fetchAll(),
            'dias_semana'  => $db->query("SELECT * FROM dias_semana")->fetchAll(),
            'bloques'      => $db->query("SELECT * FROM bloques_horario")->fetchAll(),
            'asignaciones' => $db->query("SELECT * FROM asignaciones ORDER BY trimestre_id, instructor_id")->fetchAll(),
        ];
        try {
            $backup['raps'] = $db->query("SELECT * FROM raps ORDER BY ficha_id, fase")->fetchAll();
        } catch (Exception $e) { $backup['raps'] = []; }

        header('Content-Disposition: attachment; filename="SENA_BACKUP_' . date('Ymd_His') . '.json"');
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($backup, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    // ── SQL (compatible SQLite) ────────────────────────────────
    if ($formato === 'sql') {
        header('Content-Disposition: attachment; filename="SENA_BACKUP_' . date('Ymd_His') . '_sqlite.sql"');
        header('Content-Type: text/plain; charset=utf-8');

        $tablas = ['instructores','fichas','ambientes','trimestres',
                   'dias_semana','bloques_horario','asignaciones'];

        echo "-- SIGAF — Backup SQLite generado: " . date('Y-m-d H:i:s') . "\n";
        echo "PRAGMA foreign_keys = OFF;\n";
        echo "BEGIN TRANSACTION;\n\n";

        foreach ($tablas as $tabla) {
            $rows = $db->query("SELECT * FROM $tabla")->fetchAll();
            if (!$rows) continue;
            echo "-- Tabla: $tabla\n";
            echo "DELETE FROM $tabla;\n";
            $cols = implode(', ', array_keys($rows[0]));
            foreach ($rows as $row) {
                $vals = implode(', ', array_map(fn($v) =>
                    $v === null ? 'NULL' : "'" . str_replace("'", "''", (string)$v) . "'",
                    array_values($row)
                ));
                echo "INSERT INTO $tabla ($cols) VALUES ($vals);\n";
            }
            echo "\n";
        }

        // RAPs
        try {
            $raps = $db->query("SELECT * FROM raps ORDER BY id")->fetchAll();
            if ($raps) {
                echo "-- Tabla: raps\n";
                echo "DELETE FROM raps;\n";
                $cols = implode(', ', array_keys($raps[0]));
                foreach ($raps as $r) {
                    $vals = implode(', ', array_map(fn($v) =>
                        $v === null ? 'NULL' : "'" . str_replace("'", "''", (string)$v) . "'",
                        array_values($r)
                    ));
                    echo "INSERT INTO raps ($cols) VALUES ($vals);\n";
                }
                echo "\n";
            }
        } catch (Exception $e) {}

        // Resetear contadores autoincrement
        echo "-- Resetear secuencias autoincrement\n";
        foreach (array_merge($tablas, ['raps']) as $t) {
            echo "DELETE FROM sqlite_sequence WHERE name = '$t';\n";
        }

        echo "\nCOMMIT;\n";
        echo "PRAGMA foreign_keys = ON;\n";
        exit;
    }

    jsonResponse(['error' => 'Formato no soportado. Use json o sql'], 400);
}

// ─────────────────────────────────────────────────────────────
// IMPORT
// ─────────────────────────────────────────────────────────────
if ($method === 'POST' && $action === 'import') {
    $raw  = file_get_contents('php://input');
    $data = json_decode($raw, true);

    if (!$data || !isset($data['asignaciones'])) {
        if (!empty($_FILES['backup']['tmp_name'])) {
            $data = json_decode(file_get_contents($_FILES['backup']['tmp_name']), true);
        }
        if (!$data || !isset($data['asignaciones'])) {
            jsonResponse(['error' => 'JSON de backup inválido o incompleto'], 400);
        }
    }

    $mapas = [
        'instructores' => ['id','nombre'],
        'fichas'       => ['id','codigo_sena','nombre','es_especial'],
        'ambientes'    => ['id','nombre'],
        'asignaciones' => ['id','trimestre_id','instructor_id','ficha_id','dia_id','bloque_id','ambiente_id','horas_sesion'],
    ];

    $db->exec("PRAGMA foreign_keys = OFF");
    $db->beginTransaction();
    try {
        $stats = [];

        foreach ($mapas as $key => $cols) {
            // SQLite: DELETE en lugar de TRUNCATE
            $db->exec("DELETE FROM $key");
            // Resetear autoincrement
            $db->exec("DELETE FROM sqlite_sequence WHERE name = '$key'");

            if (empty($data[$key])) { $stats[$key] = 0; continue; }

            $ph    = implode(',', array_fill(0, count($cols), '?'));
            $colSt = implode(',', $cols);
            $stmt  = $db->prepare("INSERT INTO $key ($colSt) VALUES ($ph)");
            $count = 0;
            foreach ($data[$key] as $row) {
                $stmt->execute(array_map(fn($c) => $row[$c] ?? null, $cols));
                $count++;
            }
            $stats[$key] = $count;
        }

        // RAPs (tabla opcional)
        if (!empty($data['raps'])) {
            try {
                $db->exec("DELETE FROM raps");
                $db->exec("DELETE FROM sqlite_sequence WHERE name = 'raps'");
                $stmt = $db->prepare("INSERT INTO raps (id, ficha_id, fase, texto) VALUES (?,?,?,?)");
                foreach ($data['raps'] as $r) {
                    $stmt->execute([$r['id'] ?? null, $r['ficha_id'], $r['fase'], $r['texto']]);
                }
                $stats['raps'] = count($data['raps']);
            } catch (Exception $e) { $stats['raps'] = 0; }
        }

        $db->commit();
        $db->exec("PRAGMA foreign_keys = ON");
        jsonResponse(['message' => 'Backup importado exitosamente', 'stats' => $stats]);

    } catch (Exception $e) {
        $db->rollBack();
        $db->exec("PRAGMA foreign_keys = ON");
        jsonResponse(['error' => 'Error importando: ' . $e->getMessage()], 500);
    }
}

jsonResponse(['error' => 'Acción no válida'], 400);
