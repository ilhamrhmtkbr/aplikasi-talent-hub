<?php

use ilhamrhmtkbr\App\Helper\TimeHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;

?>

<section>
    <h1 class="section-title-with-marker">Jobs</h1>
    <?= \ilhamrhmtkbr\App\Helper\Components\GenerateBreadcrumbHelper::getComponent() ?>

    <div class="card-wrapper">
        <div class="card-wrapper-action">
            <h3>Filter</h3>
            <a href="<?= UrlHelper::getPathInfo() ?>" class="button btn-danger">Reset Filter</a>
        </div>
        <hr>
        <div class="filters">
            <?php
            $searchAction = '/candidate/jobs';
            $searchPlaceholder = 'Job Title';
            require_once __DIR__ . '/../../Components/_filter/BySearch.php';

            $listName = 'Sort';
            $listParam = 'orderBy';
            $listItem = ['old', 'new'];
            $listValue = ['ASC', 'DESC'];
            require_once __DIR__ . '/../../Components/_filter/ByList.php';
            ?>
        </div>
    </div>

    <?php if (count($data['results']) > 0) : ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(253px, 1fr)); gap: var(--m)">
            <?php foreach ($data['results'] as $result) : ?>
                <div class="card-wrapper">
                    <div>
                        <p class="card-wrapper-title"><?= $result->job_title ?></p>
                        <p><?= $result->job_description ?></p>
                    </div>
                    <div class="card-wrapper-action card-wrapper-date-time">
                        <div>Status: <?= $result->status ?></div>
                        <div><?= TimeHelper::getTimeAgo($result->updated_at) ?></div>
                    </div>
                    <a href="/candidate/job?id=<?= $result->id ?>" class="text-primary">See</a>
                </div>
            <?php endforeach ?>
        </div>

        <?php
        require_once __DIR__ . '/../../Components/Pagination.php'
        ?>
    <?php else : ?>
        <p class="text-error-msg">No result</p>
    <?php endif ?>
</section>

<?php

require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

?>