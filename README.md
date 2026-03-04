# SENA PRO v2.0 — Sistema de Programación de Instructores

Motor de base de datos: **SQLite** (archivo local, sin servidor de BD)

---

## Requisitos

| Componente | Mínimo |
|-----------|--------|
| PHP | 8.0+ |
| Extensión PHP | `pdo_sqlite` (normalmente incluida) |
| Servidor web | Apache / Nginx / PHP built-in server |
| MySQL / PostgreSQL | ❌ **No necesario** |

---

## Instalación en 4 pasos

### XAMPP (Windows/macOS)
```
1. Copia la carpeta sena-pro/ dentro de  htdocs/
2. Abre http://localhost/sena-pro/
3. La BD se crea automáticamente en database/sena.db
4. Listo
```

### Linux / Nginx
```bash
cp -r sena-pro/ /var/www/html/
chown -R www-data:www-data /var/www/html/sena-pro/database/
chmod 755 /var/www/html/sena-pro/database/
# Abrir http://tu-servidor/sena-pro/
```

### PHP Built-in Server (desarrollo local)
```bash
cd sena-pro/
php -S localhost:8080
# Abrir http://localhost:8080
```

---

## Verificar instalación

Abre en el navegador:
```
http://localhost/sena-pro/pages/setup.php
```

Muestra el estado de todos los requisitos con instrucciones para corregir errores.

---

## Estructura de archivos

```
sena-pro/
├── index.php                  ← Punto de entrada (redirige al dashboard)
├── .htaccess                  ← Protege archivos .db y .sql
├── config/
│   ├── database.php           ← Conexión PDO SQLite (auto-init)
│   └── icons.php              ← SVG internos (sin librerías externas)
├── database/
│   ├── sena.db                ← Base de datos SQLite (se crea sola)
│   ├── .htaccess              ← Bloquea acceso HTTP a la BD
│   └── index.php              ← Redirección de seguridad
├── sql/
│   └── programacion_sena_sqlite.sql  ← Esquema + datos iniciales
├── api/
│   ├── instructores.php
│   ├── fichas.php
│   ├── ambientes.php
│   ├── asignaciones.php
│   ├── reportes.php
│   ├── raps.php
│   └── backup.php
├── pages/
│   ├── dashboard.php
│   ├── registro.php
│   ├── reportes.php
│   ├── matriz.php
│   ├── consulta.php
│   ├── biblioteca.php
│   ├── colecciones.php
│   ├── backup.php
│   └── setup.php              ← Diagnóstico del entorno
└── assets/
    ├── css/main.css
    └── js/
        ├── icons.js
        ├── app.js
        ├── registro.js
        ├── reportes.js
        ├── consulta.js
        ├── colecciones.js
        └── backup.js
```

---

## Cómo funciona la BD

No requiere configuración. Al abrir por primera vez:

1. `config/database.php` detecta que `database/sena.db` no existe
2. Ejecuta `sql/programacion_sena_sqlite.sql` automáticamente
3. Carga 64 instructores, 99 fichas, 44 ambientes y 314 asignaciones del Trimestre I
4. Activa `PRAGMA foreign_keys = ON` y `journal_mode = WAL`

---

## Backup y migración

- **Backup JSON**: Incluye todos los datos, compatible con la función Importar
- **Backup SQL**: Script SQLite listo para ejecutar con `sqlite3` o DB Browser
- **Exportar la BD completa**: simplemente copia `database/sena.db`

---

## Habilitar pdo_sqlite en PHP

Si el setup.php reporta que `pdo_sqlite` no está habilitada:

**Windows (XAMPP)**: En `C:\xampp\php\php.ini` descomenta:
```ini
extension=pdo_sqlite
extension=sqlite3
```

**Linux (Ubuntu/Debian)**:
```bash
sudo apt install php8.x-sqlite3
sudo phpenmod pdo_sqlite
sudo service apache2 restart
```

---

## Datos iniciales incluidos

| Tabla | Registros |
|-------|-----------|
| Instructores | 64 |
| Fichas | 99 |
| Ambientes | 44 |
| Asignaciones (Trim. I) | 314 |
| Horas totales cargadas | 1.062 h |

