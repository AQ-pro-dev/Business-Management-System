<?php
require_once __DIR__ . '/../../includes/header.php';

// Fetch customers with outstanding balances (total_credit > total_paid)
$stmt = $pdo->query("SELECT *, (total_credit - total_paid) as balance 
                     FROM customers 
                     WHERE (total_credit - total_paid) > 0 
                     ORDER BY balance DESC");
$customers = $stmt->fetchAll();

// Total Outstanding
$total_outstanding = 0;
foreach ($customers as $c) {
    $total_outstanding += $c['balance'];
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-8">
            <h2>Loans / Credit Management</h2>
            <p class="text-muted mb-0">Total Outstanding Credit in Market: <strong class="text-danger">$<?= number_format($total_outstanding, 2) ?></strong></p>
        </div>
        <div class="col-4 text-end">
            <a href="payment.php" class="btn btn-success"><i class="bi bi-wallet2"></i> Receive Payment</a>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Customer Name</th>
                            <th>Phone</th>
                            <th>Total Credit</th>
                            <th>Total Paid</th>
                            <th>Remaining Balance</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($customers) > 0): ?>
                            <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td><?= htmlspecialchars($customer['name']) ?></td>
                                <td><?= htmlspecialchars($customer['phone'] ?? '-') ?></td>
                                <td>$<?= number_format($customer['total_credit'], 2) ?></td>
                                <td class="text-success">$<?= number_format($customer['total_paid'], 2) ?></td>
                                <td class="text-danger fw-bold">$<?= number_format($customer['balance'], 2) ?></td>
                                <td>
                                    <a href="ledger.php?id=<?= $customer['id'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-journal-text"></i> Ledger</a>
                                    <a href="payment.php?customer_id=<?= $customer['id'] ?>" class="btn btn-sm btn-success"><i class="bi bi-cash-coin"></i> Pay</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center text-success fw-bold">All clear! No outstanding loans.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <hr>
            <h5 class="mt-4">All Customer Ledgers</h5>
            <p>To view ledgers for customers without outstanding balances, please go to the <a href="<?= BASE_URL ?>/modules/customers/index.php">Customers page</a> or search the ledger.</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
