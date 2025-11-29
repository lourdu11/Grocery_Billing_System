<?php
// File: admin/manage_categories.php
// Manage Categories Page

include '../config.php';
include '../includes/auth_admin.php';

// Handle category deletion
if (isset($_GET['delete_id'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    
    // Check if category has products
    $check_products = mysqli_query($conn, "SELECT COUNT(*) as count FROM products WHERE category_id = '$delete_id'");
    $product_count = $check_products->fetch_assoc()['count'];
    
    if ($product_count > 0) {
        $_SESSION['error'] = "Cannot delete category. There are products associated with this category.";
    } else {
        mysqli_query($conn, "DELETE FROM categories WHERE category_id = '$delete_id'");
        $_SESSION['message'] = "Category deleted successfully!";
    }
    header("Location: manage_categories.php");
    exit();
}

$page_title = "Manage Categories";
include '../includes/header.php';

// Fetch all categories
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Categories</h2>
    <a href="add_category.php" class="btn btn-success">Add New Category</a>
</div>

<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-success"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($category = mysqli_fetch_assoc($categories)): ?>
                    <tr>
                        <td><?php echo $category['category_id']; ?></td>
                        <td><?php echo $category['category_name']; ?></td>
                        <td><?php echo $category['description'] ?: 'No description'; ?></td>
                        <td><?php echo date('M j, Y', strtotime($category['created_at'])); ?></td>
                        <td>
                            <a href="edit_category.php?id=<?php echo $category['category_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="?delete_id=<?php echo $category['category_id']; ?>" class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this category?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>