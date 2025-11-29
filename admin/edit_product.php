<?php
// File: admin/edit_product.php
// Edit Product Page

include '../config.php';
include '../includes/auth_admin.php';

if (!isset($_GET['id'])) {
    header("Location: manage_products.php");
    exit();
}

$product_id = mysqli_real_escape_string($conn, $_GET['id']);
$product = mysqli_query($conn, "SELECT * FROM products WHERE product_id = '$product_id'")->fetch_assoc();

if (!$product) {
    header("Location: manage_products.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
    $unit_price = mysqli_real_escape_string($conn, $_POST['unit_price']);
    $stock_quantity = mysqli_real_escape_string($conn, $_POST['stock_quantity']);
    $unit = mysqli_real_escape_string($conn, $_POST['unit']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $sql = "UPDATE products SET 
            product_name = '$product_name',
            category_id = '$category_id',
            unit_price = '$unit_price',
            stock_quantity = '$stock_quantity',
            unit = '$unit',
            status = '$status'
            WHERE product_id = '$product_id'";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = "Product updated successfully!";
        header("Location: manage_products.php");
        exit();
    } else {
        $error = "Error updating product: " . mysqli_error($conn);
    }
}

// Fetch categories for dropdown
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name");

$page_title = "Edit Product";
include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Edit Product</h4>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="product_name" class="form-label">Product Name *</label>
                            <input type="text" class="form-control" id="product_name" name="product_name" 
                                   value="<?php echo $product['product_name']; ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label">Category *</label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">Select Category</option>
                                <?php 
                                mysqli_data_seek($categories, 0);
                                while ($category = mysqli_fetch_assoc($categories)): 
                                ?>
                                    <option value="<?php echo $category['category_id']; ?>" 
                                        <?php echo $category['category_id'] == $product['category_id'] ? 'selected' : ''; ?>>
                                        <?php echo $category['category_name']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="unit_price" class="form-label">Unit Price (₹) *</label>
                            <input type="number" step="0.01" class="form-control" id="unit_price" name="unit_price" 
                                   value="<?php echo $product['unit_price']; ?>" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="stock_quantity" class="form-label">Stock Quantity *</label>
                            <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" 
                                   value="<?php echo $product['stock_quantity']; ?>" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="unit" class="form-label">Unit *</label>
                            <select class="form-select" id="unit" name="unit" required>
                                <option value="kg" <?php echo $product['unit'] == 'kg' ? 'selected' : ''; ?>>kg</option>
                                <option value="gram" <?php echo $product['unit'] == 'gram' ? 'selected' : ''; ?>>gram</option>
                                <option value="piece" <?php echo $product['unit'] == 'piece' ? 'selected' : ''; ?>>piece</option>
                                <option value="packet" <?php echo $product['unit'] == 'packet' ? 'selected' : ''; ?>>packet</option>
                                <option value="bottle" <?php echo $product['unit'] == 'bottle' ? 'selected' : ''; ?>>bottle</option>
                                <option value="can" <?php echo $product['unit'] == 'can' ? 'selected' : ''; ?>>can</option>
                                <option value="dozen" <?php echo $product['unit'] == 'dozen' ? 'selected' : ''; ?>>dozen</option>
                                <option value="liter" <?php echo $product['unit'] == 'liter' ? 'selected' : ''; ?>>liter</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="active" <?php echo $product['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $product['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="manage_products.php" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-success">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>