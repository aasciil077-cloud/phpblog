<?php
require_once __DIR__ . '/../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$message = '';
$message_type = 'info';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE comments SET status = 'approved' WHERE id = ?");
        $stmt->execute([$id]);
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE comments SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$id]);
    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
        $stmt->execute([$id]);
    }
    header("Location: comments.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM comments ORDER BY created_at DESC");
$comments = $stmt->fetchAll();

$total_comments = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM comments WHERE status='pending'")->fetchColumn();
$approved = $pdo->query("SELECT COUNT(*) FROM comments WHERE status='approved'")->fetchColumn();
$rejected = $pdo->query("SELECT COUNT(*) FROM comments WHERE status='rejected'")->fetchColumn();
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
      <h1 class="h2"><i class="bi bi-chat-dots"></i> Comments Management</h1>
    </div>

    <div class="row mb-4">
      <div class="col-md-3"><div class="card text-white bg-primary"><div class="card-body"><h4><?php echo $total_comments; ?></h4><p class="mb-0">Total Comments</p></div></div></div>
      <div class="col-md-3"><div class="card text-white bg-warning"><div class="card-body"><h4><?php echo $pending; ?></h4><p class="mb-0">Pending</p></div></div></div>
      <div class="col-md-3"><div class="card text-white bg-success"><div class="card-body"><h4><?php echo $approved; ?></h4><p class="mb-0">Approved</p></div></div></div>
      <div class="col-md-3"><div class="card text-white bg-danger"><div class="card-body"><h4><?php echo $rejected; ?></h4><p class="mb-0">Rejected</p></div></div></div>
    </div>

    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead><tr><th>ID</th><th>Name</th><th>Comment</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($comments as $c): ?>
              <tr>
                <td><?php echo $c['id']; ?></td>
                <td><?php echo htmlspecialchars($c['name']); ?></td>
                <td><?php echo htmlspecialchars($c['comment']); ?></td>
                <td>
                  <?php if ($c['status'] === 'approved'): ?><span class="badge bg-success">Approved</span>
                  <?php elseif ($c['status'] === 'pending'): ?><span class="badge bg-warning">Pending</span>
                  <?php else: ?><span class="badge bg-danger">Rejected</span>
                  <?php endif; ?>
                </td>
                <td><?php echo date('M j, Y', strtotime($c['created_at'])); ?></td>
                <td>
                  <?php if ($c['status'] !== 'approved'): ?>
                    <a href="comments.php?action=approve&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-success">Approve</a>
                  <?php endif; ?>
                  <?php if ($c['status'] !== 'rejected'): ?>
                    <a href="comments.php?action=reject&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-warning">Reject</a>
                  <?php endif; ?>
                  <a href="comments.php?action=delete&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this comment?')">Delete</a>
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