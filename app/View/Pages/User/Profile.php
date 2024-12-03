<section>
    <h1><?= $roleName ?></h1>

    <form action="/user/profile-update-email" method="POST" class="gen-form">
        <p class="gen-form-title">Email</p>
        <?php
        $badgeName = 'success-update-email';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $name = 'email';
        $value[$name] = $user->email;
        $inputType = 'email';
        require __DIR__ . '/../../Components/_form/InputText.php';
        ?>
        <br>
        <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
    </form>

    <form action="/user/profile-update-password" method="POST" class="gen-form">
        <p class="gen-form-title">Password</p>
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

    <form action="/user/advance-personal-update" method="POST" class="gen-form" enctype="multipart/form-data" accept="image/*">
        <p class="gen-form-title">Advance</p>

        <?php
        $badgeName = 'success-update-image';
        require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';

        $name = 'image';
        $urlImage = "/assets/img/$user->image";
        require __DIR__ . '/../../Components/_form/InputImage.php';

        $name = 'phone';
        $inputType = 'number';
        $value[$name] = $user->phone;
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'headline';
        $value[$name] = $user->headline;
        require __DIR__ . '/../../Components/_form/InputText.php';

        $name = 'location';
        $value[$name] = $user->location;
        require __DIR__ . '/../../Components/_form/InputText.php';
        ?>
        <br>
        <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
    </form>

</section>