<?php
// File: admin/edit_category.php
// Edit Category Page

include '../config.php';
include '../includes/auth_admin.php';

if (!isset($_GET['id'])) {
    header("Location: manage_categories.php");
    exit();
}

$category_id = mysqli_real_escape_string($conn, $_GET['id']);
$category = mysqli_query($conn, "SELECT * FROM categories WHERE category_id = '$category_id'")->fetch_assoc();

if (!$category) {
    header("Location: manage_categories.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $sql = "UPDATE categories SET 
            category_name = '$category_name',
            description = '$description'
            WHERE category_id = '$category_id'";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = "Category updated successfully!";
        header("Location: manage_categories.php");
        exit();
    } else {
        $error = "Error updating category: " . mysqli_error($conn);
    }
}

$page_title = "Edit Category";
include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Edit Category</h4>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="category_name" class="form-label">Category Name *</label>
                        <input type="text" class="form-control" id="category_name" name="category_name" 
                               value="<?php echo $category['category_name']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?php echo $category['description']; ?></textarea>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="manage_categories.php" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-success">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>