<?php

use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;

if (!isset($_GET['id'])) {
    header('Location: ' . '/hr/candidates');
    exit;
}
?>

<section>
    <h1 class="section-title-with-marker">Candidate Details</h1>
    <?= \ilhamrhmtkbr\App\Helper\Components\GenerateBreadcrumbHelper::getComponent() ?>

    <div class="candidate__details__container">
        <h2>Advanced</h2>

        <img src="/assets/img/<?= isset($data['user_personal']) ? $data['user_personal'][0]['image'] : '' ?>" alt="Photo">

        <div class="card-wrapper">
            <div class="candidate__details__data__title">
                <svg class="candidate__details__data__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#personal"></use>
                </svg>
                <p>Personal</p>
            </div>
            <div class="candidate__details__data__box">
                <?php if (isset($data['user_personal'][0]) && $data['user_personal'][0]) : ?>
                    <div class="candidate__details__data__wrapper">
                        <div class="candidate__details__data__item__key">Name</div>
                        <div class="candidate__details__data__item__value"><?= $data['user_personal'][0]['name'] ?> </div>
                    </div>
                    <div class="candidate__details__data__wrapper">
                        <div class="candidate__details__data__item__key">Email</div>
                        <div class="candidate__details__data__item__value"><?= $data['user_personal'][0]['email'] ?> </div>
                    </div>
                    <div class="candidate__details__data__wrapper">
                        <div class="candidate__details__data__item__key">Phone Number</div>
                        <div class="candidate__details__data__item__value"><?= $data['user_personal'][0]['phone'] ?> </div>
                    </div>
                    <div class="candidate__details__data__wrapper">
                        <div class="candidate__details__data__item__key">Headline</div>
                        <div class="candidate__details__data__item__value"><?= $data['user_personal'][0]['headline'] ?> </div>
                    </div>
                    <div class="candidate__details__data__wrapper">
                        <div class="candidate__details__data__item__key">Location</div>
                        <div class="candidate__details__data__item__value"><?= $data['user_personal'][0]['location'] ?> </div>
                    </div>
                    <div class="candidate__details__data__wrapper">
                        <div class="candidate__details__data__item__key">Status</div>
                        <div class="candidate__details__data__item__value"><?= $_GET['status'] ?> </div>
                    </div>
                <?php else : ?>
                    <p class="text-error-msg" style="align-self: center;"> Candidate belum mengatur data </p>
                <?php endif ?>
            </div>
        </div>

        <div class="card-wrapper">
            <div class="candidate__details__data__title">
                <svg class="candidate__details__data__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#skill"></use>
                </svg>
                <p>Skills</p>
            </div>
            <?php if ($data['user_skills']) : ?>
                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>No. </th>
                                <?php foreach (array_keys($data['user_skills'][0]) as $name): ?>
                                    <th><?= StringHelper::toCapitalize($name) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1;
                            foreach ($data['user_skills'] as $items) : ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <?php foreach ($items as $key => $value) : ?>
                                        <td <?= $key == 'skill_rating' ? "style='text-align:center;'" : '' ?>><?= $value ?></td>
                                    <?php endforeach ?>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <p class="text-error-msg" style="align-self: center;"> Candidate belum mengatur data </p>
            <?php endif ?>
        </div>

        <div class="card-wrapper">
            <div class="candidate__details__data__title">
                <svg class="candidate__details__data__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#social"></use>
                </svg>
                <p>Socials</p>
            </div>
            <?php if ($data['user_socials']) : ?>
                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>No. </th>
                                <?php foreach (array_keys($data['user_socials'][0]) as $name): ?>
                                    <th><?= StringHelper::toCapitalize($name) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1;
                            foreach ($data['user_socials'] as $items) : ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <?php foreach ($items as $key => $value) : ?>
                                        <td <?= $key == 'app_name' || $key == 'created_at' ? "style='text-align:center;'" : '' ?>><?= $key == 'created_at' ? TimeHelper::getTimeBasic($value) : $value ?></td>
                                    <?php endforeach ?>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <p class="text-error-msg" style="align-self: center;"> Candidate belum mengatur data </p>
            <?php endif ?>
        </div>


    </div>

    <div class="candidate__details__container">
        <h2>Profile</h2>
        <div class="card-wrapper">
            <div class="candidate__details__data__title">
                <svg class="candidate__details__data__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#education"></use>
                </svg>
                <p>Education</p>
            </div>

            <?php if ($data['user_education']) : ?>
                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>No. </th>
                                <?php foreach (array_keys($data['user_education'][0]) as $name): ?>
                                    <th><?= StringHelper::toCapitalize($name) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1;
                            foreach ($data['user_education'] as $items) : ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <?php foreach ($items as $key => $value) : ?>
                                        <td <?= $key == 'graduation_year' ? "style='text-align:center;'" : '' ?>>
                                            <?= $key == 'created_at' ? TimeHelper::getTimeBasic($value) : $value ?>
                                        </td>
                                    <?php endforeach ?>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <p class="text-error-msg" style="align-self: center;"> Candidate belum mengatur data </p>
            <?php endif ?>
        </div>

        <div class="card-wrapper">
            <div class="candidate__details__data__title">
                <svg class="candidate__details__data__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#experience"></use>
                </svg>
                <p>Experience</p>
            </div>

            <?php if ($data['user_experience']) : ?>
                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>No. </th>
                                <?php foreach (array_keys($data['user_experience'][0]) as $name): ?>
                                    <th><?= StringHelper::toCapitalize($name) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1;
                            foreach ($data['user_experience'] as $items) : ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <?php foreach ($items as $key => $value) : ?>
                                        <td <?= $key == 'work_duration' ? "style='text-align:center;'" : '' ?>>
                                            <?= $key == 'created_at' ? TimeHelper::getTimeBasic($value) : $value ?>
                                        </td>
                                    <?php endforeach ?>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <p class="text-error-msg" style="align-self: center;"> Candidate belum mengatur data </p>
            <?php endif ?>
        </div>

        <div class="card-wrapper">
            <div class="candidate__details__data__title">
                <svg class="candidate__details__data__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#portfolio"></use>
                </svg>
                <p>Portfolio</p>
            </div>

            <?php if ($data['user_portfolio']) : ?>
                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>No. </th>
                                <?php foreach (array_keys($data['user_portfolio'][0]) as $name): ?>
                                    <th><?= StringHelper::toCapitalize($name) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1;
                            foreach ($data['user_portfolio'] as $items) : ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <?php foreach ($items as $key => $value) : ?>
                                        <td><?= $key == 'created_at' ? TimeHelper::getTimeBasic($value) : $value ?></td>
                                    <?php endforeach ?>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <p class="text-error-msg" style="align-self: center;"> Candidate belum mengatur data </p>
            <?php endif ?>
        </div>
    </div>

    <br>
    <br id="form-send-email">
    <br>
    <br>

    <form action="/hr/candidate/interview" method="POST" class="gen-form">
        <p class="gen-form-title">Send Email for Interview</p>
        <input type="hidden" name="email" value="<?= $_GET['id'] ?>">
        <?php

        $badgeName = 'success-send-email';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $badgeName = 'error-send-email';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $name = 'message';
        require __DIR__ . '/../../Components/_form/InputTextarea.php';

        ?>
        <br>
        <div style="display: flex; align-items: center; gap: var(--m); flex-wrap: wrap;" onclick="location.reload()">
            <div class="button bg-danger">Cancel</div>
            <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
        </div>
    </form>

    <br>
    <br id="form-update-status">
    <br>
    <br>

    <form action="/hr/candidate/update" method="POST" class="gen-form">
        <p class="gen-form-title">Send Email for Interview</p>
        <input type="hidden" name="email" value="<?= $_GET['id'] ?>">
        <?php

        $floatName = 'success-update-employee';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $floatName = 'error-update-employee';
        require __DIR__ . '/../../Components/_alert/FloatMessageWithClose.php';

        $name = 'status';
        $options = ['applied', 'interviewed', 'hired', 'rejected'];
        require __DIR__ . '/../../Components/_form/InputSelect.php';

        ?>
        <br>
        <div style="display: flex; align-items: center; gap: var(--m); flex-wrap: wrap;" onclick="location.reload()">
            <div class="button bg-danger">Cancel</div>
            <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
        </div>
    </form>
</section>