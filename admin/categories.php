<?php
require_once __DIR__ . '/../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$message = '';
$message_type = 'info';

// Handle Add Category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        $message = "Name is required!";
        $message_type = "danger";
    } else {
        // Check uniqueness
        $check = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE name = ?");
        $check->execute([$name]);
        if ($check->fetchColumn() > 0) {
            $message = "This name already exists.";
            $message_type = "warning";
        } else {
            $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
            $stmt->execute([$name, $description]);
            $message = "Category added successfully!";
            $message_type = "success";
            header("Location: categories.php");
            exit;
        }
    }
}

// Handle Update Category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_category']) && isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        $message = "Name is required!";
        $message_type = "danger";
    } else {
        // ensure no duplicate name (except this id)
        $check = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE name = ? AND id <> ?");
        $check->execute([$name, $edit_id]);
        if ($check->fetchColumn() > 0) {
            $message = "This name is used by another category.";
            $message_type = "warning";
        } else {
            $stmt = $pdo->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
            $stmt->execute([$name, $description, $edit_id]);
            $message = "Category updated successfully!";
            $message_type = "success";
            header("Location: categories.php");
            exit;
        }
    }
}

// Handle Delete
if (isset($_GET['del_id'])) {
    $del_id = (int)$_GET['del_id'];
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$del_id]);
    $message = "Category deleted.";
    $message_type = "success";
    header("Location: categories.php");
    exit;
}

// Fetch categories for display
$stmt = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC");
$categories = $stmt->fetchAll();
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
      <h1 class="h2"><i class="bi bi-tags"></i> Categories Management</h1>
    </div>

    <?php if ($message): ?>
      <div class="alert alert-<?php echo htmlspecialchars($message_type); ?> alert-dismissible fade show" role="alert">
        <?php echo htmlspecialchars($message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="card mb-4">
      <div class="card-header"><h5 class="card-title mb-0">Add New Category</h5></div>
      <div class="card-body">
        <form method="POST" class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Category Name *</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Description</label>
            <input type="text" name="description" class="form-control">
          </div>
          <div class="col-md-2">
            <label class="form-label">&nbsp;</label>
            <button type="submit" name="add_category" class="btn btn-primary w-100">
              <i class="bi bi-plus-circle"></i> Add
            </button>
          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h5 class="card-title mb-0">All Categories</h5></div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr><th>ID</th><th>Name</th><th>Description</th><th>Created At</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php foreach ($categories as $cat): ?>
                <tr>
                  <td><?php echo htmlspecialchars($cat['id']); ?></td>
                  <td><?php echo htmlspecialchars($cat['name']); ?></td>
                  <td><?php echo htmlspecialchars($cat['description']); ?></td>
                  <td><?php echo htmlspecialchars($cat['created_at']); ?></td>
                  <td>
                    <a href="categories.php?edit_id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i> Edit</a>
                    <a href="categories.php?del_id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?');"><i class="bi bi-trash"></i> Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <?php
    if (isset($_GET['edit_id'])):
      $edit_id = (int)$_GET['edit_id'];
      $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
      $stmt->execute([$edit_id]);
      $category = $stmt->fetch();
      if ($category):
    ?>
      <div class="card mt-4">
        <div class="card-header"><h5 class="card-title mb-0">Edit Category</h5></div>
        <div class="card-body">
          <form method="POST" class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Category Name *</label>
              <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($category['name']); ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Description</label>
              <input type="text" name="description" class="form-control" value="<?php echo htmlspecialchars($category['description']); ?>">
            </div>
            <div class="col-md-2">
              <label class="form-label">&nbsp;</label>
              <button type="submit" name="update_category" class="btn btn-warning w-100"><i class="bi bi-pencil-square"></i> Update</button>
            </div>
          </form>
        </div>
      </div>
    <?php
      endif;
    endif;
    ?>

  </div>
</main>
<?php include 'includes/footer.php'; ?>