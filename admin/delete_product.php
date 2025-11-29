<?php
// File: admin/delete_product.php
// Product Deletion Script

include '../config.php';
include '../includes/auth_admin.php';

if (!isset($_GET['id'])) {
    header("Location: manage_products.php");
    exit();
}

$product_id = mysqli_real_escape_string($conn, $_GET['id']);

// Check if product exists
$product = mysqli_query($conn, "SELECT * FROM products WHERE product_id = '$product_id'");
if (mysqli_num_rows($product) == 0) {
    $_SESSION['error'] = "Product not found!";
    header("Location: manage_products.php");
    exit();
}

// Check if product is used in any bills
$check_bills = mysqli_query($conn, "SELECT COUNT(*) as count FROM bill_items WHERE product_id = '$product_id'");
$bill_count = $check_bills->fetch_assoc()['count'];

if ($bill_count > 0) {
    $_SESSION['error'] = "Cannot delete product. It is used in $bill_count bill(s). You can deactivate it instead.";
    header("Location: manage_products.php");
    exit();
}

// Delete the product
$delete_sql = "DELETE FROM products WHERE product_id = '$product_id'";
if (mysqli_query($conn, $delete_sql)) {
    $_SESSION['message'] = "Product deleted successfully!";
} else {
    $_SESSION['error'] = "Error deleting product: " . mysqli_error($conn);
}

header("Location: manage_products.php");
exit();
?>