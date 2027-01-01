<?php
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$usersCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$hallsCount = $pdo->query("SELECT COUNT(*) FROM halls")->fetchColumn();
$bookingsCount = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$pendingCount = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn();

$sql = "SELECT bookings.id, users.name AS user_name, halls.name AS hall_name,
               bookings.event_date, bookings.start_time, bookings.status
        FROM bookings
        INNER JOIN users ON bookings.user_id = users.id
        INNER JOIN halls ON bookings.hall_id = halls.id
        ORDER BY bookings.created_at DESC
        LIMIT 5";
$recentBookings = $pdo->query($sql)->fetchAll();

$pageTitle = 'Admin Dashboard';
$activePage = 'dashboard';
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
    <section class="page-heading">
        <div>
            <h1>Dashboard</h1>
            <p class="admin-muted">Welcome back, <?= htmlspecialchars($_SESSION['name'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?>.</p>
        </div>
    </section>

    <section class="admin-stats">
        <article class="admin-card admin-stat">
            <p>Total Users</p>
            <strong><?= (int) $usersCount ?></strong>
        </article>
        <article class="admin-card admin-stat">
            <p>Total Halls</p>
            <strong><?= (int) $hallsCount ?></strong>
        </article>
        <article class="admin-card admin-stat">
            <p>Total Bookings</p>
            <strong><?= (int) $bookingsCount ?></strong>
        </article>
        <article class="admin-card admin-stat">
            <p>Pending Bookings</p>
            <strong><?= (int) $pendingCount ?></strong>
        </article>
    </section>

    <section class="admin-card">
        <h2>Recent Bookings</h2>
        <?php if ($recentBookings): ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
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
                                <td>
                                    <span class="admin-status <?= htmlspecialchars($booking['status'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars(ucfirst($booking['status']), ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="admin-empty">There are no bookings yet.</p>
        <?php endif; ?>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
