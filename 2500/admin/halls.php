<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';

$halls = $pdo->query("SELECT id, name, description, capacity, private_price, image, status FROM halls ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>25:00 | Manage Halls</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .top { padding:20px 0; background:var(--color-surface); border-bottom:1px solid var(--color-border); }
        .nav, .heading { display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; }
        .logo { color:var(--color-gold); font-size:26px; font-weight:bold; }
        .page { padding:35px 0 55px; }
        .btn { display:inline-block; background:var(--color-burgundy); color:white; padding:9px 16px; border-radius:6px; border:0; cursor:pointer; }
        .btn:hover { color:var(--color-gold); }
        .panel { margin-top:22px; padding:20px; background:var(--color-card); border:1px solid var(--color-border); border-radius:12px; overflow-x:auto; }
        table { width:100%; min-width:650px; border-collapse:collapse; }
        th,td { text-align:left; padding:13px 10px; border-bottom:1px solid var(--color-border); }
        th { color:var(--color-gold); }
        .actions { display:flex; gap:10px; align-items:center; }
        .delete { background:transparent; color:var(--color-danger); border:0; cursor:pointer; }
        .muted { color:var(--color-muted); }
    </style>
</head>
<body>
<header class="top"><div class="container nav">
    <a class="logo" href="dashboard.php">25:00</a>
    <nav class="nav"><a href="dashboard.php">Dashboard</a><a href="halls.php">Halls</a><a href="bookings.php">Bookings</a><a href="../index.php">Website</a><a href="../auth/logout.php">Logout</a></nav>
</div></header>
<main class="container page">
    <div class="heading"><div><h1>Manage Halls</h1><p class="muted">Add, edit or remove halls.</p></div><a class="btn" href="add-hall.php">+ Add Hall</a></div>
    <section class="panel">
        <?php if ($halls): ?>
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Capacity</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($halls as $hall): ?>
                <tr>
                    <td><?= (int)$hall['id'] ?></td>
                    <td><?= htmlspecialchars($hall['name']) ?></td>
                    <td><?= (int)$hall['capacity'] ?></td>
                    <td><?= htmlspecialchars((string)$hall['private_price']) ?></td>
                    <td><?= htmlspecialchars((string)$hall['status']) ?></td>
                    <td class="actions">
                        <a href="edit-hall.php?id=<?= (int)$hall['id'] ?>">Edit</a>
                        <form method="post" action="delete-hall.php" onsubmit="return confirm('Delete this hall?');">
                            <input type="hidden" name="id" value="<?= (int)$hall['id'] ?>">
                            <button class="delete" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?><p class="muted">No halls found.</p><?php endif; ?>
    </section>
</main>
</body>
</html>
