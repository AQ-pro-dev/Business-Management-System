<?php
require_once __DIR__ . '/../../includes/header.php';

$start_date = $_GET['start_date'] ?? date('Y-m-01'); // Default to start of current month
$end_date = $_GET['end_date'] ?? date('Y-m-d'); // Default to today

// 1. Total Sales
$stmt = $pdo->prepare("SELECT COALESCE(SUM(total_amount), 0) FROM sales WHERE DATE(sale_date) >= ? AND DATE(sale_date) <= ?");
$stmt->execute([$start_date, $end_date]);
$total_sales = $stmt->fetchColumn();

// 2. Total Purchases
$stmt = $pdo->prepare("SELECT COALESCE(SUM(total_cost), 0) FROM purchases WHERE DATE(purchase_date) >= ? AND DATE(purchase_date) <= ?");
$stmt->execute([$start_date, $end_date]);
$total_purchases = $stmt->fetchColumn();

// 3. Amount Collected (Cash Sales Paid Amount + Loan Payments + Credit sale partial payments)
// To simplify, total amount collected = sum(paid_amount) from sales + sum(amount_paid) from payments
$stmt1 = $pdo->prepare("SELECT COALESCE(SUM(paid_amount), 0) FROM sales WHERE DATE(sale_date) >= ? AND DATE(sale_date) <= ?");
$stmt1->execute([$start_date, $end_date]);
$sales_cash = $stmt1->fetchColumn();

$stmt2 = $pdo->prepare("SELECT COALESCE(SUM(amount_paid), 0) FROM payments WHERE DATE(payment_date) >= ? AND DATE(payment_date) <= ?");
$stmt2->execute([$start_date, $end_date]);
$payments_cash = $stmt2->fetchColumn();

$total_cash_in = $sales_cash + $payments_cash;

// 4. Gross Profit (Total Sales Value - Cost of Goods Sold for those sales)
// COGS = sum(sale_items.quantity * products.buying_price)
$stmt = $pdo->prepare("SELECT COALESCE(SUM(si.quantity * p.buying_price), 0) as cogs 
                       FROM sale_items si 
                       JOIN sales s ON si.sale_id = s.id 
                       JOIN products p ON si.product_id = p.id 
                       WHERE DATE(s.sale_date) >= ? AND DATE(s.sale_date) <= ?");
$stmt->execute([$start_date, $end_date]);
$cogs = $stmt->fetchColumn();

$gross_profit = $total_sales - $cogs;
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2>Reports & Analytics</h2>
        </div>
    </div>

    <!-- Filter -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" class="row gx-3 gy-2 align-items-center">
                <div class="col-sm-4">
                    <label class="visually-hidden">Start Date</label>
                    <input type="date" class="form-control" name="start_date" value="<?= htmlspecialchars($start_date) ?>">
                </div>
                <div class="col-sm-4">
                    <label class="visually-hidden">End Date</label>
                    <input type="date" class="form-control" name="end_date" value="<?= htmlspecialchars($end_date) ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-filter"></i> Generate Report</button>
                    <a href="index.php" class="btn btn-outline-secondary">Current Month</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats -->
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card shadow border-left-primary h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Sales (Revenue)</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">$<?= number_format($total_sales, 2) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow border-left-danger h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Purchases (Stock Cost)</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">$<?= number_format($total_purchases, 2) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow border-left-success h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Cash Received</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">$<?= number_format($total_cash_in, 2) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow border-left-info h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Estimated Gross Profit</div>
                            <div class="h3 mb-0 font-weight-bold <?= $gross_profit >= 0 ? 'text-success' : 'text-danger' ?>">$<?= number_format($gross_profit, 2) ?></div>
                            <small class="text-muted">(Sales - COGS)</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary { border-left: .25rem solid #4e73df !important; }
.border-left-success { border-left: .25rem solid #1cc88a !important; }
.border-left-info { border-left: .25rem solid #36b9cc !important; }
.border-left-danger { border-left: .25rem solid #e74a3b !important; }
.font-weight-bold { font-weight: 700!important; }
.text-xs { font-size: .8rem; }
</style>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
