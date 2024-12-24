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
        <a href="/hr/candidates" data-tooltip="Candidates" class="sidebar-menu-item <?= strpos($path, 'candidate') ? 'active' : null ?>">
            <svg class="sidebar-menu-svg">
                <use xlink:href="/assets/svg/sidebar-menu.svg?v=<?= time() ?>#applied"></use>
            </svg>
            <p>Candidates</p>
        </a>
        <a href="/hr/employees" data-tooltip="Employees" class="sidebar-menu-item <?= (strpos($path, 'employee') && !strpos($path, 'company')) ? 'active' : null ?>">
            <svg class="sidebar-menu-svg">
                <use xlink:href="/assets/svg/sidebar-menu.svg?v=<?= time() ?>#jobs"></use>
            </svg>
            <p>Employees</p>
        </a>
        <a href="/hr/company" data-tooltip="Company" class="sidebar-menu-item <?= strpos($path, 'comp') ? 'active' : null ?>">
            <svg class="sidebar-menu-svg">
                <use xlink:href="/assets/svg/sidebar-menu.svg?v=<?= time() ?>#company"></use>
            </svg>
            <p>Company</p>
        </a>
    </div>
</div>