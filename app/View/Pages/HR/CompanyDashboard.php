<section>
    <h1 class="section-title-with-marker">Company Dashboard</h1>
    <?= \ilhamrhmtkbr\App\Helper\Components\GenerateBreadcrumbHelper::getComponent() ?>

    <div class="card-wrapper">
        <h3>Employee</h3>
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: var(--m);">
            <a href="/hr/company/employee/projects" class="button btn-primary">
                Projects
            </a>
            <a href="/hr/company/employee/roles" class="button btn-primary">
                Roles
            </a>
        </div>
    </div>

    <div class="card-wrapper">
        <h3>Office</h3>
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: var(--m);">
            <a href="/hr/company/office/departments" class="button btn-primary">
                Departments
            </a>
            <a href="/hr/company/office/financial-transactions" class="button btn-primary">
                Financial Transactions
            </a>
            <a href="/hr/company/office/recruitments" class="button btn-primary">
                Recruitments
            </a>
        </div>
    </div>
</section>