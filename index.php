<?php
require_once __DIR__ . '/includes/header.php';

// Quick stats queries
try {
    $today = date('Y-m-d');
    $month_start = date('Y-m-01');
    
    // Today's Sales
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(total_amount), 0) FROM sales WHERE DATE(sale_date) = ?");
    $stmt->execute([$today]);
    $todaySales = $stmt->fetchColumn();

    // Today's Purchases
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(total_cost), 0) FROM purchases WHERE DATE(purchase_date) = ?");
    $stmt->execute([$today]);
    $todayPurchases = $stmt->fetchColumn();

    // Monthly Sales
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(total_amount), 0) FROM sales WHERE DATE(sale_date) >= ?");
    $stmt->execute([$month_start]);
    $monthlySales = $stmt->fetchColumn();

    // Total Outstanding Credit
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(total_credit - total_paid), 0) FROM customers");
    $stmt->execute();
    $totalCredit = $stmt->fetchColumn();
    
    // Products count
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM products");
    $stmt->execute();
    $totalProducts = $stmt->fetchColumn();

} catch(PDOException $e) {
    die("Error fetching stats: " . $e->getMessage());
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2>Dashboard</h2>
            <p class="text-muted">Overview of your business</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-primary shadow">
                <div class="card-body">
                    <h5 class="card-title">Today's Sales</h5>
                    <h2>$<?= number_format($todaySales, 2) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-danger shadow">
                <div class="card-body">
                    <h5 class="card-title">Today's Purchases</h5>
                    <h2>$<?= number_format($todayPurchases, 2) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-success shadow">
                <div class="card-body">
                    <h5 class="card-title">Monthly Sales</h5>
                    <h2>$<?= number_format($monthlySales, 2) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-warning shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Outstanding Credit</h5>
                    <h2>$<?= number_format($totalCredit, 2) ?></h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Quick Links</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                        <a href="<?= BASE_URL ?>/modules/sales/index.php" class="btn btn-primary"><i class="bi bi-cart-plus"></i> New Sale</a>
                        <a href="<?= BASE_URL ?>/modules/purchases/index.php" class="btn btn-secondary"><i class="bi bi-bag-plus"></i> New Purchase</a>
                        <a href="<?= BASE_URL ?>/modules/products/index.php" class="btn btn-success"><i class="bi bi-box"></i> Manage Products (<?= $totalProducts ?>)</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
