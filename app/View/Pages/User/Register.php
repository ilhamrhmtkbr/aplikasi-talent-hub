<form action="/register" method="post" class="user__form__box">
    <h1 class="section-title user__form_title">Register</h1>
    <div class="user__form_element">
        <fieldset>
            <legend>Email</legend>
            <input type="text" name="email" />
        </fieldset>
        <p class="text-error-msg">Error Email</p>
    </div>
    <div class="user__form_element">
        <fieldset>
            <legend>Password</legend>
            <input type="text" name="password" />
        </fieldset>
        <p class="text-error-msg">Error Username</p>
    </div>
    <div class="user__form_element">
        <fieldset>
            <legend>Password Confirm</legend>
            <input type="text" name="password_confirm" />
        </fieldset>
        <p class="text-error-msg">Error Username</p>
    </div>
    <button type="submit" class="button bg-primary user__form__button">Login</button>
    <div class="user__form_element">
        <p class="user__form__question">Already have an account ? <a href="/login">Login</a></p>
    </div>
</form>