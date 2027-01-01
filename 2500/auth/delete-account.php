<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../config/database.php';

// Create a CSRF token for the confirmation form.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errorMessage = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userId = $_SESSION['user_id'];
    $submittedToken = $_POST['csrf_token'] ?? '';

    // Reject requests that did not come from this session's form.
    if (!is_string($submittedToken) ||
        !hash_equals($_SESSION['csrf_token'], $submittedToken)) {
        http_response_code(403);
        $errorMessage = 'Invalid request. Please refresh the page and try again.';
    } else {
        try {
            $pdo->beginTransaction();

            // Delete the user's bookings before deleting the account.
            $stmt = $pdo->prepare("DELETE FROM bookings WHERE user_id = ?");
            $stmt->execute([$userId]);

            // Only regular user accounts can be deleted from this page.
            $stmt = $pdo->prepare(
                "DELETE FROM users WHERE id = ? AND role = 'user'"
            );
            $stmt->execute([$userId]);

            if ($stmt->rowCount() !== 1) {
                $pdo->rollBack();
                $errorMessage = 'Account could not be deleted.';
            } else {
                $pdo->commit();

                // End the session after the account has been deleted.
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

                header("Location: login.php?deleted=1");
                exit();
            }
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log('Account deletion failed: ' . $e->getMessage());
            $errorMessage = 'An error occurred while deleting your account. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Account</title>
</head>
<body>

    <h1>Delete Account</h1>

    <p>Are you sure you want to delete your account? This action cannot be undone.</p>

    <?php if ($errorMessage !== ''): ?>
        <p role="alert"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="post" id="deleteAccountForm">
        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
        >
        <input type="submit" value="Delete Account">
    </form>

    <a href="../index.php">Cancel</a>

    <script src="../assets/js/account.js"></script>

</body>
</html>
