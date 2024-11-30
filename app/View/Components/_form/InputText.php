<?php

use ilhamrhmtkbr\App\Helper\StringHelper;
?>

<div class="gen-form-wrapper">
    <div class="gen-form-element">
        <label for="<?= $name ?>" class="gen-form-label"><?= StringHelper::toCapitalize($name) ?></label>
        <div class="gen-form-divider">:</div>
        <input type="<?= $inputType ?>" name="<?= $name ?>" id="<?= $name ?>" <?= isset($value[$name]) ? 'value=' . $value[$name] : ''; ?> />
    </div>
    <?php if (isset($session['errors']) && isset($session['errors'][$name])) : ?>
        <p class=" text-error-msg"><?= $session['errors'][$name] ?></p>
    <?php endif ?>
</div>