<form action="/profile-update-image" method="POST" class="gen-form" enctype="multipart/form-data" accept="image/*">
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

<form action="/profile-update-email" method="POST" class="gen-form">
    <p class="gen-form-title">Update Email</p>
    <?php
    $badgeName = 'success-update-email';
    require __DIR__ . '/../_alert/BadgeWithClose.php';

    $name = 'email';
    $value[$name] = $user->email;
    require __DIR__ . '/../_form/InputText.php';
    ?>
    <br>
    <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
</form>

<form action="/profile-update-password" method="POST" class="gen-form">
    <p class="gen-form-title">Update Password</p>
    <?php
    $badgeName = 'success-update-password';
    require __DIR__ . '/../_alert/BadgeWithClose.php';

    $name = 'error-update-password';
    require __DIR__ . '/../_alert/BadgeWithClose.php';

    $name = 'oldPassword';
    require __DIR__ . '/../_form/InputText.php';

    $name = 'newPassword';
    require __DIR__ . '/../_form/InputText.php';
    ?>
    <br>
    <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
</form>