<?php
session_start();

// Only admins can open this page.
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

// Get simple dashboard statistics.
$usersCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$hallsCount = $pdo->query("SELECT COUNT(*) FROM halls")->fetchColumn();
$bookingsCount = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$pendingCount = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn();

// Get the latest five bookings.
$sql = "SELECT bookings.id, users.name AS user_name, halls.name AS hall_name,
               bookings.event_date, bookings.start_time, bookings.status
        FROM bookings
        INNER JOIN users ON bookings.user_id = users.id
        INNER JOIN halls ON bookings.hall_id = halls.id
        ORDER BY bookings.created_at DESC
        LIMIT 5";
$recentBookings = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>25:00 | Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { margin: 0; background: var(--color-bg); color: var(--color-text); }
        .admin-layout { display: flex; min-height: 100vh; }
        .sidebar {
            width: 220px; padding: 28px 20px; background: var(--color-surface);
            border-right: 1px solid var(--color-border);
        }
        .brand { color: var(--color-gold); font-size: 26px; font-weight: bold; margin-bottom: 35px; }
        .sidebar a {
            display: block; padding: 12px; margin-bottom: 8px; border-radius: 8px;
            color: var(--color-text);
        }
        .sidebar a:hover, .sidebar a.active { background: var(--color-burgundy); }
        .main { flex: 1; padding: 35px; min-width: 0; }
        .top { display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap; }
        h1, h2 { margin-top: 0; }
        .muted { color: var(--color-muted); }
        .logout { color: var(--color-gold); border: 1px solid var(--color-gold); padding: 9px 16px; border-radius: 6px; }
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin: 30px 0; }
        .stat, .table-box { background: var(--color-card); border: 1px solid var(--color-border); border-radius: 12px; padding: 20px; }
        .stat p { color: var(--color-muted); margin: 0 0 8px; }
        .stat strong { font-size: 30px; color: var(--color-gold); }
        .table-box { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 600px; }
        th, td { padding: 13px; text-align: left; border-bottom: 1px solid var(--color-border); }
        th { color: var(--color-gold); }
        .status { color: var(--color-warning); }
        @media (max-width: 850px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
            .sidebar { width: 170px; }
        }
        @media (max-width: 600px) {
            .admin-layout { display: block; }
            .sidebar { width: auto; padding: 15px; }
            .brand { margin-bottom: 12px; }
            .sidebar a { display: inline-block; margin: 3px; }
            .main { padding: 20px 14px; }
            .stats { grid-template-columns: 1fr 1fr; gap: 10px; }
            .stat { padding: 14px; }
        }
    </style>
</head>
<body>
<div class="admin-layout">
    <aside class="sidebar">
        <div class="brand">25:00</div>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="../index.php">View Website</a>
        <a href="../logout.php">Logout</a>
    </aside>

    <main class="main">
        <div class="top">
            <div>
                <h1>Dashboard</h1>
                <p class="muted">Welcome, <?= htmlspecialchars($_SESSION['name'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?></p>
            </div>
            <a class="logout" href="../logout.php">Logout</a>
        </div>

        <section class="stats">
            <div class="stat"><p>Total Users</p><strong><?= (int) $usersCount ?></strong></div>
            <div class="stat"><p>Total Halls</p><strong><?= (int) $hallsCount ?></strong></div>
            <div class="stat"><p>Total Bookings</p><strong><?= (int) $bookingsCount ?></strong></div>
            <div class="stat"><p>Pending Bookings</p><strong><?= (int) $pendingCount ?></strong></div>
        </section>

        <section class="table-box">
            <h2>Recent Bookings</h2>
            <?php if (count($recentBookings) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Hall</th>
                            <th>Date</th>
                            <th>Start Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recentBookings as $booking): ?>
                        <tr>
                            <td><?= (int) $booking['id'] ?></td>
                            <td><?= htmlspecialchars($booking['user_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($booking['hall_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($booking['event_date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($booking['start_time'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="status"><?= htmlspecialchars($booking['status'], ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="muted">No bookings yet.</p>
            <?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>
