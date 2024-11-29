<div class="user-sidebar-menu">
    <p class="user-sidebar-menu-title">Menu</p>
    <div class="user-sidebar-menu-element">
        <a href="/profile" class="user-sidebar-menu-item <?= $path == '/profile' ? 'active' : null ?>">
            <svg class="user-sidebar-menu-svg">
                <use xlink:href="/assets/svg/common.svg?v=<?= time() ?>#profile"></use>
            </svg>
            <p>Profile</p>
        </a>
        <a href="" class="user-sidebar-menu-item <?= $path == '/profile' ? 'active' : null ?>">
            <svg class="user-sidebar-menu-svg">
                <use xlink:href="/assets/svg/common.svg?v=<?= time() ?>#profile"></use>
            </svg>
            <p>Profile</p>
        </a>
    </div>
</div>