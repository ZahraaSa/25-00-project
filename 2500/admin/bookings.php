<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';

$allowed = ['pending', 'confirmed', 'rejected', 'cancelled'];
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if ($id > 0 && in_array($status, $allowed, true)) {
        $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        $message = 'Booking status updated.';
    }
}

$sql = "SELECT bookings.id, users.name AS user_name, halls.name AS hall_name,
               bookings.event_date, bookings.start_time, bookings.end_time, bookings.status
        FROM bookings
        INNER JOIN users ON bookings.user_id = users.id
        INNER JOIN halls ON bookings.hall_id = halls.id
        ORDER BY bookings.created_at DESC";
$bookings = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>25:00 | Bookings</title><link rel="stylesheet" href="../assets/css/style.css">
<style>
.top{padding:18px 0;background:var(--color-surface);border-bottom:1px solid var(--color-border)}.nav{display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap}.logo{color:var(--color-gold);font-size:26px;font-weight:bold}
.page{padding:35px 0}.panel{margin-top:20px;padding:20px;background:var(--color-card);border:1px solid var(--color-border);border-radius:12px;overflow-x:auto}
table{width:100%;min-width:780px;border-collapse:collapse}th,td{text-align:left;padding:12px 9px;border-bottom:1px solid var(--color-border)}th{color:var(--color-gold)}
select,button{padding:7px;background:var(--color-surface);color:var(--color-text);border:1px solid var(--color-border);border-radius:5px}button{background:var(--color-burgundy);cursor:pointer}.message{color:var(--color-success)}
</style></head><body>
<header class="top"><div class="container nav"><a class="logo" href="dashboard.php">25:00</a><nav class="nav"><a href="dashboard.php">Dashboard</a><a href="halls.php">Halls</a><a href="bookings.php">Bookings</a><a href="../index.php">Website</a><a href="../auth/logout.php">Logout</a></nav></div></header>
<main class="container page"><h1>Manage Bookings</h1><p>View bookings and update their status.</p>
<?php if ($message): ?><p class="message"><?= htmlspecialchars($message) ?></p><?php endif; ?>
<section class="panel"><?php if ($bookings): ?><table><thead><tr><th>ID</th><th>Customer</th><th>Hall</th><th>Date</th><th>Time</th><th>Status</th><th>Update</th></tr></thead><tbody>
<?php foreach ($bookings as $booking): ?><tr>
<td><?= (int)$booking['id'] ?></td><td><?= htmlspecialchars($booking['user_name']) ?></td><td><?= htmlspecialchars($booking['hall_name']) ?></td>
<td><?= htmlspecialchars($booking['event_date']) ?></td><td><?= htmlspecialchars($booking['start_time'] . ' - ' . $booking['end_time']) ?></td>
<td><?= htmlspecialchars(ucfirst($booking['status'])) ?></td><td><form method="post"><input type="hidden" name="id" value="<?= (int)$booking['id'] ?>"><select name="status"><?php foreach ($allowed as $status): ?><option value="<?= $status ?>" <?= $booking['status'] === $status ? 'selected' : '' ?>><?= ucfirst($status) ?></option><?php endforeach; ?></select> <button type="submit">Save</button></form></td>
</tr><?php endforeach; ?></tbody></table><?php else: ?><p>No bookings found.</p><?php endif; ?></section>
</main></body></html>
