<?php
// config/database.php — Configuración PDO SQLite
// El archivo .db se almacena en /database/ (fuera de acceso directo si configuras .htaccess)

define('DB_PATH',   __DIR__ . '/../database/sena.db');
define('DB_SCHEMA', __DIR__ . '/../sql/programacion_sena_sqlite.sql');

/**
 * Devuelve conexión PDO SQLite (singleton).
 * Si el .db no existe aún, lo crea e inicializa con el esquema completo.
 */
function getDB(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $isNueva = !file_exists(DB_PATH);

    // Asegurar que el directorio existe y tiene permisos
    $dir = dirname(DB_PATH);
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    try {
        $pdo = new PDO('sqlite:' . DB_PATH);
        $pdo->setAttribute(PDO::ATTR_ERRMODE,            PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        // Activar FKs y WAL en cada sesión (SQLite los olvida al cerrar)
        $pdo->exec("PRAGMA foreign_keys = ON");
        $pdo->exec("PRAGMA journal_mode = WAL");
        $pdo->exec("PRAGMA synchronous  = NORMAL");

        // Primera apertura: ejecutar todo el esquema + datos iniciales
        if ($isNueva) {
            if (!file_exists(DB_SCHEMA)) {
                throw new RuntimeException('Esquema no encontrado: ' . DB_SCHEMA);
            }
            $pdo->exec(file_get_contents(DB_SCHEMA));
        }

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'error' => 'Error SQLite: ' . $e->getMessage(),
            'path'  => DB_PATH,
        ]);
        exit;
    }

    return $pdo;
}

// ── Helpers ───────────────────────────────────────────────────────────

function apiHeaders(): void {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit(0);
}

function jsonResponse(mixed $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function getJsonBody(): array {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}

// Verificar extensión al cargar
if (!extension_loaded('pdo_sqlite') && !extension_loaded('sqlite3')) {
    http_response_code(500);
    echo json_encode(['error' =>
        'La extensión pdo_sqlite no está habilitada en PHP. ' .
        'Edita php.ini y descomenta: extension=pdo_sqlite'
    ]);
    exit;
}

// ── Auto-migración: crear tablas de categorías si no existen ──────────
// (para bases de datos creadas antes de v3.1)
function migrateCategoriasIfNeeded(PDO $db): void {
    $exists = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='categorias'")->fetchColumn();
    if ($exists) return;

    $db->exec("
        CREATE TABLE IF NOT EXISTS categorias (
            id     INTEGER PRIMARY KEY AUTOINCREMENT,
            nombre TEXT    NOT NULL UNIQUE,
            color  TEXT    NOT NULL DEFAULT '#39A900'
        );
        CREATE TABLE IF NOT EXISTS instructor_categorias (
            instructor_id INTEGER NOT NULL,
            categoria_id  INTEGER NOT NULL,
            PRIMARY KEY (instructor_id, categoria_id),
            FOREIGN KEY (instructor_id) REFERENCES instructores(id) ON DELETE CASCADE,
            FOREIGN KEY (categoria_id)  REFERENCES categorias(id)  ON DELETE CASCADE
        );
        CREATE TABLE IF NOT EXISTS ficha_categorias (
            ficha_id     INTEGER NOT NULL,
            categoria_id INTEGER NOT NULL,
            PRIMARY KEY (ficha_id, categoria_id),
            FOREIGN KEY (ficha_id)    REFERENCES fichas(id)     ON DELETE CASCADE,
            FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE CASCADE
        );
        CREATE TABLE IF NOT EXISTS ambiente_categorias (
            ambiente_id  INTEGER NOT NULL,
            categoria_id INTEGER NOT NULL,
            PRIMARY KEY (ambiente_id, categoria_id),
            FOREIGN KEY (ambiente_id)  REFERENCES ambientes(id)  ON DELETE CASCADE,
            FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE CASCADE
        );
        INSERT OR IGNORE INTO categorias (nombre, color) VALUES
            ('TECNOLOGÍA','#39A900'),('AGROPECUARIO','#FF6B00'),
            ('COMERCIO','#0077b6'),('ALIMENTOS','#e67e22'),
            ('MEDIO AMBIENTE','#27ae60'),('ADMINISTRATIVO','#7B2D8B');
    ");
}

// Ejecutar migración al cargar
if (function_exists('getDB')) {
    try { migrateCategoriasIfNeeded(getDB()); } catch(Throwable $e) {}
}
