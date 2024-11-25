<form action="/login" method="post" class="user__form__box">
    <h1 class="section-title user__form_title">Login</h1>
    <div class="user__form_element">
        <fieldset>
            <legend>Email</legend>
            <input type="text" name="email" />
        </fieldset>
        <p class="text-error-msg">Error Username</p>
    </div>
    <div class="user__form_element">
        <fieldset>
            <legend>Password</legend>
            <input type="text" name="password" />
        </fieldset>
        <p class="text-error-msg">Error Username</p>
    </div>
    <button type="submit" class="button bg-primary user__form__button">Login</button>
    <div class="user__form_element">
        <p class="user__form__question">Doesn't have an account ? <a href="/register">Register</a></p>
        <p class="user__form__question">Forgot password ? <a href="/forgot-password">New</a></p>
    </div>
</form>