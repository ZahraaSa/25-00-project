<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';

$error = '';
$name = '';
$description = '';
$capacity = '';
$price = '';
$image = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $capacity = (int) ($_POST['capacity'] ?? 0);
    $price = (float) ($_POST['private_price'] ?? 0);
    $image = trim($_POST['image'] ?? '');

    if ($name === '' || $capacity < 1 || $price < 0) {
        $error = 'Please enter a name, valid capacity and price.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO halls (name, description, capacity, private_price, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $capacity, $price, $image]);
        header('Location: halls.php');
        exit;
    }
}

$pageTitle = 'Add Hall';
$siteBase = '../';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php require __DIR__ . '/../includes/admin-head.php'; ?>
</head>
<body>
<?php require __DIR__ . '/../includes/admin-header.php'; ?>

<main class="container admin-page">
    <div class="page-heading">
        <div>
            <h1>Add Hall</h1>
            <p class="admin-muted">Enter the details for the new hall.</p>
        </div>
    </div>

    <section class="admin-card admin-form-card">
        <?php if ($error): ?>
            <p class="admin-message-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="post" class="admin-form">
            <label for="name">Hall Name</label>
            <input id="name" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>

            <label for="capacity">Capacity</label>
            <input id="capacity" type="number" name="capacity" min="1" value="<?= htmlspecialchars((string) $capacity, ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="private_price">Private Price</label>
            <input id="private_price" type="number" name="private_price" min="0" step="0.01" value="<?= htmlspecialchars((string) $price, ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="image">Image path (optional)</label>
            <input id="image" name="image" value="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>" placeholder="assets/images/hall.jpg">

            <div class="form-actions">
                <button type="submit">Save Hall</button>
                <a class="back-link" href="halls.php">Back to Halls</a>
            </div>
        </form>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
