<?php
// File: admin/admin_dashboard.php
// Admin Dashboard

include '../config.php';
include '../includes/auth_admin.php';

// Get statistics
$products_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$categories_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM categories")->fetch_assoc()['count'];

$today = date('Y-m-d');
$bills_today = mysqli_query($conn, "SELECT COUNT(*) as count FROM bills WHERE DATE(created_at) = '$today'")->fetch_assoc()['count'];
$sales_today = mysqli_query($conn, "SELECT SUM(grand_total) as total FROM bills WHERE DATE(created_at) = '$today'")->fetch_assoc()['total'];
$sales_today = $sales_today ? $sales_today : 0;

$page_title = "Admin Dashboard";
include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $products_count; ?></h4>
                        <p>Total Products</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-box fa-2x"></i>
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
                        <h4><?php echo $categories_count; ?></h4>
                        <p>Total Categories</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-tags fa-2x"></i>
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
        <div class="card bg-info text-white">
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
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="manage_products.php" class="btn btn-outline-primary">Manage Products</a>
                    <a href="manage_categories.php" class="btn btn-outline-success">Manage Categories</a>
                    <a href="manage_users.php" class="btn btn-outline-warning">Manage Users</a>
                    <a href="sales_report.php" class="btn btn-outline-info">View Sales Report</a>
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
                    "SELECT b.*, u.name as cashier_name 
                     FROM bills b 
                     JOIN users u ON b.cashier_id = u.id 
                     ORDER BY b.created_at DESC 
                     LIMIT 5");
                
                if (mysqli_num_rows($recent_bills) > 0) {
                    while ($bill = mysqli_fetch_assoc($recent_bills)) {
                        echo "<div class='d-flex justify-content-between border-bottom py-2'>
                                <div>
                                    <strong>{$bill['bill_number']}</strong><br>
                                    <small class='text-muted'>{$bill['cashier_name']}</small>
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