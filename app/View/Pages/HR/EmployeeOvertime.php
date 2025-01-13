<?php

use ilhamrhmtkbr\App\Helper\NumberHelper;
use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;

?>
<section>
    <h1 class="section-title-with-marker">Employee Overtime</h1>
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
            $searchAction = '/hr/employee/overtime';
            $searchPlaceholder = 'Name...';
            require_once __DIR__ . '/../../Components/_filter/BySearch.php';

            $listName = 'Sort';
            $listParam = 'orderBy';
            $listItem = ['old', 'new'];
            $listValue = ['ASC', 'DESC'];
            require __DIR__ . '/../../Components/_filter/ByList.php';
            ?>
        </div>
        <hr>
        <h3>By Date</h3>
        <div class="filters">
            <?php
            $listName = 'Overtime Date From';
            $listParam = 'overtime_date_from';
            require __DIR__ . '/../../Components/_filter/ByDate.php';

            $listName = 'Overtime Date Until';
            $listParam = 'overtime_date_until';
            require __DIR__ . '/../../Components/_filter/ByDate.php';

            $floatName = 'danger-overtime-date-until';
            if (isset($_GET['overtime_date_from']) && (!isset($_GET['overtime_date_until']))) {
                $session = [
                    'float' => [
                        'type' => 'danger',
                        'message' => 'Overtime Date Until Tidak Boleh Kosong',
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
                                <td <?= $key == 'remarks' ? "class='fit'" : '' ?>
                                    <?= ($key != 'name' || $key != 'remarks') ? "style='text-align:center;'" : '' ?>>
                                    <?php if ($key == 'overtime') {
                                        echo $value !== null ? TimeHelper::getTimeBasic($value) : '-';
                                    } else if ($key == 'start_time' || $key == 'end_time') {
                                        echo $value !== null ? TimeHelper::getClock($value) : '-';
                                    } else if ($key == 'overtime_rate' || $key == 'total_payment') {
                                        echo $value !== null ? NumberHelper::convertNumberToRupiah($value) : '-';
                                    } else {
                                        echo $value;
                                    } ?>
                                </td>
                            <?php endforeach ?>
                            <td class="action" style="text-align:center;">
                                <a href="#form-update-employee-overtime" class="edit"
                                    data-overtimeid="<?= $items['id'] ?>"
                                    data-employeeid="<?= $items['email'] ?>"
                                    data-overtimedate="<?= $items['overtime_date'] ?>"
                                    data-starttime="<?= $items['start_time'] ?>"
                                    data-endtime="<?= $items['end_time'] ?>"
                                    data-overtimerate="<?= $items['overtime_rate'] ?>"
                                    data-remarks="<?= $items['remarks'] ?>">Edit</a>
                                <form action="/hr/employee/overtime" method="POST">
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

        $floatName = 'success-delete-employee-overtime';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-delete-employee-overtime';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';
        ?>
    <?php else : ?>
        <p class="text-error-msg">No result</p>
    <?php endif ?>

    <br>
    <br id="form-update-employee-overtime">
    <br>
    <br>

    <form action="/hr/employee/overtime" method="POST" class="gen-form">
        <p class="gen-form-title"><span id="form-title">Add</span> Employee Overtimes</p>
        <input type="hidden" name="id" id="editId" value="">
        <?php

        $floatName = 'success-update-employee-overtime';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-update-employee-overtime';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $name = 'employee_id';
        $inputType = 'email';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'overtime_date';
        $inputType = 'date';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'start_time';
        $inputType = 'time';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'end_time';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'overtime_rate';
        $inputType = 'number';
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
            document.querySelector('#editId').setAttribute('value', this.dataset.overtimeid);
            document.querySelector('input[name="employee_id"]').setAttribute('value', this.dataset.employeeid);
            document.querySelector('input[name="employee_id"]').readOnly = true;
            document.querySelector('input[name="overtime_date"]').setAttribute('value', this.dataset.overtimedate);
            document.querySelector('input[name="start_time"]').setAttribute('value', this.dataset.starttime);
            document.querySelector('input[name="end_time"]').value = this.dataset.endtime;
            document.querySelector('input[name="overtime_rate"]').value = this.dataset.overtimerate;
            document.querySelector('input[name="remarks"]').value = this.dataset.remarks;
        });
    });
</script>