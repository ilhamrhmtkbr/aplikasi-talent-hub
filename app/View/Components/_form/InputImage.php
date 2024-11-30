<?php

use ilhamrhmtkbr\App\Helper\StringHelper;
?>

<div class="gen-form-image-preview">
    <div class="gen-form-image-wrapper">
        <small>Your Image</small>
        <img src="<?= $urlImage ?>" alt="old-image" class="gen-form-old-img">
    </div>
    <div class="gen-form-image-wrapper new">
        <small>New Image</small>
        <img src="" alt="new-image" class="gen-form-new-img" id="imagePreview">
    </div>
</div>

<div class="gen-form-wrapper">
    <div class="gen-form-element">
        <label for="imageInput" class="gen-form-label"><?= StringHelper::toCapitalize($name) ?></label>
        <div class="gen-form-divider">:</div>
        <input type="file" name="<?= $name ?>" id="imageInput" />
    </div>
    <?php if (isset($session['errors']) && isset($session['errors'][$name])) : ?>
        <p class=" text-error-msg"><?= $session['errors'][$name] ?></p>
    <?php endif ?>
</div>