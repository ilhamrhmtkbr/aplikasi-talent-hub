<?php

use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;

?>

<section>
    <h1 class="section-title-with-marker">Attendance</h1>
    <?= \ilhamrhmtkbr\App\Helper\Components\GenerateBreadcrumbHelper::getComponent() ?>

    <div class="card-wrapper" style="width: max-content; height: max-content;">
        <img src="/assets/employee-check.png" style="width: 150px; height: 150px;">
        <hr>
        <a href="/assets/employee-check.png" download="employee-check.png" style="font-size: var(--s); text-decoration: underline; text-align: center;" class="text-primary">Download Qr Code</a>
        <button class="button bg-primary" style="place-self: center;" id="open-camera">Scan Sekarang</button>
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

            $listName = 'Sort';
            $listParam = 'orderBy';
            $listItem = ['old', 'new'];
            $listValue = ['ASC', 'DESC'];
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Status';
            $listParam = 'status';
            $listValue = ['Present', 'Late', 'Absent', 'On Leave'];
            $listItem = $listValue;
            require __DIR__ . '/../../Components/_filter/ByList.php';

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
                                <td style='text-align:center;'>
                                    <?php if ($key == 'attendance_date' || $key == 'created_at' || $key == 'updated_at') {
                                        echo $value !== null ? TimeHelper::getTimeBasic($value) : '-';
                                    } elseif ($key == 'check_in_time' || $key == 'check_out_time') {
                                        echo $value !== null ? TimeHelper::getClock($value) : '-';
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

<?php

$floatName = 'success-attendance-check';
require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

$floatName = 'error-attendance-check';
require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

?>

<div class="modal" id="modal" style="display: none;">
    <div class="modal-box">
        <div class="modal-header">
            <p>Attendance</p>
            <div style="font-size: var(--s); color: var(--red-color); cursor: pointer;" onclick="document.getElementById('modal').style.display = 'none'">
                Close
            </div>
        </div>
        <div class="modal-content">
            <div id="reader"></div>
        </div>
        <div class="modal-footer">
            <p>Scan Qr Code</p>
        </div>
    </div>
</div>

<script>
    const openCameraButton = document.getElementById("open-camera");
    const reader = document.getElementById("reader");
    let html5QrCode;

    function startScanning() {
        document.getElementById('modal').style.display = 'grid';

        function onScanSuccess(decodedText, decodedResult) {
            location.href = decodedText
        }

        function onScanFailure(error) {
            // location.reload();
        }

        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", {
                fps: 10,
                qrbox: {
                    width: 250,
                    height: 250
                }
            },
            /* verbose= */
            false);
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    }

    openCameraButton.addEventListener("click", startScanning);
</script>