<?php
require_once __DIR__ . '/../../includes/config.php';
requireLogin();

$error = '';
$success = '';

$customers = $pdo->query("SELECT id, name, (total_credit - total_paid) as balance FROM customers WHERE (total_credit - total_paid) > 0 ORDER BY name")->fetchAll();

$preselect_id = $_GET['customer_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_POST['customer_id'] ?? null;
    $amount = floatval($_POST['amount'] ?? 0);
    
    if ($customer_id && $amount > 0) {
        try {
            $pdo->beginTransaction();
            
            // Insert Payment
            $stmt = $pdo->prepare("INSERT INTO payments (customer_id, amount_paid) VALUES (?, ?)");
            $stmt->execute([$customer_id, $amount]);
            
            // Update Customer total_paid
            $stmt = $pdo->prepare("UPDATE customers SET total_paid = total_paid + ? WHERE id = ?");
            $stmt->execute([$amount, $customer_id]);
            
            $pdo->commit();
            $success = "Payment recorded successfully.";
            
            // Refresh customer list to update balances
            $customers = $pdo->query("SELECT id, name, (total_credit - total_paid) as balance FROM customers WHERE (total_credit - total_paid) > 0 ORDER BY name")->fetchAll();
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error recording payment: " . $e->getMessage();
        }
    } else {
        $error = "Please select a customer and enter a valid amount.";
    }
}
?>

<?php require_once __DIR__ . '/../../includes/config.php';
requireLogin(); ?>
<?php require_once __DIR__ . '/../../includes/header.php'; ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2>Receive Payment</h2>
            <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Loans</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($success) ?> <a href="index.php">Go to Loans</a></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Select Customer (Only with Pending Loans)</label>
                            <select name="customer_id" class="form-select" id="customerSelect" required>
                                <option value="">-- Choose Customer --</option>
                                <?php foreach ($customers as $c): ?>
                                    <option value="<?= $c['id'] ?>" data-balance="<?= $c['balance'] ?>" <?= ($preselect_id == $c['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($c['name']) ?> (Remaining: $<?= number_format($c['balance'], 2) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Payment Amount ($) *</label>
                            <input type="number" step="0.01" name="amount" id="paymentAmount" class="form-control" required>
                            <small class="text-muted d-block mt-1"><a href="#" id="payFullLink">Pay Full Remaning Balance</a></small>
                        </div>
                        
                        <button type="submit" class="btn btn-success btn-lg mt-3"><i class="bi bi-check-circle"></i> Save Payment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('payFullLink').addEventListener('click', function(e) {
    e.preventDefault();
    const select = document.getElementById('customerSelect');
    const selectedOpt = select.options[select.selectedIndex];
    if(selectedOpt && selectedOpt.value) {
        document.getElementById('paymentAmount').value = selectedOpt.getAttribute('data-balance');
    } else {
        alert("Please select a customer first.");
    }
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
