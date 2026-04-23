<?php
require_once __DIR__ . '/../../includes/config.php';
requireLogin();

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';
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
            $stmt = $pdo->prepare("UPDATE products SET name = ?, category_id = ?, buying_price = ?, selling_price = ?, stock_quantity = ? WHERE id = ?");
            $stmt->execute([$name, $category_id, $buying_price, $selling_price, $stock_quantity, $id]);
            $success = "Product updated successfully.";
        } catch (PDOException $e) {
            $error = "Error updating product: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all required fields with valid values.";
    }
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "Product not found.";
    exit();
}
?>

<?php require_once __DIR__ . '/../../includes/config.php';
requireLogin(); ?>
<?php require_once __DIR__ . '/../../includes/header.php'; ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2>Edit Product</h2>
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
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Product Name *</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">-- No Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $product['category_id']) ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label">Buying Price ($) *</label>
                                <input type="number" step="0.01" name="buying_price" class="form-control" value="<?= htmlspecialchars($product['buying_price']) ?>" required>
                            </div>
                            <div class="col">
                                <label class="form-label">Selling Price ($) *</label>
                                <input type="number" step="0.01" name="selling_price" class="form-control" value="<?= htmlspecialchars($product['selling_price']) ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stock Quantity</label>
                            <input type="number" name="stock_quantity" class="form-control" value="<?= htmlspecialchars($product['stock_quantity']) ?>">
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
