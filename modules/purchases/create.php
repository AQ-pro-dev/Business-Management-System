<?php
require_once __DIR__ . '/../../includes/config.php';
requireLogin();

$error = '';
$success = '';

// Fetch suppliers
$suppliers = $pdo->query("SELECT id, name FROM suppliers ORDER BY name")->fetchAll();

// Fetch products
$products = $pdo->query("SELECT id, name, buying_price FROM products ORDER BY name")->fetchAll();
$products_json = json_encode($products);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $supplier_id = $_POST['supplier_id'] ?? null;
    $product_ids = $_POST['product_id'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    $prices = $_POST['price'] ?? [];
    
    if ($supplier_id && count($product_ids) > 0) {
        try {
            $pdo->beginTransaction();
            
            $total_cost = 0;
            foreach ($product_ids as $index => $pid) {
                $qty = intval($quantities[$index]);
                $price = floatval($prices[$index]);
                $total_cost += ($qty * $price);
            }
            
            // Insert purchase
            $stmt = $pdo->prepare("INSERT INTO purchases (supplier_id, total_cost) VALUES (?, ?)");
            $stmt->execute([$supplier_id, $total_cost]);
            $purchase_id = $pdo->lastInsertId();
            
            // Insert items and update stock
            $stmt_item = $pdo->prepare("INSERT INTO purchase_items (purchase_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt_stock = $pdo->prepare("UPDATE products SET stock_quantity = stock_quantity + ? WHERE id = ?");
            
            foreach ($product_ids as $index => $pid) {
                $qty = intval($quantities[$index]);
                $price = floatval($prices[$index]);
                
                $stmt_item->execute([$purchase_id, $pid, $qty, $price]);
                $stmt_stock->execute([$qty, $pid]);
            }
            
            $pdo->commit();
            header("Location: view.php?id=" . $purchase_id);
            exit();
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error recording purchase: " . $e->getMessage();
        }
    } else {
        $error = "Please select a supplier and add at least one product.";
    }
}
?>

<?php require_once __DIR__ . '/../../includes/config.php';
requireLogin(); ?>
<?php require_once __DIR__ . '/../../includes/header.php'; ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2>Record Purchase</h2>
            <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Purchases</a>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Select Supplier *</label>
                        <select name="supplier_id" class="form-select" required>
                            <option value="">-- Choose Supplier --</option>
                            <?php foreach ($suppliers as $sup): ?>
                                <option value="<?= $sup['id'] ?>"><?= htmlspecialchars($sup['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Purchase Items</h5>
                <button type="button" class="btn btn-sm btn-success" id="addItemBtn"><i class="bi bi-plus"></i> Add Item</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="itemsTable">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th width="150">Quantity</th>
                                <th width="200">Unit Price ($)</th>
                                <th width="200">Total ($)</th>
                                <th width="80"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Dynamic rows via JS -->
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Grand Total:</th>
                                <th><h4 id="grandTotal">$0.00</h4></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Save Purchase</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
const productsData = <?= $products_json ?>;

function createRow() {
    let options = '<option value="">-- Select --</option>';
    productsData.forEach(p => {
        options += `<option value="${p.id}" data-price="${p.buying_price}">${p.name}</option>`;
    });

    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <select name="product_id[]" class="form-select product-select" required>
                ${options}
            </select>
        </td>
        <td>
            <input type="number" name="quantity[]" class="form-control qty-input" min="1" value="1" required>
        </td>
        <td>
            <input type="number" step="0.01" name="price[]" class="form-control price-input" value="0.00" required>
        </td>
        <td>
            <input type="text" class="form-control row-total" readonly value="0.00">
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm remove-row"><i class="bi bi-trash"></i></button>
        </td>
    `;
    return tr;
}

function calcTotal() {
    let grand = 0;
    document.querySelectorAll('#itemsTable tbody tr').forEach(row => {
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const total = qty * price;
        row.querySelector('.row-total').value = total.toFixed(2);
        grand += total;
    });
    document.getElementById('grandTotal').innerText = '$' + grand.toFixed(2);
}

document.getElementById('addItemBtn').addEventListener('click', () => {
    document.querySelector('#itemsTable tbody').appendChild(createRow());
});

document.querySelector('#itemsTable').addEventListener('change', (e) => {
    if (e.target.classList.contains('product-select')) {
        const selected = e.target.options[e.target.selectedIndex];
        const price = selected.getAttribute('data-price') || 0;
        const row = e.target.closest('tr');
        row.querySelector('.price-input').value = price;
        calcTotal();
    }
});

document.querySelector('#itemsTable').addEventListener('input', (e) => {
    if (e.target.classList.contains('qty-input') || e.target.classList.contains('price-input')) {
        calcTotal();
    }
});

document.querySelector('#itemsTable').addEventListener('click', (e) => {
    if (e.target.closest('.remove-row')) {
        e.target.closest('tr').remove();
        calcTotal();
    }
});

// Add first row on load
document.querySelector('#itemsTable tbody').appendChild(createRow());
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
