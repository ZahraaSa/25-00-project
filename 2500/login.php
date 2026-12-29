<?php
session_start();

// إذا كان المستخدم مسجلاً الدخول، توجيهه حسب الدور
if (isset($_SESSION['username'])) {
    if (($_SESSION['role'] ?? '') === 'admin') {
        header("Location: /25-00/admin/dashboard.php");
    } else {
        header("Location: /25-00/index.php");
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

    $sql = "SELECT * FROM users WHERE name = '$login_user' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($pass_input, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']     = $row['role'] ?? 'user';

            if ($_SESSION['role'] === 'admin') {
                header("Location: /25-00/admin/dashboard.php");
            } else {
                header("Location: /25-00/index.php");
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
    <link rel="stylesheet" href="/25-00/assets/css/style.css">
    <link rel="stylesheet" href="/25-00/assets/css/components.css">
    <link rel="stylesheet" href="/25-00/assets/css/responsive.css">
</head>
<body>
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
    <a href="/25-00/signup.php">Sign up</a>


    <?php if (isset($error_message)): ?>
        <p style="color:red;"><?php echo $error_message; ?></p>
    <?php endif; ?>
</body>
</html>