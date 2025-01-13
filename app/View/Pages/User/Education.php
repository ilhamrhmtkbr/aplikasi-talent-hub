<?php

use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;

?>

<section>
    <h1 class="section-title-with-marker">Education</h1>
    <?= \ilhamrhmtkbr\App\Helper\Components\GenerateBreadcrumbHelper::getComponent() ?>

    <div class="card-wrapper">
        <div class="card-wrapper-action">
            <h3>Filter</h3>
            <a href="<?= UrlHelper::getPathInfo() ?>" class="button btn-danger">Reset Filter</a>
        </div>
        <div class="filters">
            <?php
            $searchAction = '/user/education';
            $searchPlaceholder = 'Institution...';
            require_once __DIR__ . '/../../Components/_filter/BySearch.php';

            $listName = 'Sort';
            $listItem = ['old', 'new'];
            $listValue = ['ASC', 'DESC'];
            $listParam = 'orderBy';
            require_once __DIR__ . '/../../Components/_filter/ByList.php';
            ?>
        </div>
    </div>

    <?php if (count($data['education']['results']) > 0) : ?>
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>No. </th>
                        <?php foreach (array_keys((array)$data['education']['results'][0]) as $key): ?>
                            <?php if ($key == 'id' || $key == 'user_id'  || $key == 'degree_id') {
                                continue;
                            } ?>
                            <th><?= StringHelper::toCapitalize($key) ?></th>
                        <?php endforeach ?>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $counter = 1;
                    foreach ($data['education']['results'] as $items) : ?>
                        <tr>
                            <td><?= $counter++ ?></td>
                            <?php foreach ($items as $key => $value) : ?>
                                <?php if ($key == 'id' || $key == 'user_id' || $key == 'degree_id') {
                                    continue;
                                } ?>
                                <td <?= $key == 'graduation_year' ? "style='text-align:center;'" : '' ?>
                                    <?= $key == 'institution' ? "class='fit'" : '' ?> />
                                <?= $key == 'created_at' ? TimeHelper::getTimeBasic($value) : $value ?>
                                </td>
                            <?php endforeach ?>
                            <td class="action">
                                <a class="edit" href="#form-update"
                                    data-edit_id="<?= $items->id ?>"
                                    data-institution="<?= $items->institution ?>"
                                    data-degree_id="<?= $items->degree_id ?>"
                                    data-field="<?= $items->field ?>"
                                    data-graduation_year="<?= $items->graduation_year ?>">Edit</a>
                                <form action="/user/profile/education" method="POST">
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
        $data['total-page'] = $data['education']['total-page'];
        require_once __DIR__ . '/../../Components/Pagination.php'
        ?>
    <?php else : ?>
        <p class="text-error-msg">No result</p>
    <?php endif ?>

    <br>
    <br id="form-update">
    <br>
    <br>

    <form action="/user/profile/education" method="POST" class="gen-form">
        <p class="gen-form-title"><span>Add</span> Education</p>
        <input type="hidden" name="id" id="edit_id" value="">
        <?php

        $badgeName = 'success-update-profile-education';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $badgeName = 'error-update-profile-education';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $inputType = 'text';

        $name = 'institution';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'degree_id';
        $options = [];
        foreach ($data['education-degree'] as $educationDegree) {
            $options[$educationDegree->id] = $educationDegree->degree;
        }
        require __DIR__ . '/../../Components/_form/InputSelect.php';

        $name = 'field';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'graduation_year';
        $options = range(1990, 2024);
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
            document.querySelector('input[name="institution"]').value = this.dataset.institution;
            document.querySelector('select[name="degree_id"]').value = this.dataset.degree_id;
            document.querySelector('input[name="field"]').value = this.dataset.field;
            document.querySelector('select[name="graduation_year"]').value = this.dataset.graduation_year;
        });
    });
</script>