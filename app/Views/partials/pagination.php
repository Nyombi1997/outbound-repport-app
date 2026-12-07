<?php if ($page > 1 || $hasNext): ?>
    <nav class="actions pagination" aria-label="Pagination">
        <?php if ($page > 1): ?>
            <a class="btn btn-light" href="<?= e(url($listPath . '?' . http_build_query($filters + ['page' => $page - 1]))) ?>">Précédente</a>
        <?php endif; ?>
        <span>Page <?= $page ?></span>
        <?php if ($hasNext): ?>
            <a class="btn btn-light" href="<?= e(url($listPath . '?' . http_build_query($filters + ['page' => $page + 1]))) ?>">Suivante</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
