<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';

$error = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['content'] ?? '');
    $image = trim($_POST['image'] ?? '');

    if ($title === '' || $description === '' || $image === '') {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($image, FILTER_VALIDATE_URL)) {
        $error = 'Please enter a valid image URL.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO news (title, content, image) VALUES (?, ?, ?)");
        $stmt->execute([$title, $description, $image]);
        $message = 'News added successfully.';
    }
}

$newsItems = $pdo->query("SELECT id, title, content, image, created_at FROM news ORDER BY created_at DESC")->fetchAll();

$pageTitle = 'Manage News';
$activePage = 'news';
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
            <h1>Manage News</h1>
            <p class="admin-muted">Add news to display on the main website.</p>
        </div>
    </div>

    <?php if ($message): ?><p class="admin-message-success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <?php if ($error): ?><p class="admin-message-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>

    <section class="admin-card admin-form-card" style="margin-bottom:24px;">
        <h2>Add News</h2>
        <form method="post" class="admin-form">
            <label for="title">News Title</label>
            <input id="title" name="title" type="text" required>

            <label for="content">Description</label>
            <textarea id="content" name="content" rows="4" required></textarea>

            <label for="image">Image URL</label>
            <input id="image" name="image" type="url" placeholder="https://example.com/image.jpg" required>

            <div class="form-actions">
                <button type="submit">Add News</button>
            </div>
        </form>
    </section>

    <section class="admin-card">
        <h2>Published News</h2>
        <?php if ($newsItems): ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>ID</th><th>Title</th><th>Description</th><th>Image URL</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php foreach ($newsItems as $item): ?>
                        <tr>
                            <td><?= (int) $item['id'] ?></td>
                            <td><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($item['content'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><a href="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">View image</a></td>
                            <td><?= htmlspecialchars($item['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="admin-empty">No news added yet.</p>
        <?php endif; ?>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
