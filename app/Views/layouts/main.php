<?php
$currentUser = auth();
$currentPath = $_GET['route'] ?? parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$navClass = static fn (string $path): string => ($currentPath === $path || ($path === '/customers' && $currentPath === '/customers/show')) ? 'active' : '';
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
    <link rel="stylesheet" href="<?= e(rtrim($assetBase, '/') . '/css/app.css') ?>">
</head>
<body>
<?php if ($currentUser): ?>
    <div class="layout">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2><?= e(config('app.name')) ?></h2>
                <button type="button" class="mobile-menu btn-light" aria-controls="sidebar-menu" aria-expanded="false">Menu</button>
            </div>
            <nav class="sidebar-menu" id="sidebar-menu" aria-label="Navigation principale">
            <p><?= e($currentUser['full_name']) ?><br><small><?= e($currentUser['role']) ?></small></p>
            <?php if ($currentUser['role'] === 'agent'): ?>
                <a class="<?= $navClass('/work-items') ?>" href="<?= url('/work-items') ?>"><i class="fa fa-list-check" aria-hidden="true"></i> Base de travail</a>
                <?php if (can('view_dashboard')): ?><a class="<?= $navClass('/dashboard') ?>" href="<?= url('/dashboard') ?>"><i class="fa fa-chart-line" aria-hidden="true"></i> Tableau de bord</a><?php endif; ?>
                <?php if (can('view_reports')): ?><a class="<?= $navClass('/reports') ?>" href="<?= url('/reports') ?>"><i class="fa fa-file-lines" aria-hidden="true"></i> Rapports</a><?php endif; ?>
                <?php if (can('view_reports')): ?><a class="<?= $navClass('/customers') ?>" href="<?= url('/customers') ?>"><i class="fa fa-address-card" aria-hidden="true"></i> Clients</a><?php endif; ?>
            <?php else: ?>
                <?php if (can('view_dashboard')): ?><a class="<?= $navClass('/dashboard') ?>" href="<?= url('/dashboard') ?>"><i class="fa fa-chart-line" aria-hidden="true"></i> Tableau de bord</a><?php endif; ?>
                <?php if (can('view_reports')): ?><a class="<?= $navClass('/reports') ?>" href="<?= url('/reports') ?>"><i class="fa fa-file-lines" aria-hidden="true"></i> Rapports</a><?php endif; ?>
                <?php if (can('view_reports')): ?><a class="<?= $navClass('/customers') ?>" href="<?= url('/customers') ?>"><i class="fa fa-address-card" aria-hidden="true"></i> Clients</a><?php endif; ?>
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
                <a class="<?= $navClass('/lookups') ?>" href="<?= url('/lookups') ?>"><i class="fa fa-gear" aria-hidden="true"></i> Paramétrage</a>
            <?php endif; ?>
            </nav>
            <form class="sidebar-logout" method="POST" action="<?= url('/logout') ?>">
                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                <button type="submit" class="btn-secondary"><i class="fa fa-right-from-bracket" aria-hidden="true"></i> Déconnexion</button>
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
