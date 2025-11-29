<?php
// File: cashier/view_bill_details.php
// View Bill Details Page

include '../config.php';
include '../includes/auth_cashier.php';

if (!isset($_GET['id'])) {
    header("Location: view_bills.php");
    exit();
}

$bill_id = mysqli_real_escape_string($conn, $_GET['id']);
$cashier_id = $_SESSION['user_id'];

// Fetch bill details
$bill = mysqli_query($conn, 
    "SELECT b.*, u.name as cashier_name 
     FROM bills b 
     JOIN users u ON b.cashier_id = u.id 
     WHERE b.bill_id = '$bill_id' AND b.cashier_id = '$cashier_id'")->fetch_assoc();

if (!$bill) {
    header("Location: view_bills.php");
    exit();
}

// Fetch bill items
$bill_items = mysqli_query($conn, 
    "SELECT bi.*, p.product_name, p.unit 
     FROM bill_items bi 
     JOIN products p ON bi.product_id = p.product_id 
     WHERE bi.bill_id = '$bill_id'");

$page_title = "Bill Details - " . $bill['bill_number'];
include '../includes/header.php';

// Print-specific CSS
if (isset($_GET['print'])) {
    echo '<style>
        @media print {
            .navbar, .btn, .no-print { display: none !important; }
            .container { max-width: 100% !important; }
            .card { border: none !important; box-shadow: none !important; }
            .table { font-size: 14px; }
        }
    </style>';
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Bill Details</h4>
                <div class="no-print">
                    <a href="view_bills.php" class="btn btn-secondary btn-sm">Back to Bills</a>
                    <button onclick="window.print()" class="btn btn-success btn-sm">Print Bill</button>
                </div>
            </div>
            <div class="card-body">
                <!-- Bill Header -->
                <div class="text-center mb-4">
                    <h2 class="text-success">Grocery Store Billing System</h2>
                    <p class="text-muted">123 Main Street, City - 600001</p>
                    <p class="text-muted">Phone: +91 9876543210 | Email: info@grocerystore.com</p>
                </div>

                <!-- Bill Information -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Bill No:</strong></td>
                                <td><?php echo $bill['bill_number']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Date:</strong></td>
                                <td><?php echo date('d/m/Y', strtotime($bill['created_at'])); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Time:</strong></td>
                                <td><?php echo date('H:i:s', strtotime($bill['created_at'])); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Cashier:</strong></td>
                                <td><?php echo $bill['cashier_name']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Customer:</strong></td>
                                <td><?php echo $bill['customer_name'] ?: 'Walk-in Customer'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Payment:</strong></td>
                                <td><?php echo ucfirst($bill['payment_method']); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Bill Items -->
                <div class="table-responsive mb-4">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Product Name</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $counter = 1;
                            while ($item = mysqli_fetch_assoc($bill_items)): 
                            ?>
                            <tr>
                                <td><?php echo $counter++; ?></td>
                                <td><?php echo $item['product_name']; ?></td>
                                <td><?php echo $item['quantity'] . ' ' . $item['unit']; ?></td>
                                <td>₹<?php echo number_format($item['unit_price'], 2); ?></td>
                                <td>₹<?php echo number_format($item['total_price'], 2); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Bill Summary -->
                <div class="row justify-content-end">
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr>
                                <td><strong>Subtotal:</strong></td>
                                <td>₹<?php echo number_format($bill['subtotal'], 2); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Tax (5%):</strong></td>
                                <td>₹<?php echo number_format($bill['tax_amount'], 2); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Discount:</strong></td>
                                <td>₹<?php echo number_format($bill['discount_amount'], 2); ?></td>
                            </tr>
                            <tr class="table-success">
                                <td><strong>Grand Total:</strong></td>
                                <td><strong>₹<?php echo number_format($bill['grand_total'], 2); ?></strong></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-center mt-4">
                    <p class="text-muted">Thank you for your business!</p>
                    <p class="text-muted">Goods once sold cannot be returned or exchanged</p>
                    <p class="text-muted">Visit again!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>