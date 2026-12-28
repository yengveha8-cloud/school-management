<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../config/database.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    die("Admin only.");
}

$conn = connect_db();
$error = "";
$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$user) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = ($_POST['role'] ?? '') === 'admin' ? 'admin' : 'instructor';
    $status   = ($_POST['status'] ?? '') === 'inactive' ? 'inactive' : 'active';

    // Keep your own account as an active admin
    if ($id === (int)$_SESSION['user_id']) {
        $role = 'admin';
        $status = 'active';
    }

    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? AND id <> ?");
    mysqli_stmt_bind_param($stmt, "si", $email, $id);
    mysqli_stmt_execute($stmt);

    if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || ($password !== '' && strlen($password) < 6)) {
        $error = "Enter a username, a valid email and a password of 6+ characters.";
    } elseif (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
        $error = "This email is already used.";
    } else {
        $hash = $password === '' ? $user['password'] : password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "UPDATE users SET username = ?, email = ?, password = ?, role = ?, status = ?, updated_at = NOW() WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssssi", $username, $email, $hash, $role, $status, $id);
        mysqli_stmt_execute($stmt);
        header("Location: index.php");
        exit;
    }
}

require __DIR__ . '/../includes/layout_top.php';
?>
<h3 class="fw-bold mb-4">Edit User</h3>
<form method="POST" class="card border-0 shadow-sm rounded-4 p-4">
    <input name="username" maxlength="40" class="form-control mb-3" value="<?= htmlspecialchars($user['username']); ?>" required>
    <input type="email" name="email" class="form-control mb-3" value="<?= htmlspecialchars($user['email']); ?>" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="New password (leave blank to keep)">
    <select name="role" class="form-select mb-3">
        <option value="instructor">Instructor</option>
        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
    </select>
    <select name="status" class="form-select mb-4">
        <option value="active">Active</option>
        <option value="inactive" <?= $user['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
    </select>
    <div>
        <button class="btn btn-primary">Update Record</button>
        <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
<?php require __DIR__ . '/../includes/layout_bottom.php'; ?>