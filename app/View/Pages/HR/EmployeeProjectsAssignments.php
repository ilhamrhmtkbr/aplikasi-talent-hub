<?php

use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;

?>
<section>
    <h1 class="section-title-with-marker">Employee Projects Assignments</h1>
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
            $searchAction = '/hr/employee/project-assignmentss';
            $searchPlaceholder = 'Name...';
            require_once __DIR__ . '/../../Components/_filter/BySearch.php';

            $listName = 'Sort';
            $listParam = 'orderBy';
            $listItem = ['old', 'new'];
            $listValue = ['ASC', 'DESC'];
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Roles';
            $listParam = 'role';
            $listItem = array_values($data['company_employee_projects']);
            $listValue = $listItem;
            require __DIR__ . '/../../Components/_filter/ByList.php';
            ?>
        </div>
    </div>

    <?php if (count($data['employee_project_assignments']['results']) > 0) : ?>
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>No. </th>
                        <?php foreach (array_keys((array)$data['employee_project_assignments']['results'][0]) as $key): ?>
                            <?php if ($key == 'id' || $key == 'email') {
                                continue;
                            } ?>
                            <th><?= StringHelper::toCapitalize($key) ?></th>
                        <?php endforeach ?>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $counter = 1;
                    foreach ($data['employee_project_assignments']['results'] as $items) : ?>
                        <tr>
                            <td><?= $counter++ ?></td>
                            <?php foreach ($items as $key => $value) : ?>
                                <?php if ($key == 'id' || $key == 'email') {
                                    continue;
                                } ?>
                                <td <?= ($key == 'assigned_date') ? "style='text-align:center;'" : '' ?>>
                                    <?php if ($key == 'assigned_date') {
                                        echo TimeHelper::getTime($value);
                                    } else {
                                        echo $value;
                                    } ?>
                                </td>
                            <?php endforeach ?>
                            <td class="action" style="text-align:center;">
                                <a href="/hr/employee/details?id=<?= $items['email'] ?>" class="text-warning" style="margin-right: var(--m);">Detail</a>
                                <a href="#form-update-employee-project-assignment" class="edit"
                                    data-project_assignment_id="<?= $items['id'] ?>"
                                    data-email="<?= $items['email'] ?>"
                                    data-project_id="<?= array_search($items['project_name'], $data['company_employee_projects']) ?>"
                                    data-role_in_project="<?= $items['role_in_project'] ?>"
                                    data-assigned_date="<?= $items['assigned_date'] ?>">Edit</a>
                                <form action="/hr/employee/project-assignment" method="POST">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <input type="hidden" name="id" value="<?= $items['id'] ?>">
                                    <button onclick="return confirm('Apakah kamu yakin ingin menghapus item ini?')" type="submit" class="delete button-clear-style">Delete</a>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <?php
        $data['total-page'] = $data['employee_project_assignments']['total-page'];
        require_once __DIR__ . '/../../Components/Pagination.php'
        ?>
    <?php else : ?>
        <p class="text-error-msg">No result</p>
    <?php endif ?>

    <?php
    $floatName = 'success-delete-employee-project-assignment';
    require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

    $floatName = 'error-delete-employee-project-assignment';
    require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';
    ?>

    <br>
    <br id="form-update-employee-project-assignment">
    <br>
    <br>

    <form action="/hr/employee/project-assignment" method="POST" class="gen-form">
        <p class="gen-form-title"><span id="form-title">Add</span> Employee</p>
        <input type="hidden" name="id" id="editId" value="">
        <?php

        $floatName = 'success-update-employee-project-assignment';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-update-employee-project-assignment';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $name = 'email';
        $inputType = 'email';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'project_id';
        $options = $data['company_employee_projects'];
        require __DIR__ . '/../../Components/_form/InputSelect.php';

        $name = 'role_in_project';
        $inputType = 'text';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'assigned_date';
        $inputType = 'date';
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
            document.getElementById('form-title').innerHTML = 'Update';
            document.querySelector('#editId').setAttribute('value', this.dataset.project_assignment_id);
            document.querySelector('input[name="email"]').setAttribute('value', this.dataset.email);
            document.querySelector('input[name="email"]').readOnly = true;
            document.querySelector('select[name="project_id"]').value = this.dataset.project_id;
            document.querySelector('input[name="role_in_project"]').value = this.dataset.role_in_project;
            document.querySelector('input[name="assigned_date"]').setAttribute('value', this.dataset.assigned_date);
        });
    });
</script>