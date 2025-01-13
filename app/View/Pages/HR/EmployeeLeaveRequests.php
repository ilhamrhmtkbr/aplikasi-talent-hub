<?php

use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;

?>
<section>
    <h1 class="section-title-with-marker">Employee Leave Request</h1>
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
            $searchAction = '/hr/employee/leave-requests';
            $searchPlaceholder = 'Name...';
            require_once __DIR__ . '/../../Components/_filter/BySearch.php';

            $listName = 'Sort';
            $listParam = 'orderBy';
            $listItem = ['old', 'new'];
            $listValue = ['ASC', 'DESC'];
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Leave Type';
            $listParam = 'leave_type';
            $listItem = ['Sick', 'Vacation', 'Personal', 'Unpaid'];
            $listValue = $listItem;
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Sort';
            $listParam = 'status';
            $listItem = ['Pending', 'Approved', 'Rejected'];
            $listValue = $listItem;
            require __DIR__ . '/../../Components/_filter/ByList.php';
            ?>
        </div>
        <hr>
        <h3>By Date</h3>
        <div class="filters">
            <?php
            $listName = 'Leave Request Start Date From';
            $listParam = 'leave_request_start_date_from';
            require __DIR__ . '/../../Components/_filter/ByDate.php';

            $listName = 'Leave Request Start Date Until';
            $listParam = 'leave_request_start_date_until';
            require __DIR__ . '/../../Components/_filter/ByDate.php';

            $floatName = 'danger-leave-request-date-until';
            if (isset($_GET['leave_request_start_date_from']) && (!isset($_GET['leave_request_start_date_until']))) {
                $session = [
                    'float' => [
                        'type' => 'danger',
                        'message' => 'leave-request Start Date Until Tidak Boleh Kosong',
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
                                    <?php if ($key == 'start_date' || $key == 'end_date' || $key == 'created_at' || $key == 'updated_at') {
                                        echo $value !== null ? TimeHelper::getTimeBasic($value) : '-';
                                    } else {
                                        echo $value;
                                    } ?>
                                </td>
                            <?php endforeach ?>
                            <td class="action" style="text-align:center;">
                                <a href="#form-update-employee-leave-request" class="edit"
                                    data-leaverequestid="<?= $items['id'] ?>"
                                    data-employeeid="<?= $items['email'] ?>"
                                    data-leavetype="<?= $items['leave_type'] ?>"
                                    data-startdate="<?= $items['start_date'] ?>"
                                    data-enddate="<?= $items['end_date'] ?>"
                                    data-status="<?= $items['status'] ?>"
                                    data-remarks="<?= $items['remarks'] ?>">Edit</a>
                                <form action=" /hr/employee/leave-request" method="POST">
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

        $floatName = 'success-delete-employee-leave-request';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-delete-employee-leave-request';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';
        ?>
    <?php else : ?>
        <p class="text-error-msg">No result</p>
    <?php endif ?>

    <br>
    <br id="form-update-employee-leave-request">
    <br>
    <br>

    <form action="/hr/employee/leave-request" method="POST" class="gen-form">
        <p class="gen-form-title"><span id="form-title">Add</span> Employee Leave Requests</p>
        <input type="hidden" name="id" id="editId" value="">
        <?php

        $floatName = 'success-update-employee-leave-request';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-update-employee-leave-request';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $name = 'employee_id';
        $inputType = 'email';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'leave_type';
        $options = ['Sick', 'Vacation', 'Personal', 'Unpaid'];
        require __DIR__ . '/../../Components/_form/InputSelect.php';

        $name = 'start_date';
        $inputType = 'date';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'end_date';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'status';
        $options = ['Pending', 'Approved', 'Rejected'];
        require __DIR__ . '/../../Components/_form/InputSelect.php';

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
            document.querySelector('#editId').setAttribute('value', this.dataset.leaverequestid);
            document.querySelector('input[name="employee_id"]').setAttribute('value', this.dataset.employeeid);
            document.querySelector('input[name="employee_id"]').readOnly = true;
            document.querySelector('select[name="leave_type"]').value = this.dataset.leavetype;
            document.querySelector('input[name="start_date"]').setAttribute('value', this.dataset.startdate);
            document.querySelector('input[name="end_date"]').value = this.dataset.enddate;
            document.querySelector('select[name="status"]').value = this.dataset.status;
            document.querySelector('input[name="remarks"]').value = this.dataset.remarks;
        });
    });
</script>