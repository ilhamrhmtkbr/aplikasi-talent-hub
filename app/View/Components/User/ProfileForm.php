<form action="/profile-update-email" method="POST" class="gen-form">
    <p class="gen-form-title">Update Email</p>
    <?php
    $name = 'email';
    $value[$name] = $data['user']->email;
    require __DIR__ . '/../_form/InputText.php';
    ?>
    <br>
    <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
</form>

<form action="/profile-update-password" method="POST" class="gen-form">
    <p class="gen-form-title">Update Password</p>
    <?php
    $name = 'oldPassword';
    require __DIR__ . '/../_form/InputText.php';
    ?>
    <?php
    $name = 'newPassword';
    require __DIR__ . '/../_form/InputText.php';
    ?>
    <br>
    <button style="place-self:center" type="submit" class="button bg-primary">Submit</button>
</form>