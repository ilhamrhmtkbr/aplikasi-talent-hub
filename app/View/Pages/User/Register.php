<form action="/user/register" method="POST" class="user__form__box">
    <h1 class="section-title user__form_title">Register</h1>
    <?php
    $badgeName = 'error-register';
    require __DIR__ . '/../../Components/_alert/BadgeWithClose.php';
    ?>
    <div class="user__form_element">
        <fieldset>
            <legend>Email</legend>
            <input type="text" name="email" value="<?= $_POST['email'] ?? '' ?>" />
        </fieldset>
        <?php if (isset($session['errors']) && isset($session['errors']['email'])) : ?>
            <p class=" text-error-msg"><?= $session['errors']['email'][0] ?></p>
        <?php endif ?>
    </div>
    <div class="user__form_element">
        <fieldset>
            <legend>Password</legend>
            <input type="text" name="password" />
        </fieldset>
        <?php if (isset($session['errors']) && isset($session['errors']['password'])) : ?>
            <p class=" text-error-msg"><?= $session['errors']['password'][0] ?></p>
        <?php endif ?>
    </div>
    <div class="user__form_element">
        <fieldset>
            <legend>Password Confirm</legend>
            <input type="text" name="passwordConfirm" />
        </fieldset>
        <?php if (isset($session['errors']) && isset($session['errors']['passwordConfirm'])) : ?>
            <p class=" text-error-msg"><?= $session['errors']['passwordConfirm'][0] ?></p>
        <?php endif ?>
    </div>
    <button type="submit" class="button bg-primary user__form__button">Register</button>
    <div class="user__form_element">
        <p class="user__form__question">Already have an account ? <a href="/user/login">Login</a></p>
    </div>
</form>