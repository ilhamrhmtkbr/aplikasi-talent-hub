<form action="/user/login" method="POST" class="user__form__box">
    <h1 class="section-title user__form_title">Login</h1>
    <?php

    $badgeName = 'error-login';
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
    <button type="submit" class="button bg-primary user__form__button">Login</button>
    <div class="user__form_element">
        <p class="user__form__question">Doesn't have an account ? <a href="/user/register">Register</a></p>
        <p class="user__form__question">Forgot password ? <a href="/forgot-password">New</a></p>
    </div>
</form>