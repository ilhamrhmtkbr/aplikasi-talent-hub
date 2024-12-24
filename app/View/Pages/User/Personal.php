<section>
    <h1 class="section-title-with-marker">Form Personal</h1>
    <?= \ilhamrhmtkbr\App\Helper\Components\GenerateBreadcrumbHelper::getComponent() ?>

    <br id="update-name">
    <form action="/user/update-name" method="POST" class="gen-form">
        <p class="gen-form-title">Update Name</p>
        <?php
        $badgeName = 'success-update-name';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $badgeName = 'error-update-name';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $inputType = 'text';

        $name = 'name';
        $value[$name] = $user->name ?? null;
        require __DIR__ . '/../../Components/_form/InputText.php';

        ?>
        <br>
        <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
    </form>

    <br id="update-email"><br>
    <form action="/user/update-email" method="POST" class="gen-form">
        <p class="gen-form-title">Update Email</p>
        <?php
        $badgeName = 'success-update-email';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $badgeName = 'error-update-email';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $inputType = 'text';

        $name = 'email';
        $value[$name] = $user->email ?? null;
        require __DIR__ . '/../../Components/_form/InputText.php';

        ?>
        <br>
        <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
    </form>

    <br id="update-password"><br>
    <form action="/user/update-password" method="POST" class="gen-form">
        <p class="gen-form-title">Update Password</p>
        <?php
        $badgeName = 'success-update-password';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $badgeName = 'error-update-password';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $inputType = 'text';

        $name = 'oldPassword';
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'newPassword';
        require __DIR__ . '/../../Components/_form/InputText.php';
        ?>
        <br>
        <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
    </form>

    <br id="update-advance-personal"><br>
    <form action="/user/advance/personal" method="POST" class="gen-form" enctype="multipart/form-data" accept="image/*">
        <p class=" gen-form-title">Advance Personal</p>
        <?php
        $badgeName = 'success-update-advance-personal';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $badgeName = 'error-update-advance-personal';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $name = 'image';
        if ($data != null) {
            $urlImage = "/assets/img/$data->image";
        }
        require __DIR__ . '/../../Components/_form/InputImage.php';

        $inputType = 'number';
        $name = 'phone';
        if ($data != null) {
            $value[$name] = $data->phone;
        }
        require __DIR__ . '/../../Components/_form/InputText.php';

        $inputType = 'text';
        $name = 'headline';
        if ($data != null) {
            $value[$name] = $data->headline;
        }
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'location';
        if ($data != null) {
            $value[$name] = $data->location;
        }
        require __DIR__ . '/../../Components/_form/InputText.php';

        ?>
        <br>
        <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
    </form>
</section>