<?php
// File: includes/header.php
// Common header with navbar
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Grocery Store Billing System'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="#">
                <strong>Grocery Store Billing System</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="../admin/admin_dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../admin/manage_products.php">Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../admin/manage_categories.php">Categories</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../admin/manage_users.php">Users</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../admin/sales_report.php">Sales Report</a>
                        </li>
                    <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'cashier'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="../cashier/cashier_dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../cashier/new_bill.php">New Bill</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../cashier/view_bills.php">View Bills</a>
                        </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['name'])): ?>
                        <li class="nav-item">
                            <span class="nav-link">Welcome, <?php echo $_SESSION['name']; ?> (<?php echo $_SESSION['role']; ?>)</span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../logout.php">Logout</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">