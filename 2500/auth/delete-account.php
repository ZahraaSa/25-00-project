<?php
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'user') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit();
}

$token = $_POST['csrf_token'] ?? '';
if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    exit('Invalid request. Please go back and try again.');
}

require_once __DIR__ . '/../config/database.php';

try {
    $pdo->beginTransaction();

    // Remove the user's bookings first because they reference the users table.
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $_SESSION['user_id']]);

    $stmt = $pdo->prepare("DELETE FROM users WHERE id = :user_id AND role = 'user'");
    $stmt->execute(['user_id' => $_SESSION['user_id']]);

    if ($stmt->rowCount() !== 1) {
        throw new Exception('Account could not be deleted.');
    }

    $pdo->commit();

    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();

    header("Location: login.php?deleted=1");
    exit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    exit('Unable to delete your account right now. Please try again later.');
}
