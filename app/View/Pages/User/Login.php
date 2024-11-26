<form action="/login" method="post" class="user__form__box">
    <h1 class="section-title user__form_title">Login</h1>
    <?php if (isset($data['error']) && isset($data['error']['status'])) : ?>
        <p class="text-error-msg"><?= $data['error']['status'] ?></p>
    <?php endif ?>
    <div class="user__form_element">
        <fieldset>
            <legend>Email</legend>
            <input type="text" name="email" value="<?= $_POST['email'] ?? '' ?>" />
        </fieldset>
        <?php if (isset($data['error']) && isset($data['error']['email'])) : ?>
            <p class="text-error-msg"><?= $data['error']['email'] ?></p>
        <?php endif ?>
    </div>
    <div class="user__form_element">
        <fieldset>
            <legend>Password</legend>
            <input type="text" name="password" />
        </fieldset>
        <?php if (isset($data['error']) && isset($data['error']['password'])) : ?>
            <p class="text-error-msg"><?= $data['error']['password'] ?></p>
        <?php endif ?>
    </div>
    <button type="submit" class="button bg-primary user__form__button">Login</button>
    <div class="user__form_element">
        <p class="user__form__question">Doesn't have an account ? <a href="/register">Register</a></p>
        <p class="user__form__question">Forgot password ? <a href="/forgot-password">New</a></p>
    </div>
</form>