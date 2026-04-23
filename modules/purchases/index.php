<?php
require_once __DIR__ . '/../../includes/header.php';

$stmt = $pdo->query("SELECT p.*, s.name as supplier_name 
                     FROM purchases p 
                     LEFT JOIN suppliers s ON p.supplier_id = s.id 
                     ORDER BY p.purchase_date DESC");
$purchases = $stmt->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Purchases</h2>
        <a href="create.php" class="btn btn-primary"><i class="bi bi-cart-plus"></i> Record Purchase</a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Supplier</th>
                            <th>Total Cost</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($purchases) > 0): ?>
                            <?php foreach ($purchases as $purchase): ?>
                            <tr>
                                <td><?= htmlspecialchars($purchase['id']) ?></td>
                                <td><?= htmlspecialchars(date('M d, Y h:i A', strtotime($purchase['purchase_date']))) ?></td>
                                <td><?= htmlspecialchars($purchase['supplier_name'] ?? 'Unknown') ?></td>
                                <td>$<?= number_format($purchase['total_cost'], 2) ?></td>
                                <td>
                                    <a href="view.php?id=<?= $purchase['id'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i> View</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center">No purchases found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
