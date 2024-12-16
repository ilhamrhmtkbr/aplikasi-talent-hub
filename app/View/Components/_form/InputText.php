<?php

use ilhamrhmtkbr\App\Helper\StringHelper;
?>

<div class="gen-form-wrapper">
    <div class="gen-form-element">
        <label for="<?= $name ?>" class="gen-form-label"><?= StringHelper::toCapitalize($name) ?></label>
        <div class="gen-form-divider">:</div>
        <input type="<?= !isset($inputType) ? 'text' : $inputType ?>" name="<?= $name ?>" id="<?= $name ?>" value="<?= isset($value[$name]) ? $value[$name] : '' ?>" />
    </div>
    <?php if (isset($session['errors']) && isset($session['errors'][$name])) : ?>
        <p class=" text-error-msg"><?= $session['errors'][$name][0] ?></p>
    <?php endif ?>
</div>