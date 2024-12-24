<?php

use ilhamrhmtkbr\App\Helper\NumberHelper;
use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;

if (!isset($_GET['id'])) {
    header('Location: ' . '/hr/employees');
    exit;
}
?>

<section>
    <h1 class="section-title-with-marker">Employee Details</h1>
    <?= \ilhamrhmtkbr\App\Helper\Components\GenerateBreadcrumbHelper::getComponent() ?>

    <div class="employee__container">
        <h2>Employee</h2>

        <div class="card-wrapper">
            <p class="employee__data__title">Personal</p>
            <div class="employee__data__box">
                <div class="employee__data__wrapper">
                    <div class="employee__data__item__key">Name</div>
                    <div class="employee__data__item__value"><?= $data['employee_data'][0]['name'] ?> </div>
                </div>
                <div class="employee__data__wrapper">
                    <div class="employee__data__item__key">Email</div>
                    <div class="employee__data__item__value"><?= $data['employee_data'][0]['email'] ?> </div>
                </div>
                <div class="employee__data__wrapper">
                    <div class="employee__data__item__key">Role</div>
                    <div class="employee__data__item__value"><?= $data['employee_data'][0]['role'] ?> </div>
                </div>
                <div class="employee__data__wrapper">
                    <div class="employee__data__item__key">Department</div>
                    <div class="employee__data__item__value"><?= $data['employee_data'][0]['department'] ?> </div>
                </div>
                <div class="employee__data__wrapper">
                    <div class="employee__data__item__key">Salary</div>
                    <div class="employee__data__item__value"><?= NumberHelper::convertNumberToRupiah($data['employee_data'][0]['salary']) ?> </div>
                </div>
                <div class="employee__data__wrapper">
                    <div class="employee__data__item__key">Hire Date</div>
                    <div class="employee__data__item__value"><?= TimeHelper::getTime($data['employee_data'][0]['hire_date']) ?> </div>
                </div>
                <div class="employee__data__wrapper">
                    <div class="employee__data__item__key">Status</div>
                    <div class="employee__data__item__value"><?= $data['employee_data'][0]['status'] ?> </div>
                </div>
                <div class="employee__data__wrapper">
                    <div class="employee__data__item__key">Created At</div>
                    <div class="employee__data__item__value"><?= TimeHelper::getTime($data['employee_data'][0]['created_at']) ?> </div>
                </div>
            </div>
        </div>

        <div class="card-wrapper">
            <p class="employee__data__title">Attendance</p>
            <?php if ($data['employee_attendance']) : ?>
                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>No. </th>
                                <?php foreach (array_keys($data['employee_attendance'][0]) as $name): ?>
                                    <th><?= StringHelper::toCapitalize($name) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1;
                            foreach ($data['employee_attendance'] as $items) : ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <?php foreach ($items as $key => $value) : ?>
                                        <td style="text-align:center">
                                            <?php if ($key == 'attendance_date' || $key == 'created_at' || $key == 'updated_at') {
                                                echo $value != null ? TimeHelper::getTime($value) : '-';
                                            } elseif ($key == 'check_in_time' || $key == 'check_out_time') {
                                                echo $value != null ? TimeHelper::getClock($value) : '-';
                                            } else {
                                                echo $value;
                                            }
                                            ?></td>
                                    <?php endforeach ?>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <p class="text-error-msg"> Employee belum mengatur data </p>
            <?php endif ?>

        </div>

        <div class="card-wrapper">
            <p class="employee__data__title">Contracts</p>
            <?php if ($data['employee_contracts']) : ?>
                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>No. </th>
                                <?php foreach (array_keys($data['employee_contracts'][0]) as $name): ?>
                                    <th><?= StringHelper::toCapitalize($name) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1;
                            foreach ($data['employee_contracts'] as $items) : ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <?php foreach ($items as $key => $value) : ?>
                                        <td style="text-align:center;"
                                            <?= $key == 'contract_terms' ? "class='fit'" : '' ?>>
                                            <?php if ($key == 'contract_start_date' || $key == 'contract_end_date' || $key == 'created_at' || $key == 'updated_at') {
                                                echo TimeHelper::getTime($value);
                                            } else if ($key == 'salary') {
                                                echo NumberHelper::convertNumberToRupiah($value);
                                            } else {
                                                echo $value;
                                            }
                                            ?>
                                        </td>
                                    <?php endforeach ?>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <p class="text-error-msg"> Employee belum mengatur data </p>
            <?php endif ?>

        </div>

        <div class="card-wrapper">
            <p class="employee__data__title">Leave Requests</p>

            <?php if ($data['employee_leave_request']) : ?>
                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>No. </th>
                                <?php foreach (array_keys($data['employee_leave_request'][0]) as $name): ?>
                                    <th><?= StringHelper::toCapitalize($name) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1;
                            foreach ($data['employee_leave_request'] as $items) : ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <?php foreach ($items as $key => $value) : ?>
                                        <td <?= $key != 'remarks' ? "style='text-align:center'" : '' ?>>
                                            <?php if ($key == 'start_date' || $key == 'end_date' || $key == 'created_at' || $key == 'updated_at') {
                                                echo TimeHelper::getTime($value);
                                            } else {
                                                echo $value;
                                            } ?>
                                        </td>
                                    <?php endforeach ?>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <p class="text-error-msg"> Employee belum mengatur data </p>
            <?php endif ?>

        </div>

        <div class="card-wrapper">
            <p class="employee__data__title">Overtime</p>

            <?php if ($data['employee_overtime']) : ?>
                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>No. </th>
                                <?php foreach (array_keys($data['employee_overtime'][0]) as $name): ?>
                                    <th><?= StringHelper::toCapitalize($name) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1;
                            foreach ($data['employee_overtime'] as $items) : ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <?php foreach ($items as $key => $value) : ?>
                                        <td <?= $key != 'remarks' ? "style='text-align:center'" : '' ?>>
                                            <?php if ($key == 'overtime_date' || $key == 'created_at' || $key == 'updated_at') {
                                                echo TimeHelper::getTime($value);
                                            } else if ($key == 'start_time' || $key == 'end_time') {
                                                echo $value != null ? TimeHelper::getClock($value) : '-';
                                            } else if ($key == 'overtime_rate' || $key == 'total_payment') {
                                                echo NumberHelper::convertNumberToRupiah($value);
                                            } else {
                                                echo $value;
                                            } ?>
                                        </td>
                                    <?php endforeach ?>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <p class="text-error-msg"> Employee belum mengatur data </p>
            <?php endif ?>

        </div>

        <div class="card-wrapper">
            <p class="employee__data__title">Payrolls</p>

            <?php if ($data['employee_payrolls']) : ?>
                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>No. </th>
                                <?php foreach (array_keys($data['employee_payrolls'][0]) as $name): ?>
                                    <th><?= StringHelper::toCapitalize($name) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1;
                            foreach ($data['employee_payrolls'] as $items) : ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <?php foreach ($items as $key => $value) : ?>
                                        <td <?= $key != 'remarks' ? "style='text-align:center'" : '' ?>>
                                            <?php if ($key == 'payroll_month' || $key == 'payment_date' || $key == 'created_at' || $key == 'updated_at') {
                                                echo TimeHelper::getTime($value);
                                            } else if ($key == 'base_salary' || $key == 'total_overtime' || $key == 'late_penalties' || $key == 'net_salary') {
                                                echo NumberHelper::convertNumberToRupiah($value);
                                            } else {
                                                echo $value;
                                            } ?>
                                        </td>
                                    <?php endforeach ?>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <p class="text-error-msg"> Employee belum mengatur data </p>
            <?php endif ?>
        </div>

        <div class="card-wrapper">
            <p class="employee__data__title">Project Assignments</p>

            <?php if ($data['employee_project_assignments']) : ?>
                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>No. </th>
                                <?php foreach (array_keys($data['employee_project_assignments'][0]) as $name): ?>
                                    <th><?= StringHelper::toCapitalize($name) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1;
                            foreach ($data['employee_project_assignments'] as $items) : ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <?php foreach ($items as $key => $value) : ?>
                                        <td <?= $key != 'remarks' ? "style='text-align:center'" : '' ?>
                                            <?= ($key != 'name' || $key != 'description') ? "class='fit'" : '' ?>>
                                            <?php if ($key == 'start_date' || $key == 'end_date' || $key == 'assigned_date' || $key == 'created_at' || $key == 'updated_at') {
                                                echo TimeHelper::getTime($value);
                                            } else {
                                                echo $value;
                                            } ?>
                                        </td>
                                    <?php endforeach ?>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <p class="text-error-msg"> Employee belum mengatur data </p>
            <?php endif ?>
        </div>
    </div>
</section>