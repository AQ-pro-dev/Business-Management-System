<?php
require_once __DIR__ . '/../../includes/config.php';
requireLogin();

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT p.*, s.name as supplier_name, s.phone 
                       FROM purchases p 
                       LEFT JOIN suppliers s ON p.supplier_id = s.id 
                       WHERE p.id = ?");
$stmt->execute([$id]);
$purchase = $stmt->fetch();

if (!$purchase) {
    echo "Purchase not found.";
    exit();
}

$stmt_items = $pdo->prepare("SELECT pi.*, pr.name as product_name 
                             FROM purchase_items pi 
                             JOIN products pr ON pi.product_id = pr.id 
                             WHERE pi.purchase_id = ?");
$stmt_items->execute([$id]);
$items = $stmt_items->fetchAll();
?>

<?php require_once __DIR__ . '/../../includes/config.php';
requireLogin(); ?>
<?php require_once __DIR__ . '/../../includes/header.php'; ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2>Purchase Details (ID: <?= htmlspecialchars($purchase['id']) ?>)</h2>
            <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Purchases</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h5 class="card-title">Supplier Info</h5>
                    <p class="mb-1"><strong>Name:</strong> <?= htmlspecialchars($purchase['supplier_name']) ?></p>
                    <p class="mb-1"><strong>Phone:</strong> <?= htmlspecialchars($purchase['phone'] ?? 'N/A') ?></p>
                    <p class="mb-0"><strong>Date:</strong> <?= htmlspecialchars(date('M d, Y h:i A', strtotime($purchase['purchase_date']))) ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Purchased Items</h5>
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
                                <th><h4>$<?= number_format($purchase['total_cost'], 2) ?></h4></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
