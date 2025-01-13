<?php

use ilhamrhmtkbr\App\Helper\NumberHelper;
use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;

?>

<section>
    <h1 class="section-title-with-marker">Company Office Financial Transactions</h1>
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
            $searchAction = '/hr/company/office/financial-transactions';
            $searchPlaceholder = 'Description...';
            require_once __DIR__ . '/../../Components/_filter/BySearch.php';

            $listName = 'Sort';
            $listParam = 'orderBy';
            $listItem = ['old', 'new'];
            $listValue = ['ASC', 'DESC'];
            require __DIR__ . '/../../Components/_filter/ByList.php';

            $listName = 'Type';
            $listParam = 'type';
            $listItem = ['Income', 'Expense'];
            $listValue = ['income', 'expense'];
            require __DIR__ . '/../../Components/_filter/ByList.php';
            ?>
        </div>
        <hr>
        <h3>By Date</h3>
        <div class="filters">
            <?php
            $listName = 'Transaction date From';
            $listParam = 'transaction_date_from';
            require __DIR__ . '/../../Components/_filter/ByDate.php';

            $listName = 'Transaction date Until';
            $listParam = 'transaction_date_until';
            require __DIR__ . '/../../Components/_filter/ByDate.php';

            $floatName = 'danger-transaction-date-until';
            if (isset($_GET['transaction_date_from']) && (!isset($_GET['transaction_date_until']))) {
                $session = [
                    'float' => [
                        'type' => 'danger',
                        'message' => 'Transaction date Until Tidak Boleh Kosong',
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
                                <td <?= ($key == 'description') ? "class='fit'" : '' ?>
                                    <?= ($key == 'transaction_date' || $key == 'created_at' || $key == 'updated_at') ? "style='text-align:center;'" : '' ?>>
                                    <?php if ($key == 'transaction_date' || $key == 'created_at' || $key == 'updated_at') {
                                        echo TimeHelper::getTimeBasic($value);
                                    } else if ($key == 'amount') {
                                        echo NumberHelper::convertNumberToRupiah($value);
                                    } else {
                                        echo $value;
                                    } ?>
                                </td>
                            <?php endforeach ?>
                            <td class="action" style="text-align:center;">
                                <a href="#form-update-company-office-financial-transaction" class="edit"
                                    data-projectid="<?= $items['id'] ?>"
                                    data-type="<?= $items['type'] ?>"
                                    data-amount="<?= $items['amount'] ?>"
                                    data-transactiondate="<?= $items['transaction_date'] ?>"
                                    data-description="<?= $items['description'] ?>">Edit</a>
                                <form action="/hr/company/office/financial-transaction" method="POST">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <input type="hidden" name="id" value="<?= $items['id'] ?>">
                                    <button onclick="return confirm('Apakah kamu yakin ingin menghapus item ini?')" type="submit" class="delete button-clear-style">Delete</button>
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

        $floatName = 'success-delete-company-office-financial-transaction';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-delete-company-office-financial-transaction';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        ?>
    <?php else : ?>
        <p class="text-error-msg">No result</p>
    <?php endif ?>
    <br>
    <br id="form-update-company-office-financial-transaction">
    <br>
    <br>

    <form action="/hr/company/office/financial-transaction" method="POST" class="gen-form">
        <p class="gen-form-title"><span id="form-title">Add</span> Company Employee Project</p>
        <input type="hidden" name="id" id="editId" value="">
        <?php

        $floatName = 'success-update-company-office-financial-transaction';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-update-company-office-financial-transaction';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $name = 'type';
        $options = ['income', 'expense'];
        require __DIR__ . '/../../Components/_form/InputSelect.php';

        $name = 'amount';
        $inputType = 'number';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'transaction_date';
        $inputType = 'date';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'description';
        require __DIR__ . '/../../Components/_form/InputTextarea.php';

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
            document.querySelector('#editId').setAttribute('value', this.dataset.projectid);
            document.querySelector('select[name="type"]').value = this.dataset.type;
            document.querySelector('input[name="amount"]').setAttribute('value', this.dataset.amount);
            document.querySelector('input[name="transaction_date"]').setAttribute('value', this.dataset.transactiondate);
            document.querySelector('textarea[name="description"]').value = this.dataset.description;
        });
    });
</script>