<?php

use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;

?>

<section>
    <h1 class="section-title-with-marker">Skill</h1>
    <?= \ilhamrhmtkbr\App\Helper\Components\GenerateBreadcrumbHelper::getComponent() ?>

    <div class="card-wrapper">
        <div class="card-wrapper-action">
            <h3>Filter</h3>
            <a href="<?= UrlHelper::getPathInfo() ?>" class="button btn-danger">Reset Filter</a>
        </div>
        <div class="filters">
            <?php
            $searchAction = '/user/advance/skill';
            $searchPlaceholder = 'Name...';
            require_once __DIR__ . '/../../Components/_filter/BySearch.php';

            $listName = 'Sort';
            $listItem = ['old', 'new'];
            $listValue = ['ASC', 'DESC'];
            $listParam = 'orderBy';
            require_once __DIR__ . '/../../Components/_filter/ByList.php';
            ?>
        </div>
    </div>

    <?php if (count($data['results']) > 0) : ?>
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
                                <td <?= $key == 'rating' ? "style='text-align:center;'" : '' ?>
                                    <?= $key == 'description' ? "class='fit'" : '' ?> />
                                <?= $key == 'created_at' ? TimeHelper::getTimeBasic($value) : $value ?>
                                </td>
                            <?php endforeach ?>
                            <td class="action">
                                <a class="edit" href="#form-update"
                                    data-edit_id="<?= $items->id ?>"
                                    data-name="<?= $items->name ?>"
                                    data-rating="<?= $items->rating ?>"
                                    data-description="<?= $items->description ?>">Edit</a>
                                <form action="/user/advance/skill" method="POST">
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

    <form action="/user/advance/skill" method="POST" class="gen-form">
        <p class="gen-form-title"><span>Add</span> Skill</p>
        <input type="hidden" name="id" id="edit_id" value="">
        <?php

        $badgeName = 'success-update-advance-skill';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $badgeName = 'error-update-advance-skill';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $inputType = 'text';

        $name = 'name';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'rating';
        $options = ['1', '2', '3', '4', '5'];
        require __DIR__ . '/../../Components/_form/InputSelect.php';

        $name = 'description';
        require __DIR__ . '/../../Components/_form/InputText.php';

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
            document.querySelector('input[name="name"]').value = this.dataset.name;
            document.querySelector('select[name="rating"]').value = this.dataset.rating;
            document.querySelector('input[name="description"]').value = this.dataset.description;
        });
    });
</script>