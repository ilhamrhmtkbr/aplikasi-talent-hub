<?php

use ilhamrhmtkbr\App\Helper\TimeHelper;
?>

<section>
    <h1>Jobs</h1>

    <div class="filters">
        <?php
        $searchAction = '/candidate/jobs';
        $searchPlaceholder = 'Job Title';
        require_once __DIR__ . '/../../Components/_filter/BySearch.php';

        $listName = 'Sort';
        $listItem = ['old', 'new'];
        $listValue = ['ASC', 'DESC'];
        $listUrl = '/candidate/jobs?orderBy';
        require_once __DIR__ . '/../../Components/_filter/ByList.php';
        ?>
    </div>

    <?php if (count($data['results']) > 0) : ?>
        <div class="job-container">
            <?php foreach ($data['results'] as $result) : ?>
                <div class="job-card">
                    <div class="job-card-title"><?= $result->job_title ?></div>
                    <div class="job-card-desc"><?= $result->description ?></div>
                    <div class="job-card-box">
                        <div class="job-card-status">Status: <?= $result->status ?></div>
                        <div class="job-card-updated-at"><?= TimeHelper::getTimeAgo($result->updated_at) ?></div>
                    </div>
                    <form action="" method="post">
                        <button type="submit" class="job-card-apply">Apply</button>
                    </form>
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