<?php
require_once __DIR__ . '/../../includes/config.php';
requireLogin();

$error = '';
$success = '';

// Fetch customers
$customers = $pdo->query("SELECT id, name FROM customers ORDER BY name")->fetchAll();

// Fetch products with stock > 0
$products = $pdo->query("SELECT id, name, selling_price, stock_quantity FROM products WHERE stock_quantity > 0 ORDER BY name")->fetchAll();
$products_json = json_encode($products);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_POST['customer_id'] ?? null;
    if ($customer_id === '') $customer_id = null;
    
    $payment_type = $_POST['payment_type'] ?? 'cash';
    $paid_amount = floatval($_POST['paid_amount'] ?? 0);
    
    $product_ids = $_POST['product_id'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    $prices = $_POST['price'] ?? [];
    
    // Validation
    if ($payment_type === 'credit' && !$customer_id) {
        $error = "Customer must be selected for Credit sales.";
    } elseif (count($product_ids) === 0) {
        $error = "Please add at least one product to sell.";
    } else {
        try {
            $pdo->beginTransaction();
            
            $total_amount = 0;
            foreach ($product_ids as $index => $pid) {
                $qty = intval($quantities[$index]);
                $price = floatval($prices[$index]);
                $total_amount += ($qty * $price);
                
                // Validate stock logic could go here (if qty > current stock)
                $stmt = $pdo->prepare("SELECT stock_quantity FROM products WHERE id = ? FOR UPDATE");
                $stmt->execute([$pid]);
                $current_stock = $stmt->fetchColumn();
                if ($qty > $current_stock) {
                    throw new Exception("Insufficient stock for product ID $pid");
                }
            }
            
            // Adjust paid amount if greater than total
            if ($paid_amount > $total_amount) {
                $paid_amount = $total_amount;
            }
            
            // For pure cash sale without partial payment logic, paid matches total if left 0
            if ($payment_type === 'cash' && $paid_amount == 0) {
                $paid_amount = $total_amount;
            }

            // Insert Sale
            $stmt = $pdo->prepare("INSERT INTO sales (customer_id, total_amount, paid_amount, payment_type) VALUES (?, ?, ?, ?)");
            $stmt->execute([$customer_id, $total_amount, $paid_amount, $payment_type]);
            $sale_id = $pdo->lastInsertId();
            
            // Insert items and decrease stock
            $stmt_item = $pdo->prepare("INSERT INTO sale_items (sale_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt_stock = $pdo->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
            
            foreach ($product_ids as $index => $pid) {
                $qty = intval($quantities[$index]);
                $price = floatval($prices[$index]);
                
                $stmt_item->execute([$sale_id, $pid, $qty, $price]);
                $stmt_stock->execute([$qty, $pid]);
            }
            
            // Update Customer Ledger
            if ($customer_id) {
                $stmt_cust = $pdo->prepare("UPDATE customers SET total_credit = total_credit + ?, total_paid = total_paid + ? WHERE id = ?");
                $stmt_cust->execute([$total_amount, $paid_amount, $customer_id]);
            }
            
            $pdo->commit();
            header("Location: view.php?id=" . $sale_id);
            exit();
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error recording sale: " . $e->getMessage();
        }
    }
}
?>

<?php require_once __DIR__ . '/../../includes/config.php';
requireLogin(); ?>
<?php require_once __DIR__ . '/../../includes/header.php'; ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2>Record Sale</h2>
            <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Sales</a>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="row">
            <div class="col-md-9">
                <div class="card shadow mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Sale Items</h5>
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
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Sale Details</h5>
                        <hr>
                        
                        <div class="mb-3">
                            <label class="form-label">Customer</label>
                            <select name="customer_id" id="customer_select" class="form-select">
                                <option value="">Walk-in Customer</option>
                                <?php foreach ($customers as $cust): ?>
                                    <option value="<?= $cust['id'] ?>"><?= htmlspecialchars($cust['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted d-block mt-1">Required for credit sales.</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Payment Type</label>
                            <select name="payment_type" id="payment_type" class="form-select">
                                <option value="cash">Cash</option>
                                <option value="credit">Credit / Udhaar</option>
                            </select>
                        </div>
                        
                        <div class="mb-3" id="paid_amount_container" style="display: none;">
                            <label class="form-label">Advanced Paid Amount ($)</label>
                            <input type="number" step="0.01" name="paid_amount" id="paid_amount" class="form-control" value="0.00">
                        </div>
                        
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-check-circle"></i> Complete Sale</button>
                        </div>
                    </div>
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
        options += `<option value="${p.id}" data-price="${p.selling_price}" data-stock="${p.stock_quantity}">${p.name} (Stock: ${p.stock_quantity})</option>`;
    });

    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <select name="product_id[]" class="form-select product-select" required>
                ${options}
            </select>
            <small class="text-muted stock-label"></small>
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
        const qtySelect = row.querySelector('.qty-input');
        const qty = parseFloat(qtySelect.value) || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        
        // Stock Validation
        const productSelect = row.querySelector('.product-select');
        const selectedOpt = productSelect.options[productSelect.selectedIndex];
        let maxStock = 999999;
        if(selectedOpt && selectedOpt.value) {
            maxStock = parseInt(selectedOpt.getAttribute('data-stock'));
            if(qty > maxStock) {
                qtySelect.value = maxStock;
                alert("Cannot exceed available stock: " + maxStock);
                return calcTotal(); // Recalculate
            }
        }
        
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
        const stock = selected.getAttribute('data-stock') || 0;
        const row = e.target.closest('tr');
        
        row.querySelector('.price-input').value = price;
        row.querySelector('.stock-label').innerText = 'Max Stock: ' + stock;
        row.querySelector('.qty-input').setAttribute('max', stock);
        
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

// UI dependencies
document.getElementById('payment_type').addEventListener('change', function() {
    if(this.value === 'credit') {
        document.getElementById('paid_amount_container').style.display = 'block';
    } else {
        document.getElementById('paid_amount_container').style.display = 'none';
        document.getElementById('paid_amount').value = '0.00';
    }
});

// Prevent form submission if Credit is selected without a customer
document.querySelector('form').addEventListener('submit', function(e) {
    if (document.getElementById('payment_type').value === 'credit' && document.getElementById('customer_select').value === '') {
        e.preventDefault();
        alert('Please select a customer for Credit Sales.');
    }
});

// Add first row on load
document.querySelector('#itemsTable tbody').appendChild(createRow());
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
