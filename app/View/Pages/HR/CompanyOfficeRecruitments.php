<?php

use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;

?>

<section>
    <h1 class="section-title-with-marker">Company Office Recruitments</h1>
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
            $searchAction = '/hr/company/office/recruitments';
            $searchPlaceholder = 'Name...';
            require_once __DIR__ . '/../../Components/_filter/BySearch.php';

            $listName = 'Sort';
            $listParam = 'orderBy';
            $listItem = ['old', 'new'];
            $listValue = ['ASC', 'DESC'];
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Status';
            $listParam = 'status';
            $listItem = ['Open', 'Closed'];
            $listValue = ['open', 'closed'];
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Departments';
            $listParam = 'department';
            $listItem = array_values($data['company_office_departments']);
            $listValue = $listItem;
            require __DIR__ . '/../../Components/_filter/ByList.php';
            ?>
        </div>
    </div>

    <?php if (count($data['company_office_recruitments']['results']) > 0) : ?>
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>No. </th>
                        <?php foreach (array_keys($data['company_office_recruitments']['results'][0]) as $key): ?>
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
                    foreach ($data['company_office_recruitments']['results'] as $items) : ?>
                        <tr>
                            <td><?= $counter++ ?></td>
                            <?php foreach ($items as $key => $value) : ?>
                                <?php if ($key == 'id') {
                                    continue;
                                } ?>
                                <td <?= $key == 'job_description' ? "class='fit'" : '' ?>
                                    <?= ($key == 'status' || $key == 'created_at' || $key == 'updated_at') ? "style='text-align:center;'" : '' ?>>
                                    <?php if ($key == 'created_at' || $key == 'updated_at') {
                                        echo TimeHelper::getTimeBasic($value);
                                    } else {
                                        echo $value;
                                    } ?>
                                </td>
                            <?php endforeach ?>
                            <td class="action" style="text-align:center;">
                                <a href="#form-update-company-office-recruitment" class="edit"
                                    data-jobid="<?= $items['id'] ?>"
                                    data-jobtitle="<?= $items['job_title'] ?>"
                                    data-jobdepartment="<?= array_search($items['department_name'], $data['company_office_departments']) ?>"
                                    data-jobdescription="<?= $items['job_description'] ?>"
                                    data-jobstatus="<?= $items['status'] ?>">Edit</a>
                                <form action=" /hr/company/office/recruitment" method="POST">
                                    <input type="hidden" name="_method" value="DELETE" />
                                    <input type="hidden" name="id" value="<?= $items['id'] ?>" />
                                    <button onclick="return confirm('Apakah kamu yakin ingin menghapus item ini?')" type="submit" class="delete button-clear-style">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <?php
        $data['total-page'] = $data['company_office_recruitments']['total-page'];
        require_once __DIR__ . '/../../Components/Pagination.php';

        $floatName = 'success-delete-company-office-recruitment';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-delete-company-office-recruitment';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        ?>
    <?php else : ?>
        <p class="text-error-msg">No result</p>
    <?php endif ?>
    <br>
    <br id="form-update-company-office-recruitment">
    <br>
    <br>

    <form action="/hr/company/office/recruitment" method="POST" class="gen-form">
        <p class="gen-form-title"><span id="form-title">Add</span> Company Office Departments</p>
        <input type="hidden" name="id" id="editId" value="">
        <?php

        $floatName = 'success-update-company-office-recruitment';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-update-company-office-recruitment';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $name = 'job_title';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'department';
        $options = $data['company_office_departments'];
        require __DIR__ . '/../../Components/_form/InputSelect.php';

        $name = 'job_description';
        require __DIR__ . '/../../Components/_form/InputTextarea.php';

        $name = 'status';
        $options = ['open', 'closed'];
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
            document.querySelector('#editId').setAttribute('value', this.dataset.jobid);
            document.querySelector('input[name="job_title"]').setAttribute('value', this.dataset.jobtitle);
            document.querySelector('select[name="department"]').value = this.dataset.jobdepartment;
            document.querySelector('textarea[name="job_description"]').value = this.dataset.jobdescription;
            document.querySelector('select[name="status"]').value = this.dataset.jobstatus;
        });
    });
</script>