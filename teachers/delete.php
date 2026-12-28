<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../config/database.php';
$conn = connect_db();

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
    $stmt = mysqli_prepare($conn, "SELECT profile FROM teachers WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $teacher = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    $stmt = mysqli_prepare($conn, "DELETE FROM teachers WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt) && !empty($teacher['profile'])) {
        $path = __DIR__ . '/../uploads/teachers/' . basename($teacher['profile']);
        if (is_file($path)) {
            unlink($path);
        }
    }
}

header("Location: index.php");
exit;