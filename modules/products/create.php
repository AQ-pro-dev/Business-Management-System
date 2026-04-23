<?php
require_once __DIR__ . '/../../includes/config.php';
requireLogin();

$error = '';
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category_id = $_POST['category_id'] ?? null;
    if ($category_id === '') $category_id = null;
    $buying_price = floatval($_POST['buying_price'] ?? 0);
    $selling_price = floatval($_POST['selling_price'] ?? 0);
    $stock_quantity = intval($_POST['stock_quantity'] ?? 0);
    
    if ($name && $buying_price > 0 && $selling_price > 0) {
        try {
            $stmt = $pdo->prepare("INSERT INTO products (name, category_id, buying_price, selling_price, stock_quantity) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $category_id, $buying_price, $selling_price, $stock_quantity]);
            header("Location: index.php");
            exit();
        } catch (PDOException $e) {
            $error = "Error adding product: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all required fields with valid values.";
    }
}
?>

<?php require_once __DIR__ . '/../../includes/config.php';
requireLogin(); ?>
<?php require_once __DIR__ . '/../../includes/header.php'; ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2>Add Product</h2>
            <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Products</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Product Name *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">-- No Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label">Buying Price ($) *</label>
                                <input type="number" step="0.01" name="buying_price" class="form-control" required>
                            </div>
                            <div class="col">
                                <label class="form-label">Selling Price ($) *</label>
                                <input type="number" step="0.01" name="selling_price" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Initial Stock Quantity</label>
                            <input type="number" name="stock_quantity" class="form-control" value="0">
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
