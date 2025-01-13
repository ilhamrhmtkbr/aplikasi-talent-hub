<?php

use ilhamrhmtkbr\App\Helper\NumberHelper;
use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;

?>
<section>
    <h1 class="section-title-with-marker">Employee Attendance</h1>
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
            $searchAction = '/hr/employee/attendance';
            $searchPlaceholder = 'Name...';
            require_once __DIR__ . '/../../Components/_filter/BySearch.php';

            $listName = 'Sort';
            $listParam = 'orderBy';
            $listItem = ['old', 'new'];
            $listValue = ['ASC', 'DESC'];
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Status';
            $listParam = 'status';
            $listItem = ['Present', 'Late', 'Absent', 'On Leave'];
            $listValue = $listItem;
            require __DIR__ . '/../../Components/_filter/ByList.php';
            ?>
        </div>
        <hr>
        <h3>By Date</h3>
        <div class="filters">
            <?php
            $listName = 'Attendance Date From';
            $listParam = 'attendance_date_from';
            require __DIR__ . '/../../Components/_filter/ByDate.php';

            $listName = 'Attendance Date Until';
            $listParam = 'attendance_date_until';
            require __DIR__ . '/../../Components/_filter/ByDate.php';

            $floatName = 'danger-attendance-date-until';
            if (isset($_GET['attendance_date_from']) && (!isset($_GET['attendance_date_until']))) {
                $session = [
                    'float' => [
                        'type' => 'danger',
                        'message' => 'Attendance Date Until Tidak Boleh Kosong',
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
                                <td <?= ($key == 'attendance_date' || $key == 'check_in_time' || $key == 'check_out_time' || $key == 'status' || $key == 'created_at' || $key == 'updated_at' || $key == 'late_penalty') ? "style='text-align:center;'" : '' ?>>
                                    <?php if ($key == 'attendance_date' || $key == 'check_in_time' || $key == 'check_out_time' || $key == 'created_at' || $key == 'updated_at') {
                                        echo $value !== null ? TimeHelper::getTime($value) : '-';
                                    } elseif ($key == 'late_penalty') {
                                        echo $value !== null ? NumberHelper::convertNumberToRupiah($value) : '-';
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
        require_once __DIR__ . '/../../Components/Pagination.php'
        ?>
    <?php else : ?>
        <p class="text-error-msg">No result</p>
    <?php endif ?>
</section>