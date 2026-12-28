<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../config/database.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    die("Admin only.");
}

$conn = connect_db();
$id = (int)($_POST['id'] ?? 0);

// You cannot delete your own account
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id && $id !== (int)$_SESSION['user_id']) {
    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

header("Location: index.php");
exit;