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
        <a href="/candidate/jobs" data-tooltip="Jobs" class="sidebar-menu-item <?= $path == '/candidate/jobs' ? 'active' : null ?>">
            <svg class="sidebar-menu-svg">
                <use xlink:href="/assets/svg/sidebar-menu.svg?v=<?= time() ?>#jobs"></use>
            </svg>
            <p>Jobs</p>
        </a>
        <a href="/candidate/applied" data-tooltip="Applied" class="sidebar-menu-item <?= $path == '/candidate/applied' ? 'active' : null ?>">
            <svg class="sidebar-menu-svg">
                <use xlink:href="/assets/svg/sidebar-menu.svg?v=<?= time() ?>#applied"></use>
            </svg>
            <p>Applied</p>
        </a>
    </div>
</div>