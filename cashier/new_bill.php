<?php
// File: cashier/new_bill.php
// New Bill Creation Page

include '../config.php';
include '../includes/auth_cashier.php';

$cashier_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle bill creation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_bill'])) {
    // Generate bill number
    $bill_number = 'BILL-' . date('Ymd-His') . '-' . rand(100, 999);
    
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $customer_phone = mysqli_real_escape_string($conn, $_POST['customer_phone']);
    $subtotal = mysqli_real_escape_string($conn, $_POST['subtotal']);
    $tax_amount = mysqli_real_escape_string($conn, $_POST['tax_amount']);
    $discount_amount = mysqli_real_escape_string($conn, $_POST['discount_amount']);
    $grand_total = mysqli_real_escape_string($conn, $_POST['grand_total']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    
    // Validate required fields
    if (empty($subtotal) || empty($grand_total)) {
        $error = "Bill calculation error. Please try again.";
    } else {
        // Start transaction
        mysqli_begin_transaction($conn);
        
        try {
            // Insert bill
            $bill_sql = "INSERT INTO bills (bill_number, cashier_id, customer_name, customer_phone, subtotal, tax_amount, discount_amount, grand_total, payment_method) 
                         VALUES ('$bill_number', '$cashier_id', '$customer_name', '$customer_phone', '$subtotal', '$tax_amount', '$discount_amount', '$grand_total', '$payment_method')";
            
            if (!mysqli_query($conn, $bill_sql)) {
                throw new Exception("Error creating bill: " . mysqli_error($conn));
            }
            
            $bill_id = mysqli_insert_id($conn);
            
            // Insert bill items and update stock
            if (isset($_POST['product_id']) && is_array($_POST['product_id'])) {
                foreach ($_POST['product_id'] as $index => $product_id) {
                    $quantity = $_POST['quantity'][$index];
                    $unit_price = $_POST['unit_price'][$index];
                    $total_price = $_POST['total_price'][$index];
                    
                    // Validate item data
                    if (empty($product_id) || empty($quantity) || empty($unit_price)) {
                        continue; // Skip invalid items
                    }
                    
                    // Insert bill item
                    $item_sql = "INSERT INTO bill_items (bill_id, product_id, quantity, unit_price, total_price) 
                                 VALUES ('$bill_id', '$product_id', '$quantity', '$unit_price', '$total_price')";
                    
                    if (!mysqli_query($conn, $item_sql)) {
                        throw new Exception("Error adding bill item: " . mysqli_error($conn));
                    }
                    
                    // Update product stock
                    $update_stock_sql = "UPDATE products SET stock_quantity = stock_quantity - $quantity WHERE product_id = '$product_id'";
                    if (!mysqli_query($conn, $update_stock_sql)) {
                        throw new Exception("Error updating stock: " . mysqli_error($conn));
                    }
                }
            } else {
                throw new Exception("No products added to the bill.");
            }
            
            // Commit transaction
            mysqli_commit($conn);
            
            // Success - redirect to bill receipt
            $_SESSION['success_message'] = "Bill created successfully!";
            header("Location: view_bill_details.php?id=$bill_id&print=true");
            exit();
            
        } catch (Exception $e) {
            // Rollback transaction on error
            mysqli_rollback($conn);
            $error = $e->getMessage();
        }
    }
}

// Fetch active products
$products = mysqli_query($conn, 
    "SELECT p.*, c.category_name 
     FROM products p 
     LEFT JOIN categories c ON p.category_id = c.category_id 
     WHERE p.status = 'active' AND p.stock_quantity > 0 
     ORDER BY p.product_name");

$page_title = "Create New Bill";
include '../includes/header.php';

// Show success message if redirected from successful bill creation
if (isset($_SESSION['success_message'])) {
    echo '<div class="alert alert-success">' . $_SESSION['success_message'] . '</div>';
    unset($_SESSION['success_message']);
}
?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Create New Bill</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form id="billForm" method="POST" action="">
                    <!-- Product Selection -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="product_select" class="form-label">Select Product</label>
                            <select class="form-select" id="product_select">
                                <option value="">Choose a product...</option>
                                <?php while ($product = mysqli_fetch_assoc($products)): ?>
                                    <option value="<?php echo $product['product_id']; ?>" 
                                            data-price="<?php echo $product['unit_price']; ?>"
                                            data-stock="<?php echo $product['stock_quantity']; ?>"
                                            data-unit="<?php echo $product['unit']; ?>"
                                            data-name="<?php echo $product['product_name']; ?>">
                                        <?php echo $product['product_name']; ?> - ₹<?php echo $product['unit_price']; ?>/<?php echo $product['unit']; ?> (Stock: <?php echo $product['stock_quantity']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" class="form-control" id="quantity" value="1" min="1" max="1000">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="button" class="btn btn-primary w-100" onclick="addProduct()">Add to Bill</button>
                        </div>
                    </div>

                    <!-- Bill Items Table -->
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered" id="billItemsTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="billItems">
                                <!-- Bill items will be added here dynamically -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Calculations and Customer Details -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Customer Details</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="customer_name" class="form-label">Customer Name (Optional)</label>
                                        <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Walk-in Customer">
                                    </div>
                                    <div class="mb-3">
                                        <label for="customer_phone" class="form-label">Customer Phone (Optional)</label>
                                        <input type="text" class="form-control" id="customer_phone" name="customer_phone" placeholder="Phone number">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Bill Summary</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal:</span>
                                        <span>₹<span id="subtotal_display">0.00</span></span>
                                        <input type="hidden" name="subtotal" id="subtotal" value="0">
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Tax (5%):</span>
                                        <span>₹<span id="tax_display">0.00</span></span>
                                        <input type="hidden" name="tax_amount" id="tax_amount" value="0">
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Discount:</span>
                                        <span>₹<span id="discount_display">0.00</span></span>
                                        <input type="hidden" name="discount_amount" id="discount_amount" value="0">
                                    </div>
                                    <div class="d-flex justify-content-between mb-3 border-top pt-2">
                                        <span><strong>Grand Total:</strong></span>
                                        <span><strong>₹<span id="grand_total_display">0.00</span></strong></span>
                                        <input type="hidden" name="grand_total" id="grand_total" value="0">
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="form-label"><strong>Payment Method *</strong></label>
                                        <div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="payment_method" id="cash" value="cash" checked required>
                                                <label class="form-check-label" for="cash">Cash</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="payment_method" id="upi" value="upi" required>
                                                <label class="form-check-label" for="upi">UPI</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="payment_method" id="card" value="card" required>
                                                <label class="form-check-label" for="card">Card</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="button" class="btn btn-secondary me-md-2" onclick="clearBill()">Clear Bill</button>
                        <button type="submit" name="create_bill" class="btn btn-success btn-lg" id="createBillBtn" disabled>
                            <i class="fas fa-save"></i> Create Bill & Print
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Bill items array
let billItems = [];

function addProduct() {
    const productSelect = document.getElementById('product_select');
    const quantityInput = document.getElementById('quantity');
    
    if (!productSelect.value) {
        alert('Please select a product');
        return;
    }
    
    const productId = productSelect.value;
    const productName = productSelect.options[productSelect.selectedIndex].getAttribute('data-name');
    const unitPrice = parseFloat(productSelect.options[productSelect.selectedIndex].getAttribute('data-price'));
    const stock = parseInt(productSelect.options[productSelect.selectedIndex].getAttribute('data-stock'));
    const unit = productSelect.options[productSelect.selectedIndex].getAttribute('data-unit');
    const quantity = parseInt(quantityInput.value);
    
    if (quantity <= 0 || isNaN(quantity)) {
        alert('Please enter a valid quantity');
        return;
    }
    
    if (quantity > stock) {
        alert('Insufficient stock! Available: ' + stock);
        return;
    }
    
    // Check if product already exists in bill
    const existingItemIndex = billItems.findIndex(item => item.productId === productId);
    if (existingItemIndex !== -1) {
        const existingItem = billItems[existingItemIndex];
        const newQuantity = existingItem.quantity + quantity;
        if (newQuantity > stock) {
            alert('Total quantity exceeds available stock! Available: ' + stock);
            return;
        }
        billItems[existingItemIndex].quantity = newQuantity;
        billItems[existingItemIndex].totalPrice = newQuantity * unitPrice;
    } else {
        billItems.push({
            productId: productId,
            productName: productName,
            unitPrice: unitPrice,
            quantity: quantity,
            totalPrice: quantity * unitPrice,
            unit: unit
        });
    }
    
    updateBillTable();
    calculateTotals();
    quantityInput.value = 1;
    productSelect.focus();
}

function removeProduct(index) {
    billItems.splice(index, 1);
    updateBillTable();
    calculateTotals();
}

function updateBillTable() {
    const tbody = document.getElementById('billItems');
    tbody.innerHTML = '';
    
    if (billItems.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No products added to bill</td></tr>';
    } else {
        billItems.forEach((item, index) => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${item.productName}</td>
                <td>${item.quantity} ${item.unit}</td>
                <td>₹${item.unitPrice.toFixed(2)}</td>
                <td>₹${item.totalPrice.toFixed(2)}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeProduct(${index})">
                        <i class="fas fa-trash"></i> Remove
                    </button>
                    <input type="hidden" name="product_id[]" value="${item.productId}">
                    <input type="hidden" name="quantity[]" value="${item.quantity}">
                    <input type="hidden" name="unit_price[]" value="${item.unitPrice}">
                    <input type="hidden" name="total_price[]" value="${item.totalPrice}">
                </td>
            `;
            tbody.appendChild(row);
        });
    }
    
    // Enable/disable create bill button
    document.getElementById('createBillBtn').disabled = billItems.length === 0;
}

function calculateTotals() {
    const subtotal = billItems.reduce((sum, item) => sum + item.totalPrice, 0);
    const tax = subtotal * 0.05; // 5% tax
    const discount = 0; // Can be extended to add discount functionality
    const grandTotal = subtotal + tax - discount;
    
    // Update hidden inputs
    document.getElementById('subtotal').value = subtotal.toFixed(2);
    document.getElementById('tax_amount').value = tax.toFixed(2);
    document.getElementById('discount_amount').value = discount.toFixed(2);
    document.getElementById('grand_total').value = grandTotal.toFixed(2);
    
    // Update display
    document.getElementById('subtotal_display').textContent = subtotal.toFixed(2);
    document.getElementById('tax_display').textContent = tax.toFixed(2);
    document.getElementById('discount_display').textContent = discount.toFixed(2);
    document.getElementById('grand_total_display').textContent = grandTotal.toFixed(2);
}

function clearBill() {
    if (confirm('Are you sure you want to clear the current bill?')) {
        billItems = [];
        updateBillTable();
        calculateTotals();
        document.getElementById('customer_name').value = '';
        document.getElementById('customer_phone').value = '';
        document.getElementById('cash').checked = true;
    }
}

// Initialize
updateBillTable();
calculateTotals();

// Add keyboard shortcut for adding products
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && document.getElementById('product_select').value) {
        e.preventDefault();
        addProduct();
    }
});
</script>

<?php include '../includes/footer.php'; ?>