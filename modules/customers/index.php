<?php
require_once __DIR__ . '/../../includes/header.php';

$stmt = $pdo->query("SELECT * FROM customers ORDER BY created_at DESC");
$customers = $stmt->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Customers</h2>
        <a href="create.php" class="btn btn-primary"><i class="bi bi-person-plus"></i> Add Customer</a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Total Credit</th>
                            <th>Total Paid</th>
                            <th>Balance</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($customers) > 0): ?>
                            <?php foreach ($customers as $customer): 
                                $balance = $customer['total_credit'] - $customer['total_paid'];
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($customer['id']) ?></td>
                                <td><?= htmlspecialchars($customer['name']) ?></td>
                                <td><?= htmlspecialchars($customer['phone'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($customer['address'] ?? '-') ?></td>
                                <td>$<?= number_format($customer['total_credit'], 2) ?></td>
                                <td class="text-success">$<?= number_format($customer['total_paid'], 2) ?></td>
                                <td class="<?= $balance > 0 ? 'text-danger fw-bold' : '' ?>">$<?= number_format($balance, 2) ?></td>
                                <td>
                                    <a href="edit.php?id=<?= $customer['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                    <a href="delete.php?id=<?= $customer['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?');"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="8" class="text-center">No customers found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
