<?php

use ilhamrhmtkbr\App\Helper\NumberHelper;
use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;

?>

<section>
    <h1 class="section-title-with-marker">Payrolls</h1>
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
                            <th><?= StringHelper::toCapitalize($key) ?></th>
                        <?php endforeach ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $counter = 1;
                    foreach ($data['results'] as $items) : ?>
                        <tr>
                            <td><?= $counter++ ?></td>
                            <?php foreach ($items as $key => $value) : ?>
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
</section>