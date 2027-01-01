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
    $id = (int) ($_POST['id'] ?? 0);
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

$pageTitle = 'Manage Bookings';
$activePage = 'bookings';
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
            <h1>Manage Bookings</h1>
            <p class="admin-muted">View bookings and update their status.</p>
        </div>
    </div>

    <?php if ($message): ?>
        <p class="admin-message-success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <section class="admin-card">
        <?php if ($bookings): ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Hall</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?= (int) $booking['id'] ?></td>
                                <td><?= htmlspecialchars($booking['user_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($booking['hall_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($booking['event_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($booking['start_time'] . ' - ' . $booking['end_time'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <span class="admin-status <?= htmlspecialchars($booking['status'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars(ucfirst($booking['status']), ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="post" class="admin-actions">
                                        <input type="hidden" name="id" value="<?= (int) $booking['id'] ?>">
                                        <select name="status" aria-label="Booking status">
                                            <?php foreach ($allowed as $status): ?>
                                                <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= $booking['status'] === $status ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars(ucfirst($status), ENT_QUOTES, 'UTF-8') ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button class="admin-button" type="submit">Save</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="admin-empty">No bookings found.</p>
        <?php endif; ?>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
