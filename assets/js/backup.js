// assets/js/backup.js — Modulo de backup / importacion

function initBackup() {
    document.getElementById('btn-export-json')?.addEventListener('click', () => downloadBackup('json'));
    document.getElementById('btn-export-sql')?.addEventListener('click',  () => downloadBackup('sql'));

    const fileInput = document.getElementById('file-import');
    fileInput?.addEventListener('change', async (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const btn = document.getElementById('btn-import');
        if (btn) btn.disabled = true;

        const ok = await importBackup(file);
        if (ok) {
            document.getElementById('import-status').innerHTML =
                `<div class="alert alert-success">${ICONS.checkCircle} Backup importado correctamente el ${new Date().toLocaleString('es-CO')}</div>`;
            setTimeout(() => window.location.reload(), 2000);
        } else {
            document.getElementById('import-status').innerHTML =
                `<div class="alert alert-error">${ICONS.xCircle} Error al importar. Verifica que sea un JSON valido de SIGAF.</div>`;
        }
        if (btn) btn.disabled = false;
        e.target.value = '';
    });

    document.getElementById('btn-import')?.addEventListener('click', () => {
        if (confirm('IMPORTANTE: Importar un backup reemplazara TODOS los datos actuales. Continuar?')) {
            document.getElementById('file-import')?.click();
        }
    });
}

async function cargarInfoDB() {
    try {
        const { data } = await api.get('reportes.php', { tipo: 'resumen' });
        document.getElementById('info-registros').textContent    = data.total_asignaciones || 0;
        document.getElementById('info-instructores').textContent = data.total_instructores || 0;
        document.getElementById('info-fichas').textContent       = data.total_fichas || 0;
    } catch(e) {}
}

document.addEventListener('DOMContentLoaded', () => {
    initBackup();
    cargarInfoDB();
});
