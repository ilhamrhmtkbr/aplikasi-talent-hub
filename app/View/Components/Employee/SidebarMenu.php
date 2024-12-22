<div class="sidebar-menu">
    <div class="sidebar-menu-button" onclick="this.parentElement.classList.toggle('active')">
        <p class="sidebar-menu-title">Menu</p>
        <svg class="sidebar-menu-button-svg">
            <use xlink:href="/assets/svg/common.svg?v=<?= time() ?>#click"></use>
        </svg>
    </div>
    <div class="sidebar-menu-element">
        <a href="/user/dashboard" data-tooltip="Dashboard" class="sidebar-menu-item <?= $path == '/user/dashboard' ? 'active' : null ?>">
            <svg class="sidebar-menu-svg">
                <use xlink:href="/assets/svg/common.svg?v=<?= time() ?>#profile"></use>
            </svg>
            <p>Dashboard</p>
        </a>
    </div>
    <div class="sidebar-menu-element">
        <a href="/employee" data-tooltip="Employee" class="sidebar-menu-item <?= $path == '/employee' ? 'active' : null ?>">
            <svg class="sidebar-menu-svg">
                <use xlink:href="/assets/svg/common.svg?v=<?= time() ?>#profile"></use>
            </svg>
            <p>Employee</p>
        </a>
    </div>
</div>