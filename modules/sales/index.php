<?php
require_once __DIR__ . '/../../includes/header.php';

$stmt = $pdo->query("SELECT s.*, c.name as customer_name 
                     FROM sales s 
                     LEFT JOIN customers c ON s.customer_id = c.id 
                     ORDER BY s.sale_date DESC");
$sales = $stmt->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Sales</h2>
        <a href="create.php" class="btn btn-primary"><i class="bi bi-cart-check"></i> New Sale</a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Total Amount</th>
                            <th>Paid</th>
                            <th>Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($sales) > 0): ?>
                            <?php foreach ($sales as $sale): ?>
                            <tr>
                                <td><?= htmlspecialchars($sale['id']) ?></td>
                                <td><?= htmlspecialchars(date('M d, Y h:i A', strtotime($sale['sale_date']))) ?></td>
                                <td><?= htmlspecialchars($sale['customer_name'] ?? 'Walk-in Customer') ?></td>
                                <td>$<?= number_format($sale['total_amount'], 2) ?></td>
                                <td class="text-success">$<?= number_format($sale['paid_amount'], 2) ?></td>
                                <td>
                                    <?php if ($sale['payment_type'] == 'credit'): ?>
                                        <span class="badge bg-warning text-dark">Credit</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Cash</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="view.php?id=<?= $sale['id'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i> View</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center">No sales found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
