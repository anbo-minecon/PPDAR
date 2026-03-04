</div><!-- /main-content -->
</div><!-- /app-wrapper -->

<script src="../assets/js/icons.js"></script>
<script src="../assets/js/app.js"></script>
<?php if (!empty($pageScript)): ?>
<script src="../assets/js/<?= htmlspecialchars($pageScript) ?>"></script>
<?php endif; ?>

<script>
/* ── Modo claro/oscuro ── */
(function(){
    const btn = document.getElementById('theme-toggle');
    if(!btn) return;
    btn.addEventListener('click', () => {
        const html = document.documentElement;
        const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        localStorage.setItem('sigaf_theme', next);
        /* Redibujar Chart.js si existe */
        if(window.Chart) {
            Chart.defaults.color = next === 'dark' ? '#8b949e' : '#656d76';
            Chart.defaults.borderColor = next === 'dark' ? '#30363d' : '#d0d7de';
            Object.values(Chart.instances || {}).forEach(c => c.update());
        }
    });
})();
</script>
</body>
</html>
