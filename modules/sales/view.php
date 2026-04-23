<?php
require_once __DIR__ . '/../../includes/config.php';
requireLogin();

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT s.*, c.name as customer_name, c.phone 
                       FROM sales s 
                       LEFT JOIN customers c ON s.customer_id = c.id 
                       WHERE s.id = ?");
$stmt->execute([$id]);
$sale = $stmt->fetch();

if (!$sale) {
    echo "Sale not found.";
    exit();
}

$stmt_items = $pdo->prepare("SELECT si.*, pr.name as product_name 
                             FROM sale_items si 
                             JOIN products pr ON si.product_id = pr.id 
                             WHERE si.sale_id = ?");
$stmt_items->execute([$id]);
$items = $stmt_items->fetchAll();
?>

<?php require_once __DIR__ . '/../../includes/config.php';
requireLogin(); ?>
<?php require_once __DIR__ . '/../../includes/header.php'; ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2>Sale Details (ID: <?= htmlspecialchars($sale['id']) ?>)</h2>
            <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Sales</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h5 class="card-title">Customer Info</h5>
                    <p class="mb-1"><strong>Name:</strong> <?= htmlspecialchars($sale['customer_name'] ?? 'Walk-in Customer') ?></p>
                    <p class="mb-1"><strong>Phone:</strong> <?= htmlspecialchars($sale['phone'] ?? 'N/A') ?></p>
                    <p class="mb-0"><strong>Date:</strong> <?= htmlspecialchars(date('M d, Y h:i A', strtotime($sale['sale_date']))) ?></p>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Payment Info</h5>
                    <p class="mb-1"><strong>Type:</strong> <span class="text-uppercase"><?= htmlspecialchars($sale['payment_type']) ?></span></p>
                    <p class="mb-1"><strong>Total Amount:</strong> $<?= number_format($sale['total_amount'], 2) ?></p>
                    <p class="mb-1"><strong>Paid Amount:</strong> <span class="text-success">$<?= number_format($sale['paid_amount'], 2) ?></span></p>
                    <?php if ($sale['payment_type'] == 'credit'): ?>
                        <p class="mb-0 text-danger"><strong>Remaining Balance:</strong> $<?= number_format($sale['total_amount'] - $sale['paid_amount'], 2) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Sold Items</h5>
                </div>
                <div class="card-body">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['product_name']) ?></td>
                                <td><?= htmlspecialchars($item['quantity']) ?></td>
                                <td>$<?= number_format($item['price'], 2) ?></td>
                                <td>$<?= number_format($item['quantity'] * $item['price'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Grand Total:</th>
                                <th><h4>$<?= number_format($sale['total_amount'], 2) ?></h4></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
