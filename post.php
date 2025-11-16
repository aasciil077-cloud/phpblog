<?php
require_once 'config/database.php';

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($post_id <= 0) {
    die("Post not found.");
}

$stmt = $pdo->prepare("SELECT p.*, c.name AS category_name FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ? AND p.status = 'published'");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    die("Post not found or not published.");
}

$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post_id]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $comment_text = trim($_POST['comment'] ?? '');

    if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $comment_text !== '') {
        $stmt = $pdo->prepare("INSERT INTO comments (post_id, name, email, comment, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->execute([$post_id, $name, $email, $comment_text]);
        header("Location: post.php?id={$post_id}&msg=comment_submitted");
        exit;
    } else {
        $error = "Please provide name, valid email and comment.";
    }
}

$comments_stmt = $pdo->prepare("SELECT name, comment, created_at FROM comments WHERE post_id = ? AND status = 'approved' ORDER BY created_at DESC");
$comments_stmt->execute([$post_id]);
$comments = $comments_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo htmlspecialchars($post['title']); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">My Blog</a>
    <a href="index.php" class="btn btn-outline-light btn-sm">Home</a>
  </div>
</nav>

<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <article>
        <h1><?php echo htmlspecialchars($post['title']); ?></h1>
        <div class="text-muted mb-3">
          Posted on: <?php echo date('F j, Y', strtotime($post['created_at'])); ?> | Views: <?php echo (int)$post['views']; ?>
        </div>

        <?php if (!empty($post['image'])): ?>
          <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" class="img-fluid mb-4 rounded" alt="">
        <?php endif; ?>

        <div class="mb-4">
          <?php echo nl2br(htmlspecialchars($post['content'])); ?>
        </div>
      </article>

      <div class="mt-5">
        <h3>Comments</h3>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'comment_submitted'): ?>
          <div class="alert alert-success">Your comment was submitted — it will appear after approval.</div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" class="mb-4">
          <div class="row">
            <div class="col-md-6 mb-2">
              <input type="text" name="name" class="form-control" placeholder="Your Name" required>
            </div>
            <div class="col-md-6 mb-2">
              <input type="email" name="email" class="form-control" placeholder="Your Email" required>
            </div>
          </div>
          <textarea name="comment" class="form-control mb-2" rows="4" placeholder="Your comment" required></textarea>
          <button class="btn btn-primary">Post Comment</button>
        </form>

        <?php if ($comments): ?>
          <?php foreach ($comments as $c): ?>
            <div class="border p-3 mb-2">
              <strong><?php echo htmlspecialchars($c['name']); ?></strong>
              <small class="text-muted"> - <?php echo htmlspecialchars($c['created_at']); ?></small>
              <p class="mb-0"><?php echo nl2br(htmlspecialchars($c['comment'])); ?></p>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-muted">No comments yet.</p>
        <?php endif; ?>

      </div>
    </div>
  </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
  <p class="mb-0">&copy; <?php echo date('Y'); ?> My Blog</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>