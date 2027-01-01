<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';

$halls = $pdo->query("SELECT id, name, description, capacity, private_price, image, status FROM halls ORDER BY id DESC")->fetchAll();

$pageTitle = 'Manage Halls';
$activePage = 'halls';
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
            <h1>Manage Halls</h1>
            <p class="admin-muted">Add, edit or remove halls.</p>
        </div>
        <a class="admin-button" href="add-hall.php">+ Add Hall</a>
    </div>

    <section class="admin-card">
        <?php if ($halls): ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Capacity</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($halls as $hall): ?>
                            <tr>
                                <td><?= (int) $hall['id'] ?></td>
                                <td><?= htmlspecialchars($hall['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= (int) $hall['capacity'] ?></td>
                                <td><?= htmlspecialchars((string) $hall['private_price'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $hall['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <div class="admin-actions">
                                        <a href="edit-hall.php?id=<?= (int) $hall['id'] ?>">Edit</a>
                                        <form method="post" action="delete-hall.php" class="delete-hall-form">
                                            <input type="hidden" name="id" value="<?= (int) $hall['id'] ?>">
                                            <button class="admin-button-danger" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="admin-empty">No halls found.</p>
        <?php endif; ?>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
<script src="../assets/js/admin.js" defer></script>
</body>
</html>
