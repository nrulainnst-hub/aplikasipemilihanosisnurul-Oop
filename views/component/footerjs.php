<?php if (is_file(dirname(__DIR__, 2) . '/assets/plugins/jquery/jquery.min.js')): ?>
    <script src="<?= escape(base_url('assets/plugins/jquery/jquery.min.js')) ?>"></script>
<?php endif; ?>
<?php if (is_file(dirname(__DIR__, 2) . '/assets/js/adminlte.min.js')): ?>
    <script src="<?= escape(base_url('assets/js/adminlte.min.js')) ?>"></script>
<?php endif; ?>
</body>
</html>
