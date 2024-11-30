<form action="/user/profile-update-image" method="POST" class="gen-form" enctype="multipart/form-data" accept="image/*">
    <p class="gen-form-title">Update Image</p>

    <?php
    $badgeName = 'success-update-image';
    require __DIR__ . '/../_alert/BadgeWithClose.php';

    $name = 'image';
    $urlImage = "/assets/img/$user->image";
    require __DIR__ . '/../_form/InputImage.php';
    ?>
    <br>
    <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
</form>

<form action="/user/profile-update-email" method="POST" class="gen-form">
    <p class="gen-form-title">Update Email</p>
    <?php
    $badgeName = 'success-update-email';
    require __DIR__ . '/../_alert/BadgeWithClose.php';

    $name = 'email';
    $value[$name] = $user->email;
    $inputType = 'email';
    require __DIR__ . '/../_form/InputText.php';
    ?>
    <br>
    <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
</form>

<form action="/user/profile-update-password" method="POST" class="gen-form">
    <p class="gen-form-title">Update Password</p>
    <?php
    $badgeName = 'success-update-password';
    require __DIR__ . '/../_alert/BadgeWithClose.php';

    $badgeName = 'error-update-password';
    require __DIR__ . '/../_alert/BadgeWithClose.php';

    $inputType = 'text';

    $name = 'oldPassword';
    require __DIR__ . '/../_form/InputText.php';

    $name = 'newPassword';
    require __DIR__ . '/../_form/InputText.php';
    ?>
    <br>
    <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
</form>

<form action="/user/profile-update-phone" method="POST" class="gen-form">
    <p class="gen-form-title">Update phone</p>
    <?php
    $badgeName = 'success-update-phone';
    require __DIR__ . '/../_alert/BadgeWithClose.php';

    $name = 'phone';
    $inputType = 'number';
    $value[$name] = $user->phone;
    require __DIR__ . '/../_form/InputText.php';
    ?>
    <br>
    <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
</form>