<?php

use ilhamrhmtkbr\App\Helper\StringHelper;

$stringHelper = new StringHelper;
?>

<div class="gen-form-wrapper">
    <div class="gen-form-element">
        <label for="<?= $name ?>" class="gen-form-label"><?= $stringHelper->toCapitalize($name) ?></label>
        <div class="gen-form-divider">:</div>
        <input type="text" name="<?= $name ?>" id="<?= $name ?>" <?= isset($value[$name]) ? 'value=' . $value[$name] : ''; ?> />
    </div>
    <?php if (isset($data['errors'][$name])) : ?>
        <p class=" text-error-msg"><?= $data['errors'][$name] ?></p>
    <?php endif ?>
</div>