<?php
session_start();

if (isset($_SESSION['user_id'])) {
    if (($_SESSION['role'] ?? '') === 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../index.php");
    }
    exit();
}

require_once __DIR__ . '/../config/database.php';

$error_message = '';
$success_message = isset($_GET['deleted']) ? 'Your account has been deleted successfully.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_name = trim($_POST['username'] ?? '');
    $pass_input = $_POST['password'] ?? '';

    if ($login_name !== '' && $pass_input !== '') {
        $sql = "SELECT id, name, password, role
                FROM users
                WHERE name = :name
                LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['name' => $login_name]);
        $user = $stmt->fetch();

        if ($user && password_verify($pass_input, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'] ?? 'user';

            if ($_SESSION['role'] === 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../index.php");
            }
            exit();
        }
    }

    $error_message = 'Invalid name or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>25:00 — Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;600&family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">

    <style>
        body.login-page {
            background-image: url("../assets/images/login-bg.jpg.jpeg");
            background-size: cover;
            background-position: center;
            color: var(--color-text);
            font-family: var(--font-en);
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            padding-left: var(--space-2xl);
            min-height: 100vh;
        }

        body.login-page h1,
        body.login-page form,
        body.login-page a,
        body.login-page p {
            position: relative;
            z-index: 2;
        }

        .login-man {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            height: 75vh;
            width: auto;
            pointer-events: none;
            z-index: 1;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        input[type="text"],
        input[type="password"] {
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            padding: 10px;
            background-color: var(--color-wine);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        a {
            margin-top: 10px;
            margin-left: 88px;
            color: var(--color-gold);
        }
    </style>
</head>
<body class="login-page">

    <h1 style="color: var(--color-gold); padding-left: 70px; padding-bottom: 20px;">Login</h1>

    <form method="post" action="">
        <input type="text" name="username" placeholder="Name" autocomplete="username" required>

        <input type="password" name="password" placeholder="Password" autocomplete="current-password" required>

        <label>
            <input type="checkbox" name="remember_me">
            Remember Me for 30 days
        </label>

        <input type="submit" value="Login">
    </form>

    <a href="../signup.php">Sign up</a>

    <?php if ($success_message !== ''): ?>
        <p style="color: #4CAF80;">
            <?= htmlspecialchars($success_message, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <?php if ($error_message !== ''): ?>
        <p style="color: var(--color-danger);">
            <?= htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <img src="../assets/images/man.png" alt="Cinema Host" class="login-man">

</body>
</html>
