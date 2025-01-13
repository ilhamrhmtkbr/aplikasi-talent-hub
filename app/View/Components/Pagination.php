<?php

use ilhamrhmtkbr\App\Helper\UrlHelper;

$totalPages = $data['total-page'];
$page = $_GET['page'] ?? 1;
$keyword = $_GET['keyword'] ?? '';
$orderBy = $_GET['orderBy'] ?? 'DESC';

$prev = max(1, $page - 1);
$next = min($totalPages, $page + 1);
?>

<div class="pagination">
    <!-- Tombol Prev -->
    <?php if ($page > 1): ?>
        <a href="<?= UrlHelper::getPathInfo() ?>?keyword=<?= $keyword ?>&orderBy=<?= $orderBy ?>&page=<?= $prev ?>" class="pagination-prev">Prev</a>
    <?php endif; ?>

    <!-- Daftar Halaman -->
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="<?= UrlHelper::getPathInfo() ?>?keyword=<?= $keyword ?>&orderBy=<?= $orderBy ?>&page=<?= $i ?>"
            class="pagination-item <?= $i == $page ? 'active' : '' ?>">
            <?= $i ?>
        </a>
    <?php endfor; ?>

    <!-- Tombol Next -->
    <?php if ($page < $totalPages): ?>
        <a href="<?= UrlHelper::getPathInfo() ?>?keyword=<?= $keyword ?>&orderBy=<?= $orderBy ?>&page=<?= $next ?>" class="pagination-next">Next</a>
    <?php endif; ?>
</div>