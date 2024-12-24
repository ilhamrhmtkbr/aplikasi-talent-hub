<?php

use ilhamrhmtkbr\App\Helper\TimeHelper;
?>
<section>
    <h1 class="section-title-with-marker">Job Detail</h1>
    <?= \ilhamrhmtkbr\App\Helper\Components\GenerateBreadcrumbHelper::getComponent() ?>

    <div>
        <h1 style="text-decoration: underline; margin-bottom: var(--m);">Jobs</h1>
        <h3><?= $data['job_title'] ?></h3>
        <p style="margin-bottom: var(--s);"><?= $data['job_description'] ?></p>
        <div style="display: flex; align-items: center; gap: var(--l); flex-wrap: wrap;">
            <div class="card-wrapper" style="width: max-content;">
                <div style="font-size: var(--s);">
                    <h4>Status</h4>
                    <p><?= $data['status'] ?></p>
                </div>
            </div>
            <div class="card-wrapper" style="width: max-content;">
                <div style="font-size: var(--s);">
                    <h4>Created At</h4>
                    <p><?= TimeHelper::getTimeBasic($data['created_at']) ?></p>
                </div>
            </div>
            <div class="card-wrapper" style="width: max-content;">
                <div style="font-size: var(--s);">
                    <h4>Updated At</h4>
                    <p><?= TimeHelper::getTimeBasic($data['updated_at']) ?></p>
                </div>
            </div>
        </div>

    </div>
    <hr>
    <div>
        <h1 style="text-decoration: underline; margin-bottom: var(--m);">Department</h1>
        <div style="display: flex; align-items: center; gap: var(--l); flex-wrap: wrap;">
            <div class="card-wrapper" style="width: max-content;">
                <div style="font-size: var(--s);">
                    <h4>Name</h4>
                    <p style="text-align: center;"><?= $data['name'] ?></p>
                </div>
            </div>
            <div class="card-wrapper" style="width: max-content;">
                <div style="font-size: var(--s);">
                    <h4>Description</h4>
                    <p><?= $data['description'] ?></p>
                </div>
            </div>
        </div>
    </div>

    <form action="/candidate/job" method="POST">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <button type="submit" class="button bg-primary">Apply Now</button>
    </form>
</section>
<?php

$floatName = 'success-apply-job';
require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

$floatName = 'error-apply-job';
require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';
?>