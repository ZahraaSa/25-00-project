<?php
session_start();

// إذا كان المستخدم مسجلاً الدخول، توجيهه حسب الدور
if (isset($_SESSION['user_id'])) {
    if (($_SESSION['role'] ?? '') === 'admin') {
        header("Location: /2500/admin/dashboard.php");
    } else {
        header("Location: /2500/index.php");
    }
    exit();
}

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "twentyfive_db"; 

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error_message = "";

// Handle login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login_user = $_POST['username'] ;
    $pass_input = $_POST['password'] ;


 $sql = "SELECT id, name, password, role
            FROM users
            WHERE name = ?
            LIMIT 1";
    
    
   $stmt = $conn->prepare($sql);
   $stmt->bind_param("s", $login_user);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {

        $row = $result->fetch_assoc();

        if (password_verify($pass_input, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role']     = $row['role'] ?? 'user';

            if ($_SESSION['role'] === 'admin') {
                header("Location: /2500/admin/dashboard.php");
            } else {
                header("Location: /2500/index.php");
            }
            exit();

        } else {
            $error_message = "Invalid password";
        }
    } else {
        $error_message = "No user found with that username";
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>25:00 — Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;600&family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="/2500/assets/css/style.css">
    <link rel="stylesheet" href="/2500/assets/css/responsive.css">
    <style>
        body.login-page {
           background-image: url("assets/images/login-bg.jpg.jpeg");
            background-size: cover;
            color: var(--color-text);
            font-family: var(--font-en);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        input[type="text"], input[type="password"] {
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            padding: 10px;
            background-color: var(--color-primary);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        a {
            margin-top: 10px;
            color: var(--color-primary);
        }
        </style>
</head>
<body class="login-page">
    
    <h1>25:00 — Login</h1>
    <form method="post" action="">
        <label>Username:</label>
        <input type="text" name="username" required>
        <br>
        <label>Password:</label>
        <input type="password" name="password" required>
        <br>
        <input type="submit" value="Login">
    </form>
    <a href="/2500/signup.php">Sign up</a>



    <?php if (!empty($error_message)): ?>
        <p style="color:red;">
             <?= htmlspecialchars($error_message) ?>
    </p>
    <?php endif; ?>
</body>
</html>