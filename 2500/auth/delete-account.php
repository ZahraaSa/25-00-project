<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (($_SESSION['role'] ?? '') !== 'user') {
    header('Location: ../index.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';

    if (!is_string($submittedToken) || !hash_equals($_SESSION['csrf_token'], $submittedToken)) {
        http_response_code(403);
        $error = 'Invalid request. Please refresh the page and try again.';
    } else {
        $userId = (int) $_SESSION['user_id'];

        try {
            $pdo->beginTransaction();

            $deleteBookings = $pdo->prepare('DELETE FROM bookings WHERE user_id = ?');
            $deleteBookings->execute([$userId]);

            $deleteUser = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'user'");
            $deleteUser->execute([$userId]);

            if ($deleteUser->rowCount() !== 1) {
                throw new RuntimeException('User account was not deleted.');
            }

            $pdo->commit();

            $_SESSION = [];

            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params['path'],
                    $params['domain'],
                    $params['secure'],
                    $params['httponly']
                );
            }

            session_destroy();

            header('Location: login.php?deleted=1');
            exit;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());
            $error = 'The account could not be deleted. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Account | 25:00</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body class="container">
    <main>
        <h1>Delete Account</h1>
        <p>Are you sure you want to permanently delete your account?</p>

        <?php if ($error !== ''): ?>
            <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="post" id="deleteAccountForm">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
            >
            <button type="submit">Delete Account</button>
        </form>

        <a href="../index.php">Cancel</a>
    </main>

    <script src="../assets/js/account.js" defer></script>
</body>
</html>
