<?php
// File: admin/manage_products.php
// Manage Products Page

include '../config.php';
include '../includes/auth_admin.php';

// Handle product deletion
if (isset($_GET['delete_id'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM products WHERE product_id = '$delete_id'");
    $_SESSION['message'] = "Product deleted successfully!";
    header("Location: manage_products.php");
    exit();
}

// Handle status toggle
if (isset($_GET['toggle_status'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['toggle_status']);
    $product = mysqli_query($conn, "SELECT status FROM products WHERE product_id = '$product_id'")->fetch_assoc();
    $new_status = $product['status'] == 'active' ? 'inactive' : 'active';
    mysqli_query($conn, "UPDATE products SET status = '$new_status' WHERE product_id = '$product_id'");
    $_SESSION['message'] = "Product status updated!";
    header("Location: manage_products.php");
    exit();
}

$page_title = "Manage Products";
include '../includes/header.php';

// Fetch all products with category names
$products = mysqli_query($conn, 
    "SELECT p.*, c.category_name 
     FROM products p 
     LEFT JOIN categories c ON p.category_id = c.category_id 
     ORDER BY p.product_id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Products</h2>
    <a href="add_product.php" class="btn btn-success">Add New Product</a>
</div>

<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-success"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Unit Price</th>
                        <th>Stock</th>
                        <th>Unit</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($product = mysqli_fetch_assoc($products)): ?>
                    <tr>
                        <td><?php echo $product['product_id']; ?></td>
                        <td><?php echo $product['product_name']; ?></td>
                        <td><?php echo $product['category_name']; ?></td>
                        <td>₹<?php echo number_format($product['unit_price'], 2); ?></td>
                        <td><?php echo $product['stock_quantity']; ?></td>
                        <td><?php echo $product['unit']; ?></td>
                        <td>
                            <span class="badge bg-<?php echo $product['status'] == 'active' ? 'success' : 'danger'; ?>">
                                <?php echo ucfirst($product['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="edit_product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="?toggle_status=<?php echo $product['product_id']; ?>" class="btn btn-sm btn-warning">
                                <?php echo $product['status'] == 'active' ? 'Deactivate' : 'Activate'; ?>
                            </a>
                            <a href="?delete_id=<?php echo $product['product_id']; ?>" class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>