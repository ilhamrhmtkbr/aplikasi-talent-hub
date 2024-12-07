<section>
    <div class="filters">
        <?php

        use ilhamrhmtkbr\App\Helper\StringHelper;
        use ilhamrhmtkbr\App\Helper\TimeHelper;

        $searchAction = '/candidate/applied';
        $searchPlaceholder = 'Institution...';
        require_once __DIR__ . '/../../Components/_filter/BySearch.php';

        $listName = 'Sort';
        $listItem = ['old', 'new'];
        $listValue = ['ASC', 'DESC'];
        $listUrl = '/candidate/applied?orderBy';
        require_once __DIR__ . '/../../Components/_filter/ByList.php';
        ?>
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
                                <td <?= $key == 'status' ? "style='text-align:center;'" : '' ?>
                                    <?= $key == 'job_description' ? "class='fit'" : '' ?> />
                                <?= $key == 'created_at' ? TimeHelper::getTimeBasic($value) : $value ?>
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