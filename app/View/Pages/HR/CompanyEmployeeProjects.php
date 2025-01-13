<?php

use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;

?>

<section>
    <h1 class="section-title-with-marker">Company Employee Projects</h1>
    <?= \ilhamrhmtkbr\App\Helper\Components\GenerateBreadcrumbHelper::getComponent() ?>

    <div class="card-wrapper">
        <div class="card-wrapper-action">
            <h3>Filter</h3>
            <div onclick="
                const url = new window.URL(window.location.href); 
                let origin = url.origin;
                let pathname = url.pathname;
                let search = url.search;
                const download = origin + pathname + '/download' + search;
                window.open(download, '_blank');
                "
                class="button btn-primary">Download Pdf</div>
            <a href="<?= UrlHelper::getPathInfo() ?>" class="button btn-danger">Reset Filter</a>
        </div>
        <hr>
        <div class="filters">
            <?php
            $searchAction = '/hr/company/employee/projects';
            $searchPlaceholder = 'Name...';
            require_once __DIR__ . '/../../Components/_filter/BySearch.php';

            $listName = 'Sort';
            $listParam = 'orderBy';
            $listItem = ['old', 'new'];
            $listValue = ['ASC', 'DESC'];
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Status';
            $listParam = 'status';
            $listItem = ['Ongoing', 'Completed', 'On Hold'];
            $listValue = ['ongoing', 'completed', 'on-hold'];
            require __DIR__ . '/../../Components/_filter/ByList.php';
            ?>
        </div>
        <hr>
        <h3>By Date</h3>
        <div class="filters">
            <?php
            $listName = 'Created At From';
            $listParam = 'created_at_from';
            require __DIR__ . '/../../Components/_filter/ByDate.php';

            $listName = 'Created At Until';
            $listParam = 'created_at_until';
            require __DIR__ . '/../../Components/_filter/ByDate.php';

            $floatName = 'danger-created-at-until';
            if (isset($_GET['created_at_from']) && (!isset($_GET['created_at_until']))) {
                $session = [
                    'float' => [
                        'type' => 'danger',
                        'message' => 'Created At Until Tidak Boleh Kosong',
                        'name' => $floatName
                    ]
                ];
            }
            require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';
            ?>

            <div class="button bg-primary" onclick="
                const currUrl = new window.URL(window.location.href);
                currUrl.hash = '';
                window.location = currUrl.href;
            ">
                Search
            </div>

        </div>

    </div>

    <?php if (count($data['results']) > 0) : ?>
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>No. </th>
                        <?php foreach (array_keys((array)$data['results'][0]) as $key): ?>
                            <?php if ($key == 'id') {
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
                                <?php if ($key == 'id') {
                                    continue;
                                } ?>
                                <td <?= ($key == 'name' || $key == 'description') ? "class='fit'" : '' ?>
                                    <?= ($key == 'status' || $key == 'start_date' || $key == 'end_date' || $key == 'created_at' || $key == 'updated_at') ? "style='text-align:center;'" : '' ?>>
                                    <?php if ($key == 'start_date' || $key == 'end_date' || $key == 'created_at' || $key == 'updated_at') {
                                        echo TimeHelper::getTimeBasic($value);
                                    } else {
                                        echo $value;
                                    } ?>
                                </td>
                            <?php endforeach ?>
                            <td class="action" style="text-align:center;">
                                <a href="#form-update-company-employee-project" class="edit"
                                    data-projectid="<?= $items['id'] ?>"
                                    data-name="<?= $items['name'] ?>"
                                    data-description="<?= $items['description'] ?>"
                                    data-startdate="<?= $items['start_date'] ?>"
                                    data-enddate="<?= $items['end_date'] ?>"
                                    data-status="<?= $items['status'] ?>">Edit</a>
                                <form action="/hr/company/employee/project" method="POST">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <input type="hidden" name="id" value="<?= $items['id'] ?>">
                                    <input type="hidden" name="employee_id" value="<?= $items['name'] ?>">
                                    <button onclick="return confirm('Apakah kamu yakin ingin menghapus item ini?')" type="submit" class="delete button-clear-style">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <?php
        $data['total-page'] = $data['total-page'];
        require_once __DIR__ . '/../../Components/Pagination.php';

        $floatName = 'success-delete-company-employee-project';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-delete-company-employee-project';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        ?>
    <?php else : ?>
        <p class="text-error-msg">No result</p>
    <?php endif ?>
    <br>
    <br id="form-update-company-employee-project">
    <br>
    <br>

    <form action="/hr/company/employee/project" method="POST" class="gen-form">
        <p class="gen-form-title"><span id="form-title">Add</span> Company Employee Project</p>
        <input type="hidden" name="id" id="editId" value="">
        <?php

        $floatName = 'success-update-company-employee-project';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-update-company-employee-project';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $name = 'name';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'description';
        require __DIR__ . '/../../Components/_form/InputTextarea.php';

        $name = 'start_date';
        $inputType = 'date';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'end_date';
        $inputType = 'date';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'status';
        $options = ['ongoing', 'completed', 'on-hold'];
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
            document.getElementById('form-title').innerHTML = 'Update';
            document.querySelector('#editId').setAttribute('value', this.dataset.projectid);
            document.querySelector('input[name="name"]').setAttribute('value', this.dataset.name);
            document.querySelector('textarea[name="description"]').value = this.dataset.description;
            document.querySelector('input[name="start_date"]').setAttribute('value', this.dataset.startdate);
            document.querySelector('input[name="end_date"]').setAttribute('value', this.dataset.enddate);
            document.querySelector('select[name="status"]').value = this.dataset.status;
        });
    });
</script>