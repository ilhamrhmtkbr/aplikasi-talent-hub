<section>
    <form action="/profile" method="POST">
        <input type="email" name="email" value="<?= $data['user']->email ?? '' ?>">
        <button type="submit">update</button>
    </form>
</section>