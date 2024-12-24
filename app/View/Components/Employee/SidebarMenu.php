<div class="sidebar-menu">
    <div class="sidebar-menu-button" onclick="this.parentElement.classList.toggle('active')">
        <p class="sidebar-menu-title">Menu</p>
        <svg class="sidebar-menu-button-svg">
            <use xlink:href="/assets/svg/common.svg?v=<?= time() ?>#click"></use>
        </svg>
    </div>
    <div class="sidebar-menu-element">
        <a href="/user/dashboard" data-tooltip="Profile" class="sidebar-menu-item <?= strpos($path, 'user') ? 'active' : null ?>">
            <svg class="sidebar-menu-svg">
                <use xlink:href="/assets/svg/sidebar-menu.svg?v=<?= time() ?>#home"></use>
            </svg>
            <p>Dashboard</p>
        </a>
        <a href="/employee" data-tooltip="Employee" class="sidebar-menu-item <?= strpos($path, 'employee') ? 'active' : null ?>">
            <svg class="sidebar-menu-svg">
                <use xlink:href="/assets/svg/sidebar-menu.svg?v=<?= time() ?>#applied"></use>
            </svg>
            <p>Employee</p>
        </a>
    </div>
</div>