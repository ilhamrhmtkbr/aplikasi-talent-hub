<?php if (isset($session['float']) && $floatName == $session['float']['name']) : ?>
    <div class="float" style="background-color: var(--bg-color);">
        <div class="float-<?= $session['float']['type'] ?>">
            <p><?= $session['float']['message'] ?></p>
            <div class="float-button-close" onclick="console.log(this.parentElement.remove())">
                <svg>
                    <use xlink:href="/assets/svg/common.svg?v=<?= time() ?>#close"></use>
                </svg>
            </div>
        </div>
    </div>
<?php endif ?>