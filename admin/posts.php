<?php
require_once __DIR__ . '/../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$message = '';
$message_type = 'info';

// Delete post
if (isset($_GET['del_id'])) {
    $del_id = (int)$_GET['del_id'];
    $stmt = $pdo->prepare("SELECT image FROM posts WHERE id = ?");
    $stmt->execute([$del_id]);
    $row = $stmt->fetch();
    if ($row && !empty($row['image'])) {
        $file = __DIR__ . '/../uploads/' . $row['image'];
        if (file_exists($file)) @unlink($file);
    }
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$del_id]);
    header("Location: posts.php");
    exit;
}

// Get posts with category name
$stmt = $pdo->query("SELECT p.*, c.name AS category_name FROM posts p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
$posts = $stmt->fetchAll();
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
      <h1 class="h2"><i class="bi bi-file-text"></i> Posts Management</h1>
      <a href="addpost.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add New Post</a>
    </div>

    <?php if ($message): ?>
      <div class="alert alert-<?php echo htmlspecialchars($message_type); ?> alert-dismissible fade show" role="alert">
        <?php echo htmlspecialchars($message); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead>
              <tr><th>ID</th><th>Title</th><th>Category</th><th>Status</th><th>Views</th><th>Created</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($posts as $post): ?>
              <tr>
                <td><?php echo htmlspecialchars($post['id']); ?></td>
                <td><?php echo htmlspecialchars($post['title']); ?></td>
                <td><?php echo htmlspecialchars($post['category_name'] ?? ''); ?></td>
                <td>
                  <?php if ($post['status'] === 'published'): ?>
                    <span class="badge bg-success">Published</span>
                  <?php else: ?>
                    <span class="badge bg-secondary">Draft</span>
                  <?php endif; ?>
                </td>
                <td><?php echo (int)$post['views']; ?></td>
                <td><?php echo date('M j, Y', strtotime($post['created_at'])); ?></td>
                <td>
                  <a href="editpost.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i> Edit</a>
                  <a href="posts.php?del_id=<?php echo $post['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this post?')"><i class="bi bi-trash"></i> Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</main>
<?php include 'includes/footer.php'; ?>