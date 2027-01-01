<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM halls WHERE id = ?");
$stmt->execute([$id]);
$hall = $stmt->fetch();
if (!$hall) {
    exit('Hall not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $capacity = (int)($_POST['capacity'] ?? 0);
    $price = (float)($_POST['private_price'] ?? 0);
    $image = trim($_POST['image'] ?? '');

    if ($name === '' || $capacity < 1 || $price < 0) {
        $error = 'Please enter a name, valid capacity and price.';
    } else {
        $update = $pdo->prepare("UPDATE halls SET name = ?, description = ?, capacity = ?, private_price = ?, image = ? WHERE id = ?");
        $update->execute([$name, $description, $capacity, $price, $image, $id]);
        header('Location: halls.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>25:00 | Edit Hall</title><link rel="stylesheet" href="../assets/css/style.css">
<style>
.page{max-width:700px;padding:35px 0}.form-box{background:var(--color-card);padding:24px;border:1px solid var(--color-border);border-radius:12px}
label{display:block;margin:14px 0 6px}input,textarea{width:100%;padding:11px;background:var(--color-surface);color:var(--color-text);border:1px solid var(--color-border);border-radius:6px}
button,.back{display:inline-block;margin-top:18px;padding:10px 18px;background:var(--color-burgundy);color:white;border:0;border-radius:6px;cursor:pointer}.error{color:var(--color-danger)}
</style></head><body>
<main class="container page"><a class="back" href="halls.php">Back to Halls</a><h1 style="margin:22px 0">Edit Hall</h1>
<div class="form-box"><?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post">
<input type="hidden" name="id" value="<?= (int)$hall['id'] ?>">
<label>Hall Name</label><input name="name" value="<?= htmlspecialchars($hall['name']) ?>" required>
<label>Description</label><textarea name="description" rows="4"><?= htmlspecialchars($hall['description'] ?? '') ?></textarea>
<label>Capacity</label><input type="number" name="capacity" min="1" value="<?= (int)$hall['capacity'] ?>" required>
<label>Private Price</label><input type="number" name="private_price" min="0" step="0.01" value="<?= htmlspecialchars((string)$hall['private_price']) ?>" required>
<label>Image path (optional)</label><input name="image" value="<?= htmlspecialchars($hall['image'] ?? '') ?>">
<button type="submit">Update Hall</button>
</form></div></main></body></html>
