<?php

use ilhamrhmtkbr\App\Helper\TimeHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;

?>

<section>
    <h1 class="section-title-with-marker">Portfolio</h1>
    <?= \ilhamrhmtkbr\App\Helper\Components\GenerateBreadcrumbHelper::getComponent() ?>

    <div class="card-wrapper">
        <div class="card-wrapper-action">
            <h3>Filter</h3>
            <a href="<?= UrlHelper::getPathInfo() ?>" class="button btn-danger">Reset Filter</a>
        </div>
        <div class="filters">
            <?php
            $searchAction = '/user/portfolio/portfolio';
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

    <?php if (count($data['results']) > 0) : ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--l)">
            <?php foreach ($data['results'] as $items) : ?>
                <div class="card-wrapper">
                    <img src="/assets/img/<?= $items->picture ?>" class="picture-default">
                    <div>
                        <div class="card-wrapper-title"><?= $items->title ?></div>
                        <p><?= $items->description ?></p>
                        <small style="color: var(--link-color);"><?= $items->link ?></small>
                    </div>
                    <div class="card-wrapper-action">
                        <a class="edit" href="#form-update"
                            data-edit_id="<?= $items->id ?>"
                            data-title="<?= $items->title ?>"
                            data-description="<?= $items->description ?>"
                            data-link="<?= $items->link ?>"
                            data-picture="<?= $items->picture ?>">Edit</a>
                        <form action="/user/profile/portfolio" method="POST">
                            <input type="hidden" name="_method" value="DELETE">
                            <input type="hidden" name="id" value="<?= $items->id ?>">
                            <input type="hidden" name="image" value="<?= $items->picture ?>">
                            <button onclick="return confirm('Apakah kamu yakin ingin menghapus item ini?')" type="submit" class="delete button-clear-style">Delete</a>
                        </form>
                    </div>
                    <p class="card-wrapper-date-time">
                        <?= TimeHelper::getTimeBasic($items->created_at) ?>
                    </p>
                </div>
            <?php endforeach ?>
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

    <form action="/user/profile/portfolio" method="POST" class="gen-form" enctype="multipart/form-data" accept="image/*">
        <p class="gen-form-title"><span>Add</span> Portfolio</p>
        <input type="hidden" name="id" id="edit_id" value="">
        <?php

        $badgeName = 'success-update-profile-portfolio';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $badgeName = 'error-update-profile-portfolio';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $inputType = 'text';

        $name = 'picture';
        require __DIR__ . '/../../Components/_form/InputImage.php';

        $name = 'title';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'description';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'link';
        require __DIR__ . '/../../Components/_form/InputText.php';
        ?>
        <br>
        <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
    </form>
</section>

<script>
    const buttonEdit = document.querySelectorAll('.edit');
    buttonEdit.forEach((button) => {
        button.addEventListener('click', function() {
            document.getElementsByTagName('span')[0].innerHTML = 'Update';
            document.querySelector('#imageOld').src = '/assets/img/' + this.dataset.picture;
            document.querySelector('#edit_id').value = this.dataset.edit_id;
            document.querySelector('input[name="title"]').value = this.dataset.title;
            document.querySelector('input[name="description"]').value = this.dataset.description;
            document.querySelector('input[name="link"]').value = this.dataset.link;
        });
    });
</script>