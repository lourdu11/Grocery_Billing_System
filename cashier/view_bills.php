<?php
// File: cashier/view_bills.php
// View Bills Page

include '../config.php';
include '../includes/auth_cashier.php';

$cashier_id = $_SESSION['user_id'];

// Fetch all bills for this cashier
$bills = mysqli_query($conn, 
    "SELECT * FROM bills 
     WHERE cashier_id = '$cashier_id' 
     ORDER BY created_at DESC");

$page_title = "View Bills";
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>My Bills</h2>
    <a href="new_bill.php" class="btn btn-success">Create New Bill</a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Bill No</th>
                        <th>Date & Time</th>
                        <th>Customer</th>
                        <th>Subtotal</th>
                        <th>Tax</th>
                        <th>Discount</th>
                        <th>Grand Total</th>
                        <th>Payment</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($bill = mysqli_fetch_assoc($bills)): ?>
                    <tr>
                        <td><?php echo $bill['bill_number']; ?></td>
                        <td><?php echo date('M j, Y H:i', strtotime($bill['created_at'])); ?></td>
                        <td><?php echo $bill['customer_name'] ?: 'Walk-in Customer'; ?></td>
                        <td>₹<?php echo number_format($bill['subtotal'], 2); ?></td>
                        <td>₹<?php echo number_format($bill['tax_amount'], 2); ?></td>
                        <td>₹<?php echo number_format($bill['discount_amount'], 2); ?></td>
                        <td><strong>₹<?php echo number_format($bill['grand_total'], 2); ?></strong></td>
                        <td>
                            <span class="badge bg-info"><?php echo ucfirst($bill['payment_method']); ?></span>
                        </td>
                        <td>
                            <a href="view_bill_details.php?id=<?php echo $bill['bill_id']; ?>" class="btn btn-sm btn-primary">View</a>
                            <a href="view_bill_details.php?id=<?php echo $bill['bill_id']; ?>&print=true" class="btn btn-sm btn-success">Print</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>