<form action="/register" method="POST" class="user__form__box">
    <h1 class="section-title user__form_title">Register</h1>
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
    <div class="user__form_element">
        <fieldset>
            <legend>Password Confirm</legend>
            <input type="text" name="passwordConfirm" />
        </fieldset>
        <?php if (isset($data['error']) && isset($data['error']['passwordConfirm'])) : ?>
            <p class="text-error-msg"><?= $data['error']['passwordConfirm'] ?></p>
        <?php endif ?>
    </div>
    <button type="submit" class="button bg-primary user__form__button">Login</button>
    <div class="user__form_element">
        <p class="user__form__question">Already have an account ? <a href="/login">Login</a></p>
    </div>
</form>