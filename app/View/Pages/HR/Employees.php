<?php

use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;
use ilhamrhmtkbr\App\Helper\NumberHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;

?>
<section>
    <h1 class="section-title-with-marker">Employees</h1>
    <?= \ilhamrhmtkbr\App\Helper\Components\GenerateBreadcrumbHelper::getComponent() ?>

    <div class="card-wrapper">
        <h3>Explore</h3>
        <hr>
        <div style="display: flex; align-items: center; gap: var(--m); flex-wrap: wrap;">
            <a href="/hr/employee/attendance" class="button btn-primary">
                Attendance
            </a>
            <a href="/hr/employee/attendance-rules" class="button btn-primary">
                Attendance Rules
            </a>
            <a href="/hr/employee/contracts" class="button btn-primary">
                Contracts
            </a>
            <a href="/hr/employee/leave-requests" class="button btn-primary">
                Leave Request
            </a>
            <a href="/hr/employee/overtime" class="button btn-primary">
                Overtime
            </a>
            <a href="/hr/employee/payrolls" class="button btn-primary">
                Payrolls
            </a>
            <a href="/hr/employee/project-assignments" class="button btn-primary">
                Projects Assignments
            </a>
        </div>
    </div>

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
            $searchAction = '/hr/employees';
            $searchPlaceholder = 'Name...';
            require_once __DIR__ . '/../../Components/_filter/BySearch.php';

            $listName = 'Sort';
            $listParam = 'orderBy';
            $listItem = ['old', 'new'];
            $listValue = ['ASC', 'DESC'];
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Roles';
            $listParam = 'role';
            $listItem = array_values($data['employee_roles']);
            $listValue = $listItem;
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Departments';
            $listParam = 'department';
            $listItem = array_values($data['company_departments']);
            $listValue = $listItem;
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Status';
            $listParam = 'status';
            $listItem = ['Active', 'Inactive'];
            $listValue = $listItem;
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Salary';
            $listParam = 'salary';
            $listValue = [10000000, 11000000, 12000000, 13000000, 14000000, 15000000];
            $listItem = array_map(function ($value) {
                return 'Lebih Dari ' . NumberHelper::convertNumberToRupiah($value);
            }, $listValue);
            require __DIR__ . '/../../Components/_filter/ByList.php';
            ?>
        </div>
    </div>

    <?php if (count($data['employees']['results']) > 0) : ?>
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>No. </th>
                        <?php foreach (array_keys((array)$data['employees']['results'][0]) as $key): ?>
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
                    foreach ($data['employees']['results'] as $items) : ?>
                        <tr>
                            <td><?= $counter++ ?></td>
                            <?php foreach ($items as $key => $value) : ?>
                                <?php if ($key == 'id') {
                                    continue;
                                } ?>
                                <td <?= ($key == 'role' || $key == 'status' || $key == 'hire_date') ? "style='text-align:center;'" : '' ?>>
                                    <?php if ($key == 'created_at') {
                                        echo TimeHelper::getTimeBasic($value);
                                    } elseif ($key == 'hire_date') {
                                        echo TimeHelper::getTime($value);
                                    } elseif ($key == 'salary') {
                                        echo NumberHelper::convertNumberToRupiah($value);
                                    } else {
                                        echo $value;
                                    } ?>
                                </td>
                            <?php endforeach ?>
                            <td class="action" style="text-align:center;">
                                <a href="/hr/employee/details?id=<?= $items['email'] ?>" class="text-warning" style="margin-right: var(--m);">Detail</a>
                                <a href="#form-update-employee" class="edit"
                                    data-email="<?= $items['email'] ?>"
                                    data-role="<?= array_search($items['role'], $data['employee_roles']) ?>"
                                    data-department="<?= array_search($items['department'], $data['company_departments']) ?>"
                                    data-salary="<?= $items['salary'] ?>"
                                    data-hiredate="<?= $items['hire_date'] ?>"
                                    data-status="<?= $items['status'] ?>">Edit</a>
                                <form action="/hr/employee" method="POST">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <input type="hidden" name="user_id" value="<?= $items['email'] ?>">
                                    <button onclick="return confirm('Apakah kamu yakin ingin menghapus item ini?')" type="submit" class="delete button-clear-style">Delete</a>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <?php
        $data['total-page'] = $data['employees']['total-page'];
        require_once __DIR__ . '/../../Components/Pagination.php'
        ?>
    <?php else : ?>
        <p class="text-error-msg">No result</p>
    <?php endif ?>

    <?php
    $floatName = 'success-delete-employee';
    require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

    $floatName = 'error-delete-employee';
    require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';
    ?>

    <br>
    <br id="form-update-employee">
    <br>
    <br>

    <form action="/hr/employee" method="POST" class="gen-form">
        <p class="gen-form-title"><span>Add</span> Employee</p>
        <?php

        $floatName = 'success-update-employee';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-update-employee';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $name = 'email';
        $inputType = 'email';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'role';
        $options = $data['employee_roles'];
        require __DIR__ . '/../../Components/_form/InputSelect.php';

        $name = 'department';
        $options = $data['company_departments'];
        require __DIR__ . '/../../Components/_form/InputSelect.php';

        $name = 'salary';
        $inputType = 'number';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'hire_date';
        $inputType = 'date';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'status';
        $options = ['active', 'inactive'];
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
            document.querySelector('input[name="email"]').setAttribute('value', this.dataset.email);
            document.querySelector('input[name="email"]').readOnly = true;
            document.querySelector('select[name="role"]').value = this.dataset.role;
            document.querySelector('select[name="department"]').value = this.dataset.department;
            document.querySelector('input[name="salary"]').value = this.dataset.salary;
            document.querySelector('input[name="hire_date"]').setAttribute('value', this.dataset.hiredate);
            document.querySelector('select[name="status"]').value = this.dataset.status;
        });
    });
</script>