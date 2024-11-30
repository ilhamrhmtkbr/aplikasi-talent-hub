<?php if (isset($session['badge']) && $badgeName == $session['badge']['name']) : ?>
    <div style="margin-bottom: var(--m);" class="badge-close badge-<?= $session['badge']['type'] ?>">
        <p><?= $session['badge']['message'] ?></p>
        <div class="badge-button-close" onclick="console.log(this.parentElement.remove())">
            <svg>
                <use xlink:href="/assets/svg/common.svg?v=<?= time() ?>#close"></use>
            </svg>
        </div>
    </div>
<?php endif ?>