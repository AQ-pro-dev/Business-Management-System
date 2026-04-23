<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>
<div class="d-flex flex-column flex-shrink-0 p-3" id="sidebar" style="width: 250px;">
    <a href="<?= BASE_URL ?>/index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <span class="fs-4">BizManage</span>
    </a>
    <hr class="text-white">
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="<?= BASE_URL ?>/index.php" class="nav-link <?= ($current_page == 'index.php' && $current_dir == 'personl menagment system' || $current_dir == 'htdocs') ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/modules/products/index.php" class="nav-link <?= ($current_dir == 'products') ? 'active' : '' ?>">
                <i class="bi bi-box-seam me-2"></i> Products
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/modules/categories/index.php" class="nav-link <?= ($current_dir == 'categories') ? 'active' : '' ?>">
                <i class="bi bi-tags me-2"></i> Categories
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/modules/customers/index.php" class="nav-link <?= ($current_dir == 'customers') ? 'active' : '' ?>">
                <i class="bi bi-people me-2"></i> Customers
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/modules/suppliers/index.php" class="nav-link <?= ($current_dir == 'suppliers') ? 'active' : '' ?>">
                <i class="bi bi-truck me-2"></i> Suppliers
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/modules/sales/index.php" class="nav-link <?= ($current_dir == 'sales') ? 'active' : '' ?>">
                <i class="bi bi-cart-check me-2"></i> Sales
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/modules/purchases/index.php" class="nav-link <?= ($current_dir == 'purchases') ? 'active' : '' ?>">
                <i class="bi bi-bag-plus me-2"></i> Purchases
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/modules/loans/index.php" class="nav-link <?= ($current_dir == 'loans') ? 'active' : '' ?>">
                <i class="bi bi-cash-coin me-2"></i> Loans / Credit
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/modules/reports/index.php" class="nav-link <?= ($current_dir == 'reports') ? 'active' : '' ?>">
                <i class="bi bi-bar-chart me-2"></i> Reports
            </a>
        </li>
    </ul>
</div>
