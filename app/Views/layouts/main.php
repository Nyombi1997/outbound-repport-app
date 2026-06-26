<?php
$currentUser = auth();
$currentPath = $_GET['route'] ?? parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$navClass = static fn (string $path): string => $currentPath === $path ? 'active' : '';
$scriptDir = dirname(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? ''));
$scriptDir = in_array($scriptDir, ['.', '/'], true) ? '' : $scriptDir;
$scriptFile = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '');
$assetBase = str_ends_with($scriptFile, '/public/index.php') ? $scriptDir : rtrim($scriptDir, '/') . '/public';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(config('app.name')) ?></title>
    <link rel="stylesheet" href="<?= e(rtrim($assetBase, '/') . '/vendor/fontawesome/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= e(rtrim($assetBase, '/') . '/vendor/fontawesome/css/v4-shims.min.css') ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --bg: #f5f1e8;
            --surface: #fffdf8;
            --ink: #1d2a3a;
            --accent: #006d77;
            --accent-soft: #d9f1ef;
            --danger: #b00020;
            --ok: #166534;
            --line: #d8d1c4;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Segoe UI, sans-serif; background: linear-gradient(180deg, #f9f5ee, #eef3f5); color: var(--ink); }
        a { color: var(--accent); text-decoration: none; }
        .layout { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; }
        .sidebar { background: #0f2d33; color: white; padding: 24px; }
        .sidebar a { color: white; display: block; padding: 10px 12px; border-radius: 10px; margin-bottom: 6px; border-left: 4px solid transparent; }
        .sidebar a:hover { background: rgba(255,255,255,.12); }
        .sidebar a.active { background: rgba(217,241,239,.16); border-left-color: #83c5be; color: #d9f1ef; font-weight: 700; }
        .content { padding: 24px; }
        .card { background: var(--surface); border: 1px solid var(--line); border-radius: 18px; padding: 20px; margin-bottom: 20px; box-shadow: 0 10px 30px rgba(29,42,58,.05); }
        .grid { display: grid; gap: 16px; }
        .grid-2 { grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
        .grid-3 { grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
        .stats { display: grid; gap: 16px; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
        .stat { background: var(--accent-soft); border-radius: 14px; padding: 16px; }
        label { display: block; font-size: 14px; margin-bottom: 6px; font-weight: 600; }
        label.required::after { content: " *"; color: var(--danger); }
        input, select, textarea, button { width: 100%; border-radius: 10px; border: 1px solid var(--line); padding: 11px 12px; font: inherit; }
        textarea { min-height: 110px; resize: vertical; }
        button, .btn { background: var(--accent); color: white; border: none; cursor: pointer; display: inline-block; width: auto; padding: 11px 16px; }
        .btn-secondary { background: #465a69; }
        .btn-light { background: #eaf5f4; color: #0f2d33; }
        .btn-danger { background: var(--danger); color: white; }
        .password-row, .password-field { display: grid; grid-template-columns: 1fr auto; gap: 8px; align-items: center; }
        .password-toggle { min-width: 48px; padding-left: 12px; padding-right: 12px; }
        .checkbox-line { display: flex; gap: 8px; align-items: center; margin-top: 8px; font-weight: 400; }
        .checkbox-line input { width: auto; }
        .table-wrap { overflow: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid var(--line); font-size: 14px; text-align: left; vertical-align: top; }
        .flash { padding: 14px 16px; border-radius: 12px; margin-bottom: 16px; }
        .flash.success { background: #e6f7eb; color: var(--ok); }
        .flash.error { background: #fde7eb; color: var(--danger); }
        .chart { display: grid; gap: 10px; }
        .bar-row { display: grid; grid-template-columns: 180px 1fr 50px; gap: 10px; align-items: center; font-size: 13px; }
        .bar { height: 14px; border-radius: 999px; background: linear-gradient(90deg, #006d77, #83c5be); }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .badge { display: inline-block; padding: 6px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; white-space: nowrap; }
        .badge-ok { background: #e6f7eb; color: var(--ok); }
        .badge-wait { background: #fff3cd; color: #7a4f01; }
        .row-done { background: #f0faf5; color: #567064; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin: 18px 0; }
        .info-box { border: 1px solid var(--line); border-radius: 12px; padding: 12px; background: #f8fbfa; min-height: 78px; }
        .info-box span { display: block; font-size: 12px; color: #61717d; font-weight: 700; margin-bottom: 6px; }
        .info-box strong { display: block; overflow-wrap: anywhere; }
        .contact-box { display: grid; grid-template-columns: 1fr auto; gap: 6px 10px; align-items: center; }
        .contact-box span { grid-column: 1 / -1; }
        .copy-btn { padding: 8px 12px; }
        .report-entry-form { margin-top: 18px; }
        .login { max-width: 460px; margin: 8vh auto; }
        .lookup-links { display: flex; gap: 10px; flex-wrap: wrap; }
        .lookup-links a { background: #eaf5f4; color: #0f2d33; border: 1px solid var(--line); border-radius: 10px; padding: 10px 12px; font-weight: 700; }
        .lookup-links a.active { background: var(--accent); color: white; border-color: var(--accent); }
        .loading-overlay { position: fixed; inset: 0; z-index: 9999; display: none; place-items: center; background: rgba(15,45,51,.38); }
        .loading-overlay.is-visible { display: grid; }
        .loading-box { background: var(--surface); border: 1px solid var(--line); border-radius: 14px; padding: 18px 22px; color: var(--ink); box-shadow: 0 18px 50px rgba(29,42,58,.18); font-weight: 700; }
        .timeline { display: grid; gap: 12px; }
        .timeline-item { border: 1px solid var(--line); border-radius: 12px; padding: 12px; background: #f8fbfa; }
        .timeline-item > div:first-child { display: flex; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-bottom: 8px; }
        .timeline-item span { color: #61717d; font-size: 13px; }
        .timeline-details { display: flex; gap: 8px; flex-wrap: wrap; }
        .timeline-details span { background: white; border: 1px solid var(--line); border-radius: 999px; padding: 5px 8px; color: var(--ink); }
        .fa { margin-right: 6px; }
        hr { border: none; border-top: 1px solid var(--line); margin: 18px 0; }
        @media (max-width: 900px) {
            .layout { grid-template-columns: 1fr; }
            .sidebar { padding-bottom: 10px; }
            .bar-row { grid-template-columns: 1fr; }
            .password-row, .password-field { grid-template-columns: 1fr auto; }
            button, .btn { width: 100%; text-align: center; }
            .password-toggle { width: auto; }
        }
    </style>
</head>
<body>
<?php if ($currentUser): ?>
    <div class="layout">
        <aside class="sidebar">
            <h2><?= e(config('app.name')) ?></h2>
            <p><?= e($currentUser['full_name']) ?><br><small><?= e($currentUser['role']) ?></small></p>
            <?php if ($currentUser['role'] === 'agent'): ?>
                <a class="<?= $navClass('/work-items') ?>" href="<?= url('/work-items') ?>"><i class="fa fa-list-check" aria-hidden="true"></i> Base de travail</a>
                <?php if (can('view_dashboard')): ?><a class="<?= $navClass('/dashboard') ?>" href="<?= url('/dashboard') ?>"><i class="fa fa-chart-line" aria-hidden="true"></i> Dashboard</a><?php endif; ?>
                <?php if (can('view_reports')): ?><a class="<?= $navClass('/reports') ?>" href="<?= url('/reports') ?>"><i class="fa fa-file-lines" aria-hidden="true"></i> Rapports</a><?php endif; ?>
                <?php if (can('view_reports')): ?><a class="<?= $navClass('/customers') ?>" href="<?= url('/customers') ?>"><i class="fa fa-address-card" aria-hidden="true"></i> Clients</a><?php endif; ?>
            <?php else: ?>
                <?php if (can('view_dashboard')): ?><a class="<?= $navClass('/dashboard') ?>" href="<?= url('/dashboard') ?>"><i class="fa fa-chart-line" aria-hidden="true"></i> Dashboard</a><?php endif; ?>
                <a class="<?= $navClass('/reports') ?>" href="<?= url('/reports') ?>"><i class="fa fa-file-lines" aria-hidden="true"></i> Rapports</a>
                <a class="<?= $navClass('/customers') ?>" href="<?= url('/customers') ?>"><i class="fa fa-address-card" aria-hidden="true"></i> Clients</a>
                <?php if ($currentUser['role'] !== 'super_user'): ?>
                    <a class="<?= $navClass('/work-items') ?>" href="<?= url('/work-items') ?>"><i class="fa fa-list-check" aria-hidden="true"></i> Base de travail</a>
                <?php endif; ?>
            <?php endif; ?>
            <?php if (in_array($currentUser['role'], ['admin', 'super_user'], true) && can('import_reports')): ?>
                <a class="<?= $navClass('/work-items/import') ?>" href="<?= url('/work-items/import') ?>"><i class="fa fa-file-import" aria-hidden="true"></i> Importer base</a>
            <?php endif; ?>
            <?php if (in_array($currentUser['role'], ['admin', 'super_user'], true) && can('manage_users')): ?>
                <a class="<?= $navClass('/users') ?>" href="<?= url('/users') ?>"><i class="fa fa-users" aria-hidden="true"></i> Utilisateurs</a>
            <?php endif; ?>
            <?php if (in_array($currentUser['role'], ['admin', 'super_user'], true)): ?>
                <a class="<?= $navClass('/campaigns') ?>" href="<?= url('/campaigns') ?>"><i class="fa fa-bullhorn" aria-hidden="true"></i> Campagnes</a>
                <a class="<?= $navClass('/lookups') ?>" href="<?= url('/lookups') ?>"><i class="fa fa-gear" aria-hidden="true"></i> Parametrage</a>
            <?php endif; ?>
            <form method="POST" action="<?= url('/logout') ?>">
                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                <button type="submit" class="btn-secondary">Deconnexion</button>
            </form>
        </aside>
        <main class="content">
            <?php $successMessage = flash('success'); $errorMessage = flash('error'); $successTimer = flash('success_timer'); ?>
            <?php if ($successMessage): ?><div class="flash success"><?= e($successMessage) ?></div><?php endif; ?>
            <?php if ($errorMessage): ?><div class="flash error"><?= e($errorMessage) ?></div><?php endif; ?>
            <?php require $viewFile; ?>
        </main>
    </div>
<?php else: ?>
    <main class="content">
        <?php $successMessage = flash('success'); $errorMessage = flash('error'); $successTimer = flash('success_timer'); ?>
        <?php if ($successMessage): ?><div class="flash success"><?= e($successMessage) ?></div><?php endif; ?>
        <?php if ($errorMessage): ?><div class="flash error"><?= e($errorMessage) ?></div><?php endif; ?>
        <?php require $viewFile; ?>
    </main>
<?php endif; ?>
<?php if (!empty($successMessage) || !empty($errorMessage)): ?>
<script>
if (window.Swal) {
    Swal.fire({
        icon: <?= json_encode(!empty($errorMessage) ? 'error' : 'success') ?>,
        text: <?= json_encode($errorMessage ?: $successMessage) ?>,
        confirmButtonColor: '#006d77',
        timer: <?= json_encode(!empty($errorMessage) ? null : $successTimer) ?>,
        showConfirmButton: <?= json_encode(!empty($errorMessage) || empty($successTimer)) ?>
    });
}
</script>
<?php endif; ?>
<div class="loading-overlay" id="loadingOverlay" aria-live="polite" aria-hidden="true">
    <div class="loading-box">Traitement en cours...</div>
</div>
<script src="<?= e(rtrim($assetBase, '/') . '/js/app.js') ?>"></script>
</body>
</html>
