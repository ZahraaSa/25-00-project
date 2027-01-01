<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM halls WHERE id = ?");
            $stmt->execute([$id]);
        } catch (PDOException $e) {
            exit('This hall cannot be deleted because it has bookings.');
        }
    }
}
header('Location: halls.php');
exit;
