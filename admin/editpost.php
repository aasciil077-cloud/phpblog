<?php
require_once __DIR__ . '/../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: posts.php");
    exit;
}

$message = '';
$message_type = 'info';

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) {
    header("Location: posts.php");
    exit;
}

$cats = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $status = in_array($_POST['status'] ?? 'draft', ['draft','published']) ? $_POST['status'] : 'draft';

    if ($title === '' || $content === '' || $category_id <= 0) {
        $message = "Please fill required fields.";
        $message_type = "danger";
    } else {
        $image = $post['image'];
        if (!empty($_FILES['image']['name'])) {
            $uploadsDir = __DIR__ . '/../uploads/';
            if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);

            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (in_array(strtolower($ext), $allowed)) {
                $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', basename($_FILES['image']['name']));
                $target = $uploadsDir . $fileName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    if (!empty($image)) {
                        $old = $uploadsDir . $image;
                        if (file_exists($old)) @unlink($old);
                    }
                    $image = $fileName;
                }
            } else {
                $message = "Invalid image extension.";
                $message_type = "warning";
            }
        }

        if ($message === '') {
            $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, image = ?, category_id = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            $stmt->execute([$title, $content, $image, $category_id, $status, $id]);
            header("Location: posts.php");
            exit;
        }
    }
}
?>