<?php
// File: admin/sales_report.php
// Sales Report Page

include '../config.php';
include '../includes/auth_admin.php';

// Default filter - today
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Build WHERE clause for date filter - SPECIFY bills.created_at
$where_conditions = [];
if (!empty($start_date)) {
    $where_conditions[] = "DATE(b.created_at) >= '$start_date'";
}
if (!empty($end_date)) {
    $where_conditions[] = "DATE(b.created_at) <= '$end_date'";
}
$where_clause = $where_conditions ? "WHERE " . implode(' AND ', $where_conditions) : '';

// Fetch sales data
$sales_query = "SELECT b.*, u.name as cashier_name 
                FROM bills b 
                JOIN users u ON b.cashier_id = u.id 
                $where_clause 
                ORDER BY b.created_at DESC";
$sales = mysqli_query($conn, $sales_query);

// Calculate total sales - SPECIFY bills.created_at for consistency
$total_where_conditions = [];
if (!empty($start_date)) {
    $total_where_conditions[] = "DATE(created_at) >= '$start_date'";
}
if (!empty($end_date)) {
    $total_where_conditions[] = "DATE(created_at) <= '$end_date'";
}
$total_where_clause = $total_where_conditions ? "WHERE " . implode(' AND ', $total_where_conditions) : '';

$total_sales_query = "SELECT SUM(grand_total) as total_sales FROM bills $total_where_clause";
$total_sales_result = mysqli_query($conn, $total_sales_query);
$total_sales = $total_sales_result->fetch_assoc()['total_sales'] ?: 0;

$page_title = "Sales Report";
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Sales Report</h2>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title mb-0">Filter Report</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="" class="row g-3">
            <div class="col-md-5">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo $start_date; ?>">
            </div>
            <div class="col-md-5">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo $end_date; ?>">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-4">
                <h4>₹<?php echo number_format($total_sales, 2); ?></h4>
                <p class="text-muted">Total Sales</p>
            </div>
            <div class="col-md-4">
                <h4><?php echo mysqli_num_rows($sales); ?></h4>
                <p class="text-muted">Total Bills</p>
            </div>
            <div class="col-md-4">
                <h4>₹<?php echo number_format($total_sales / max(mysqli_num_rows($sales), 1), 2); ?></h4>
                <p class="text-muted">Average Bill Value</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Sales Details</h5>
        <button onclick="window.print()" class="btn btn-sm btn-outline-primary">Print Report</button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Bill No</th>
                        <th>Date & Time</th>
                        <th>Cashier</th>
                        <th>Customer</th>
                        <th>Subtotal</th>
                        <th>Tax</th>
                        <th>Discount</th>
                        <th>Grand Total</th>
                        <th>Payment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (mysqli_num_rows($sales) > 0) {
                        while ($sale = mysqli_fetch_assoc($sales)): 
                    ?>
                    <tr>
                        <td><?php echo $sale['bill_number']; ?></td>
                        <td><?php echo date('M j, Y H:i', strtotime($sale['created_at'])); ?></td>
                        <td><?php echo $sale['cashier_name']; ?></td>
                        <td><?php echo $sale['customer_name'] ?: 'Walk-in Customer'; ?></td>
                        <td>₹<?php echo number_format($sale['subtotal'], 2); ?></td>
                        <td>₹<?php echo number_format($sale['tax_amount'], 2); ?></td>
                        <td>₹<?php echo number_format($sale['discount_amount'], 2); ?></td>
                        <td><strong>₹<?php echo number_format($sale['grand_total'], 2); ?></strong></td>
                        <td>
                            <span class="badge bg-info"><?php echo ucfirst($sale['payment_method']); ?></span>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo '<tr><td colspan="9" class="text-center">No sales data found for the selected period.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>