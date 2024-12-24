<?php

use ilhamrhmtkbr\App\Helper\StringHelper;
use ilhamrhmtkbr\App\Helper\TimeHelper;
?>

<section>
    <h1 class="section-title-with-marker">Dashboard</h1>

    <div class="dashboard__container">
        <h2>Advanced</h2>

        <div class="card-wrapper">
            <div class="dashboard__data__title">
                <svg class="dashboard__data__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#personal"></use>
                </svg>
                <p>Personal</p>
            </div>
            <div class="dashboard__data__box">
                <div class="dashboard__data__wrapper">
                    <div class="dashboard__data__item__key">Name</div>
                    <div class="dashboard__data__item__value"><?= $user->name ?> </div>
                </div>
                <div class="dashboard__data__wrapper">
                    <div class="dashboard__data__item__key">Email</div>
                    <div class="dashboard__data__item__value"><?= $user->email ?> </div>
                </div>
                <?php if ($data['user_advance_personal']) : ?>
                    <div class="dashboard__data__wrapper">
                        <div class="dashboard__data__item__key">Phone Number</div>
                        <div class="dashboard__data__item__value"><?= $data['user_advance_personal'][0]['personal_phone'] ?> </div>
                    </div>
                    <div class="dashboard__data__wrapper">
                        <div class="dashboard__data__item__key">Headline</div>
                        <div class="dashboard__data__item__value"><?= $data['user_advance_personal'][0]['personal_headline'] ?> </div>
                    </div>
                    <div class="dashboard__data__wrapper">
                        <div class="dashboard__data__item__key">Location</div>
                        <div class="dashboard__data__item__value"><?= $data['user_advance_personal'][0]['personal_location'] ?> </div>
                    </div>
                <?php else : ?>
                    <p class="text-error-msg"> Anda belum mengatur data </p>
                <?php endif ?>
            </div>

            <a href="/user/advance/personal" class="dashboard__link">
                <svg class="dashboard__link__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#edit"></use>
                </svg>
                <p class="dashboard__link__p">Edit</p>
            </a>
        </div>

        <div class="card-wrapper">
            <div class="dashboard__data__title">
                <svg class="dashboard__data__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#skill"></use>
                </svg>
                <p>Skills</p>
            </div>
            <?php if ($data['user_advance_skills']) : ?>
                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>No. </th>
                                <?php foreach (array_keys($data['user_advance_skills'][0]) as $name): ?>
                                    <th><?= StringHelper::toCapitalize($name) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1;
                            foreach ($data['user_advance_skills'] as $items) : ?>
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
                <p class="text-error-msg"> Anda belum mengatur data </p>
            <?php endif ?>

            <a href="/user/advance/skill" class="dashboard__link">
                <svg class="dashboard__link__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#edit"></use>
                </svg>
                <p class="dashboard__link__p">Edit</p>
            </a>
        </div>

        <div class="card-wrapper">
            <div class="dashboard__data__title">
                <svg class="dashboard__data__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#social"></use>
                </svg>
                <p>Socials</p>
            </div>
            <?php if ($data['user_advance_socials']) : ?>
                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>No. </th>
                                <?php foreach (array_keys($data['user_advance_socials'][0]) as $name): ?>
                                    <th><?= StringHelper::toCapitalize($name) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1;
                            foreach ($data['user_advance_socials'] as $items) : ?>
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
                <p class="text-error-msg"> Anda belum mengatur data </p>
            <?php endif ?>

            <a href="/user/advance/social" class="dashboard__link">
                <svg class="dashboard__link__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#edit"></use>
                </svg>
                <p class="dashboard__link__p">Edit</p>
            </a>
        </div>


    </div>

    <div class="dashboard__container">
        <h2>Profile</h2>
        <div class="card-wrapper">
            <div class="dashboard__data__title">
                <svg class="dashboard__data__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#education"></use>
                </svg>
                <p>Education</p>
            </div>

            <?php if ($data['user_profile_education']) : ?>
                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>No. </th>
                                <?php foreach (array_keys($data['user_profile_education'][0]) as $name): ?>
                                    <th><?= StringHelper::toCapitalize($name) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1;
                            foreach ($data['user_profile_education'] as $items) : ?>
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
                <p class="text-error-msg"> Anda belum mengatur data </p>
            <?php endif ?>

            <a href="/user/profile/education" class="dashboard__link">
                <svg class="dashboard__link__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#edit"></use>
                </svg>
                <p class="dashboard__link__p">Edit</p>
            </a>
        </div>
        <div class="card-wrapper">
            <div class="dashboard__data__title">
                <svg class="dashboard__data__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#experience"></use>
                </svg>
                <p>Experience</p>
            </div>

            <?php if ($data['user_profile_experience']) : ?>
                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>No. </th>
                                <?php foreach (array_keys($data['user_profile_experience'][0]) as $name): ?>
                                    <th><?= StringHelper::toCapitalize($name) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1;
                            foreach ($data['user_profile_experience'] as $items) : ?>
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
                <p class="text-error-msg"> Anda belum mengatur data </p>
            <?php endif ?>

            <a href="/user/profile/experience" class="dashboard__link">
                <svg class="dashboard__link__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#edit"></use>
                </svg>
                <p class="dashboard__link__p">Edit</p>
            </a>
        </div>
        <div class="card-wrapper">
            <div class="dashboard__data__title">
                <svg class="dashboard__data__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#portfolio"></use>
                </svg>
                <p>Portfolio</p>
            </div>

            <?php if ($data['user_profile_portfolio']) : ?>
                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>No. </th>
                                <?php foreach (array_keys($data['user_profile_portfolio'][0]) as $name): ?>
                                    <th><?= StringHelper::toCapitalize($name) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1;
                            foreach ($data['user_profile_portfolio'] as $items) : ?>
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
                <p class="text-error-msg"> Anda belum mengatur data </p>
            <?php endif ?>

            <a href="/user/profile/portfolio" class="dashboard__link">
                <svg class="dashboard__link__svg">
                    <use xlink:href="/assets/svg/user.svg?v=<?= time() ?>#edit"></use>
                </svg>
                <p class="dashboard__link__p">Edit</p>
            </a>
        </div>
    </div>
</section>