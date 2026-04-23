<?php
require_once __DIR__ . '/../../includes/config.php';
requireLogin();

$customer_id = $_GET['id'] ?? null;
if (!$customer_id) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->execute([$customer_id]);
$customer = $stmt->fetch();

if (!$customer) {
    echo "Customer not found.";
    exit();
}

// Fetch transactions (Sales & Payments) and order by date
$transactions = [];

// Get Sales
$stmt_sales = $pdo->prepare("SELECT id, sale_date as date, 'Sale' as type, total_amount as debit, paid_amount as credit, payment_type 
                             FROM sales 
                             WHERE customer_id = ?");
$stmt_sales->execute([$customer_id]);
foreach ($stmt_sales->fetchAll() as $s) {
    $transactions[] = $s;
}

// Get Payments
$stmt_payments = $pdo->prepare("SELECT id, payment_date as date, 'Payment' as type, 0 as debit, amount_paid as credit, 'cash' as payment_type 
                                FROM payments 
                                WHERE customer_id = ?");
$stmt_payments->execute([$customer_id]);
foreach ($stmt_payments->fetchAll() as $p) {
    $transactions[] = $p;
}

// Sort by date
usort($transactions, function($a, $b) {
    return strtotime($a['date']) - strtotime($b['date']);
});

$running_balance = 0;
?>

<?php require_once __DIR__ . '/../../includes/config.php';
requireLogin(); ?>
<?php require_once __DIR__ . '/../../includes/header.php'; ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-8">
            <h2>Ledger: <?= htmlspecialchars($customer['name']) ?></h2>
            <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Loans</a>
        </div>
        <div class="col-4 text-end">
            <a href="payment.php?customer_id=<?= $customer['id'] ?>" class="btn btn-success"><i class="bi bi-cash-coin"></i> Receive Payment</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow border-left-primary">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase">Total Credit</h6>
                    <h3 class="mb-0 text-dark">$<?= number_format($customer['total_credit'], 2) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow border-left-success">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase">Total Paid</h6>
                    <h3 class="mb-0 text-success">$<?= number_format($customer['total_paid'], 2) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow border-left-danger">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase">Remaining Balance</h6>
                    <?php $bal = $customer['total_credit'] - $customer['total_paid']; ?>
                    <h3 class="mb-0 <?= $bal > 0 ? 'text-danger' : 'text-success' ?>">$<?= number_format($bal, 2) ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-white">
            <h5 class="mb-0">Transaction History</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Debit (Added to Bill)</th>
                            <th>Credit (Amount Paid)</th>
                            <th>Running Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($transactions) > 0): ?>
                            <?php foreach ($transactions as $t): 
                                $debit = $t['debit'];
                                $credit = $t['credit'];
                                
                                // Actually, for sales, total_amount acts as Debit.
                                // If it's a cash sale, it's immediately paid, so credit = paid_amount.
                                // If it wasn't fully paid, paid_amount acts as credit.
                                
                                // To make ledger look right:
                                // Option A: Show Sale (Debit = Total Amount) and same row (Credit = Paid). Balance += Debit - Credit
                                // Option B: Only show Sale on one row, Payment on another if separate. 
                                // We are doing Option A for combined rows (Cash Sales / Partial Payments).
                                
                                if ($t['type'] === 'Payment') {
                                    $running_balance -= $credit; // Payment decreases balance
                                    $debit_display = '-';
                                    $credit_display = '$' . number_format($credit, 2);
                                    $desc = 'Cash Payment Received (ID: ' . $t['id'] . ')';
                                } else {
                                    $running_balance += ($debit - $credit); // Sale increases balance by (Total - Paid)
                                    $debit_display = '$' . number_format($debit, 2);
                                    $credit_display = $credit > 0 ? '$' . number_format($credit, 2) : '-';
                                    $desc = 'Sale ' . ($t['payment_type'] == 'credit' ? '(Credit)' : '(Cash)') . ' - <a href="' . BASE_URL . '/modules/sales/view.php?id='.$t['id'].'">View ID: '.$t['id'].'</a>';
                                }
                            ?>
                            <tr>
                                <td><?= htmlspecialchars(date('M d, Y h:i A', strtotime($t['date']))) ?></td>
                                <td><?= $desc ?></td>
                                <td class="text-danger"><?= $debit_display ?></td>
                                <td class="text-success"><?= $credit_display ?></td>
                                <td class="fw-bold">$<?= number_format($running_balance, 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center">No transactions yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary { border-left: .25rem solid #4e73df !important; }
.border-left-success { border-left: .25rem solid #1cc88a !important; }
.border-left-danger { border-left: .25rem solid #e74a3b !important; }
</style>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
