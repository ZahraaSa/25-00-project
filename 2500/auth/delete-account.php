
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $userId = $_SESSION['user_id'];

    try {
        $conn->beginTransaction();

        // Delete user's bookings
        $sql = "DELETE FROM bookings WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$userId]);

        // Delete user account
        $sql = "DELETE FROM users WHERE id = ? AND role = 'user'";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$userId]);

        if ($stmt->rowCount() > 0) {
            $conn->commit();

            session_destroy();

            header("Location: login.php?deleted=1");
            exit();
        }

        $conn->rollBack();
        echo "Account could not be deleted.";

    } catch (PDOException $e) {
        $conn->rollBack();
        echo "Error deleting account.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Account</title>
</head>
<body>

    <h1>Delete Account</h1>

    <p>Are you sure you want to delete your account?</p>

    <form method="post" id="deleteAccountForm">
        <input type="submit" value="Delete Account">
    </form>

    <a href="../index.php">Cancel</a>

    <script src="../assets/js/account.js"></script>

</body>
</html>
