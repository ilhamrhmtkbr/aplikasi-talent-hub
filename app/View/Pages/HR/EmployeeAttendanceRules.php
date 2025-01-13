<?php

use ilhamrhmtkbr\App\Helper\NumberHelper;
use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;

?>
<section>
    <h1 class="section-title-with-marker">Employee Attendance Rules</h1>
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
            $searchAction = '/hr/employee/attendance-rules';
            $searchPlaceholder = 'Rule Name...';
            require_once __DIR__ . '/../../Components/_filter/BySearch.php';

            $listName = 'Sort';
            $listParam = 'orderBy';
            $listItem = ['old', 'new'];
            $listValue = ['ASC', 'DESC'];
            require __DIR__ . '/../../Components/_filter/ByList.php'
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
                                <td <?= ($key != 'rule_name') ? "style='text-align:center;'" : '' ?>>
                                    <?php if ($key == 'start_time' || $key == 'end_time' || $key == 'late_threshold') {
                                        echo $value !== null ? TimeHelper::getClock($value) : '-';
                                    } else if ($key == 'created_at' || $key == 'updated_at') {
                                        echo $value !== null ? TimeHelper::getTimeBasic($value) : '-';
                                    } else if ($key == 'penalty_for_late') {
                                        echo NumberHelper::convertNumberToRupiah($value);
                                    } else {
                                        echo $value;
                                    } ?>
                                </td>
                            <?php endforeach ?>
                            <td class="action" style="text-align:center;">
                                <a href="#form-update-employee-attendance-rule" class="edit"
                                    data-attendanceruleid="<?= $items['id'] ?>"
                                    data-rulename="<?= $items['rule_name'] ?>"
                                    data-starttime="<?= $items['start_time'] ?>"
                                    data-endtime="<?= $items['end_time'] ?>"
                                    data-latethreshold="<?= $items['late_threshold'] ?>"
                                    data-penaltyforlate="<?= $items['penalty_for_late'] ?>">Edit</a>
                                <form action=" /hr/employee/attendance-rule" method="POST">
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

        $floatName = 'success-delete-employee-attendance-rule';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-delete-employee-attendance-rule';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';
        ?>
    <?php else : ?>
        <p class="text-error-msg">No result</p>
    <?php endif ?>

    <br>
    <br id="form-update-employee-attendance-rule">
    <br>
    <br>

    <form action="/hr/employee/attendance-rule" method="POST" class="gen-form">
        <p class="gen-form-title"><span id="form-title">Add</span> Employee Attendance Rule</p>
        <input type="hidden" name="id" id="editId" value="">
        <?php

        $floatName = 'success-update-employee-attendance-rule';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-update-employee-attendance-rule';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $name = 'rule_name';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'start_time';
        $inputType = 'time';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'end_time';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'late_threshold';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'penalty_for_late';
        $inputType = 'number';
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
            document.querySelector('#editId').setAttribute('value', this.dataset.attendanceruleid);
            document.querySelector('input[name="rule_name"]').setAttribute('value', this.dataset.rulename);
            document.querySelector('input[name="start_time"]').value = this.dataset.starttime;
            document.querySelector('input[name="end_time"]').value = this.dataset.endtime;
            document.querySelector('input[name="late_threshold"]').value = this.dataset.latethreshold;
            document.querySelector('input[name="penalty_for_late"]').setAttribute('value', this.dataset.penaltyforlate);
        });
    });
</script>