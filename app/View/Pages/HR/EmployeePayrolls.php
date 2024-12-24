<?php

use ilhamrhmtkbr\App\Helper\NumberHelper;
use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;

?>

<section>
    <h1 class="section-title-with-marker">Employee Payrolls</h1>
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
            <a href="<?= $_SERVER['PATH_INFO'] ?>" class="button btn-danger">Reset Filter</a>
        </div>
        <hr>
        <div class="filters">
            <?php
            $searchAction = '/hr/employee/payrolls';
            $searchPlaceholder = 'Name...';
            require_once __DIR__ . '/../../Components/_filter/BySearch.php';

            $listName = 'Sort';
            $listParam = 'orderBy';
            $listItem = ['old', 'new'];
            $listValue = ['ASC', 'DESC'];
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Total Overtime';
            $listParam = 'total_overtime';
            $listValue = [100000, 200000, 300000, 400000, 500000, 600000];
            $listItem = array_map(function ($value) {
                return 'Lebih Dari ' . NumberHelper::convertNumberToRupiah($value);
            }, $listValue);
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Base Salary';
            $listParam = 'base_salary';
            $listValue = [11000000, 12000000, 13000000, 14000000, 15000000];
            $listItem = array_map(function ($value) {
                return 'Lebih Dari ' . NumberHelper::convertNumberToRupiah($value);
            }, $listValue);
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Late Penalties';
            $listParam = 'late_penalties';
            $listValue = [10000, 20000, 30000, 40000, 50000, 60000, 70000, 80000];
            $listItem = array_map(function ($value) {
                return 'Lebih Dari ' . NumberHelper::convertNumberToRupiah($value);
            }, $listValue);
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Net Salary';
            $listParam = 'net_salary';
            $listValue = [11000000, 12000000, 13000000, 14000000, 15000000];
            $listItem = array_map(function ($value) {
                return 'Lebih Dari ' . NumberHelper::convertNumberToRupiah($value);
            }, $listValue);
            require __DIR__ . '/../../Components/_filter/ByList.php';
            ?>
        </div>
        <hr>
        <h3>By Date</h3>
        <div class="filters">
            <?php
            $listName = 'Payment Date From';
            $listParam = 'payment_date_from';
            require __DIR__ . '/../../Components/_filter/ByDate.php';

            $listName = 'Payment Date Until';
            $listParam = 'payment_date_until';
            require __DIR__ . '/../../Components/_filter/ByDate.php';

            $floatName = 'danger-payment-date-until';
            if (isset($_GET['payment_date_from']) && (!isset($_GET['payment_date_until']))) {
                $session = [
                    'float' => [
                        'type' => 'danger',
                        'message' => 'Payment Date Until Tidak Boleh Kosong',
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
                    foreach ($data['results'] as $items) : ?>
                        <tr>
                            <td><?= $counter++ ?></td>
                            <?php foreach ($items as $key => $value) : ?>
                                <?php if ($key == 'id' || $key == 'email') {
                                    continue;
                                } ?>
                                <td <?= ($key != 'name') ? "style='text-align:center;'" : '' ?>>
                                    <?php if ($key == 'payroll_month' || $key == 'payment_date' || $key == 'created_at' || $key == 'updated_at') {
                                        echo TimeHelper::getTimeBasic($value);
                                    } elseif ($key == 'base_salary' || $key == 'total_overtime' || $key == 'late_penalties' || $key == 'net_salary') {
                                        echo NumberHelper::convertNumberToRupiah($value);
                                    } else {
                                        echo $value;
                                    } ?>
                                </td>
                            <?php endforeach ?>
                            <td class="action" style="text-align:center;">
                                <a href="/hr/employee/details?id=<?= $items['email'] ?>" class="text-warning" style="margin-right: var(--m);">Detail</a>
                                <a href="#form-update-employee-payroll" class="edit"
                                    data-payroll_id="<?= $items['id'] ?>"
                                    data-email="<?= $items['email'] ?>"
                                    data-payrollmonth="<?= $items['payroll_month'] ?>"
                                    data-basesalary="<?= $items['base_salary'] ?>"
                                    data-totalovertime="<?= $items['total_overtime'] ?>"
                                    data-latepenalties="<?= $items['late_penalties'] ?>"
                                    data-status="<?= $items['status'] ?>"
                                    data-paymentdate="<?= $items['payment_date'] ?>"
                                    data-remarks="<?= $items['remarks'] ?>">Edit</a>
                                <form action=" /hr/employee/payroll" method="POST">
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
        $data['total-page'] = $data['total-page'];
        require_once __DIR__ . '/../../Components/Pagination.php';

        $floatName = 'success-delete-employee-payroll';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-delete-employee-payroll';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        ?>
    <?php else : ?>
        <p class="text-error-msg">No result</p>
    <?php endif ?>
    <br>
    <br id="form-update-employee-payroll">
    <br>
    <br>

    <form action="/hr/employee/payroll" method="POST" class="gen-form">
        <p class="gen-form-title"><span id="form-title">Add</span> Employee Payroll</p>
        <input type="hidden" name="id" id="editId" value="">
        <?php

        $floatName = 'success-update-employee-payroll';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-update-employee-payroll';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $name = 'email';
        $inputType = 'email';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'payroll_month';
        $inputType = 'date';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'base_salary';
        $inputType = 'number';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'total_overtime';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'late_penalties';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'status';
        $options = ['Pending', 'Paid'];
        require __DIR__ . '/../../Components/_form/InputSelect.php';

        $name = 'payment_date';
        $inputType = 'date';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'remarks';
        $inputType = 'text';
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
            document.querySelector('#editId').setAttribute('value', this.dataset.payroll_id);
            document.querySelector('input[name="email"]').setAttribute('value', this.dataset.email);
            document.querySelector('input[name="email"]').readOnly = true;
            document.querySelector('input[name="payroll_month"]').setAttribute('value', this.dataset.payrollmonth);
            document.querySelector('input[name="base_salary"]').setAttribute('value', this.dataset.basesalary);
            document.querySelector('input[name="total_overtime"]').setAttribute('value', this.dataset.totalovertime);
            document.querySelector('input[name="late_penalties"]').setAttribute('value', this.dataset.latepenalties);
            document.querySelector('select[name="status"]').setAttribute('value', this.dataset.status);
            document.querySelector('input[name="payment_date"]').setAttribute('value', this.dataset.paymentdate);
            document.querySelector('input[name="remarks"]').setAttribute('value', this.dataset.remarks);
        });
    });
</script>