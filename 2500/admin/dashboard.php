<?php
session_start();

// Protect the admin page.
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

// Dashboard numbers.
$usersCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$hallsCount = $pdo->query("SELECT COUNT(*) FROM halls")->fetchColumn();
$bookingsCount = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$pendingCount = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn();

// Latest bookings.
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { min-height: 100vh; }
        .admin-header {
            background: var(--color-surface);
            border-bottom: 1px solid var(--color-border);
            padding: 16px 0;
        }
        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }
        .logo {
            color: var(--color-gold);
            font: 700 28px 'Playfair Display', serif;
        }
        .header-links { display: flex; align-items: center; gap: 18px; }
        .header-links a:hover { color: var(--color-gold); }
        .page { padding-top: 35px; padding-bottom: 50px; }
        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }
        .welcome h1 { font: 700 32px 'Playfair Display', serif; }
        .muted { color: var(--color-muted); }
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 30px;
        }
        .stat, .panel {
            background: var(--color-card);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            padding: 22px;
        }
        .stat p { color: var(--color-muted); margin-bottom: 8px; }
        .stat strong { color: var(--color-gold); font-size: 30px; }
        .panel h2 { font-size: 21px; margin-bottom: 18px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; min-width: 650px; border-collapse: collapse; }
        th, td {
            padding: 13px 10px;
            text-align: left;
            border-bottom: 1px solid var(--color-border);
        }
        th { color: var(--color-gold); font-weight: 600; }
        td { color: var(--color-text); }
        .status {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            background: rgba(217,164,65,.12);
            color: var(--color-warning);
            font-size: 13px;
        }
        .status.confirmed { background: rgba(76,175,128,.12); color: var(--color-success); }
        .status.rejected, .status.cancelled { background: rgba(212,91,101,.12); color: var(--color-danger); }
        .empty { color: var(--color-muted); padding: 10px 0; }
        .admin-footer {
            padding: 18px 0;
            text-align: center;
            color: var(--color-muted);
            border-top: 1px solid var(--color-border);
            background: var(--color-surface);
            font-size: 13px;
        }
        @media (max-width: 850px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 560px) {
            .header-content { align-items: flex-start; flex-direction: column; }
            .header-links { flex-wrap: wrap; gap: 12px; }
            .page { padding-top: 24px; }
            .stats { gap: 10px; }
            .stat { padding: 15px; }
            .stat strong { font-size: 25px; }
            .welcome h1 { font-size: 27px; }
        }
    </style>
</head>
<body>

<header class="admin-header">
    <div class="container header-content">
        <a href="dashboard.php" class="logo">25:00</a>
        <nav class="header-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="halls.php">Halls</a>
            <a href="bookings.php">Bookings</a>
            <a href="../index.php">View Website</a>
            <a href="../auth/logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="container page">
    <section class="welcome">
        <div>
            <h1>Dashboard</h1>
            <p class="muted">Welcome back, <?= htmlspecialchars($_SESSION['name'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?>.</p>
        </div>
    </section>

    <section class="stats">
        <div class="stat">
            <p>Total Users</p>
            <strong><?= (int) $usersCount ?></strong>
        </div>
        <div class="stat">
            <p>Total Halls</p>
            <strong><?= (int) $hallsCount ?></strong>
        </div>
        <div class="stat">
            <p>Total Bookings</p>
            <strong><?= (int) $bookingsCount ?></strong>
        </div>
        <div class="stat">
            <p>Pending Bookings</p>
            <strong><?= (int) $pendingCount ?></strong>
        </div>
    </section>

    <section class="panel">
        <h2>Recent Bookings</h2>

        <?php if ($recentBookings): ?>
            <div class="table-wrap">
                <table>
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
                                    <span class="status <?= htmlspecialchars($booking['status'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars(ucfirst($booking['status']), ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="empty">There are no bookings yet.</p>
        <?php endif; ?>
    </section>
</main>

<footer class="admin-footer">
    &copy; 2027 25:00 Admin Dashboard
</footer>

</body>
</html>
