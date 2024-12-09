<div class="filter-data-by-list <?= isset($_GET[$listParam]) ? 'active' : '' ?>">
    <p><?= isset($_GET[$listParam]) ? $_GET[$listParam] : $listName ?></p>
    <svg class="filter-data-by-list-svg">
        <use xlink:href="/assets/svg/common.svg?v=<?= time() ?>#click"></use>
    </svg>
</div>

<div class="modal filter-data-by-list-modal">
    <div class="modal-box">
        <div class="modal-header">
            <div class="h3"><?= $listName ?></div>
            <div class="text-error-msg filter-data-by-list-close">Close</div>
        </div>
        <div class="filter-data-by-list-item modal-content">
            <?php for ($i = 0; $i < count($listItem); $i++) : ?>
                <a class="filter-data-by-list-item-button" href="<?= $_SERVER['REQUEST_URI'] . '?' . $listParam . '=' . $listValue[$i] ?>">
                    <?= $listItem[$i] ?>
                </a>
            <?php endfor ?>
        </div>
        <div class="modal-footer">
            filter by <?= $listName ?>
        </div>
    </div>
</div>