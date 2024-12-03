<?php

use ilhamrhmtkbr\App\Helper\StringHelper;
?>

<div class="gen-form-wrapper">
    <div class="gen-form-element">
        <label for="<?= $name ?>" class="gen-form-label"><?= StringHelper::toCapitalize($name) ?></label>
        <div class="gen-form-divider">:</div>
        <select name="<?= $name ?>" id="<?= $name ?>">
            <?php if (array_keys($options) !== range(0, count($options) - 1)) : ?>
                <?php foreach ($options as $value => $name) : ?>
                    <option value="<?= $value ?>" style="text-transform: capitalize;" <?= isset($value[$name]) && $value[$name] == $value ? 'selected' : '' ?>><?= $name ?></option>
                <?php endforeach ?>
            <?php else : ?>
                <?php foreach ($options as $item) : ?>
                    <option value="<?= $item ?>" style="text-transform: capitalize;" <?= isset($value[$name]) && $value[$name] == $item ? 'selected' : '' ?>><?= $item ?></option>
                <?php endforeach ?>
            <?php endif ?>
        </select>
    </div>
    <?php if (isset($additionalInfo)) : ?>
        <small style="color: var(--link-color);"><?= $additionalInfo ?></small>
    <?php endif ?>
    <?php if (isset($session['errors']) && isset($session['errors'][$name])) : ?>
        <p class="text-error-msg"><?= $session['errors'][$name][0] ?></p>
    <?php endif ?>
</div>