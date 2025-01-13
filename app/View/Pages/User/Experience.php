<?php

use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;

?>

<section>
    <h1 class="section-title-with-marker">Experience</h1>
    <?= \ilhamrhmtkbr\App\Helper\Components\GenerateBreadcrumbHelper::getComponent() ?>

    <div class="card-wrapper">
        <div class="card-wrapper-action">
            <h3>Filter</h3>
            <a href="<?= UrlHelper::getPathInfo() ?>" class="button btn-danger">Reset Filter</a>
        </div>
        <div class="filters ">
            <?php
            $searchAction = '/user/experience';
            $searchPlaceholder = 'Title and Description...';
            require_once __DIR__ . '/../../Components/_filter/BySearch.php';

            $listName = 'Sort';
            $listItem = ['old', 'new'];
            $listValue = ['ASC', 'DESC'];
            $listParam = 'orderBy';
            require_once __DIR__ . '/../../Components/_filter/ByList.php';
            ?>
        </div>
    </div>

    <?php
    if (count($data['results']) > 0) : ?>
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>No. </th>
                        <?php foreach (array_keys((array)$data['results'][0]) as $key): ?>
                            <?php if ($key == 'id' || $key == 'user_id') {
                                continue;
                            } ?>
                            <th><?= StringHelper::toCapitalize($key) ?></th>
                        <?php endforeach ?>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $counter = 1;
                    foreach ($data['results'] as $items) : ?>
                        <tr>
                            <td><?= $counter++ ?></td>
                            <?php foreach ($items as $key => $value) : ?>
                                <?php if ($key == 'id' || $key == 'user_id') {
                                    continue;
                                } ?>
                                <td <?= $key == 'work_duration' ? "style='text-align:center;'" : '' ?>
                                    <?= $key == 'job_description' ? "class='fit'" : '' ?> />
                                <?= $key == 'created_at' ? TimeHelper::getTimeBasic($value) : $value ?>
                                </td>
                            <?php endforeach ?>
                            <td class="action">
                                <a class="edit" href="#form-update"
                                    data-edit_id="<?= $items->id ?>"
                                    data-job_title="<?= $items->job_title ?>"
                                    data-job_description="<?= $items->job_description ?>"
                                    data-company_name="<?= $items->company_name ?>"
                                    data-work_duration="<?= $items->work_duration ?>">Edit</a>
                                <form action="/user/profile/experience" method="POST">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <input type="hidden" name="id" value="<?= $items->id ?>">
                                    <button onclick="return confirm('Apakah kamu yakin ingin menghapus item ini?')" type="submit" class="delete button-clear-style">Delete</a>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <?php
        require_once __DIR__ . '/../../Components/Pagination.php'
        ?>
    <?php else : ?>
        <p class="text-error-msg">No result</p>
    <?php endif ?>

    <br>
    <br id="form-update">
    <br>
    <br>

    <form action="/user/profile/experience" method="POST" class="gen-form">
        <p class="gen-form-title"><span>Add</span> Experience</p>
        <input type="hidden" name="id" id="edit_id" value="">
        <?php

        $badgeName = 'success-update-profile-experience';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $badgeName = 'error-update-profile-experience';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $inputType = 'text';

        $name = 'job_title';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'job_description';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'company_name';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'work_duration';
        $options = range(1, 10);
        $additionalInfo = 'Durasi dalam tahun';
        require __DIR__ . '/../../Components/_form/InputSelect.php';
        ?>
        <br>
        <div style="display: flex; align-items: center; gap: var(--m); flex-wrap: wrap;" onclick="location.reload()">
            <div class="button bg-danger">Cancel</div>
            <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
        </div>
    </form>
</section>

<script>
    const buttonEdit = document.querySelectorAll('.edit');
    buttonEdit.forEach((button) => {
        button.addEventListener('click', function() {
            document.getElementsByTagName('span')[0].innerHTML = 'Update';
            document.querySelector('#edit_id').value = this.dataset.edit_id;
            document.querySelector('input[name="job_title"]').value = this.dataset.job_title;
            document.querySelector('input[name="job_description"]').value = this.dataset.job_description;
            document.querySelector('input[name="company_name"]').value = this.dataset.company_name;
            document.querySelector('select[name="work_duration"]').value = this.dataset.work_duration;
        });
    });
</script>