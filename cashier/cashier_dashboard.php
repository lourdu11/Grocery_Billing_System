<?php
// File: cashier/cashier_dashboard.php
// Cashier Dashboard

include '../config.php';
include '../includes/auth_cashier.php';

$cashier_id = $_SESSION['user_id'];

// Get statistics for this cashier
$today = date('Y-m-d');
$bills_today = mysqli_query($conn, "SELECT COUNT(*) as count FROM bills WHERE cashier_id = '$cashier_id' AND DATE(created_at) = '$today'")->fetch_assoc()['count'];
$sales_today = mysqli_query($conn, "SELECT SUM(grand_total) as total FROM bills WHERE cashier_id = '$cashier_id' AND DATE(created_at) = '$today'")->fetch_assoc()['total'];
$sales_today = $sales_today ? $sales_today : 0;

$total_bills = mysqli_query($conn, "SELECT COUNT(*) as count FROM bills WHERE cashier_id = '$cashier_id'")->fetch_assoc()['count'];
$total_sales = mysqli_query($conn, "SELECT SUM(grand_total) as total FROM bills WHERE cashier_id = '$cashier_id'")->fetch_assoc()['total'];
$total_sales = $total_sales ? $total_sales : 0;

$page_title = "Cashier Dashboard";
include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $bills_today; ?></h4>
                        <p>Bills Today</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-receipt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>₹<?php echo number_format($sales_today, 2); ?></h4>
                        <p>Sales Today</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-rupee-sign fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $total_bills; ?></h4>
                        <p>Total Bills</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-file-invoice fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>₹<?php echo number_format($total_sales, 2); ?></h4>
                        <p>Total Sales</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chart-line fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="new_bill.php" class="btn btn-success btn-lg">Create New Bill</a>
                    <a href="view_bills.php" class="btn btn-outline-primary">View All Bills</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Recent Bills</h5>
            </div>
            <div class="card-body">
                <?php
                $recent_bills = mysqli_query($conn, 
                    "SELECT * FROM bills 
                     WHERE cashier_id = '$cashier_id' 
                     ORDER BY created_at DESC 
                     LIMIT 5");
                
                if (mysqli_num_rows($recent_bills) > 0) {
                    while ($bill = mysqli_fetch_assoc($recent_bills)) {
                        echo "<div class='d-flex justify-content-between border-bottom py-2'>
                                <div>
                                    <strong>{$bill['bill_number']}</strong><br>
                                    <small class='text-muted'>" . ($bill['customer_name'] ?: 'Walk-in Customer') . "</small>
                                </div>
                                <div class='text-end'>
                                    <strong>₹" . number_format($bill['grand_total'], 2) . "</strong><br>
                                    <small class='text-muted'>" . date('M j, H:i', strtotime($bill['created_at'])) . "</small>
                                </div>
                              </div>";
                    }
                } else {
                    echo "<p class='text-muted'>No recent bills found.</p>";
                }
                ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>