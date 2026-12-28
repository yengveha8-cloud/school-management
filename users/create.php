<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../config/database.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    die("Admin only.");
}

$conn = connect_db();
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = ($_POST['role'] ?? '') === 'admin' ? 'admin' : 'instructor';
    $status   = ($_POST['status'] ?? '') === 'inactive' ? 'inactive' : 'active';

    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = "Enter a username, a valid email and a password of 6+ characters.";
    } elseif (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
        $error = "This email is already used.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password, role, status) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssss", $username, $email, $hash, $role, $status);
        mysqli_stmt_execute($stmt);
        header("Location: index.php");
        exit;
    }
}

require __DIR__ . '/../includes/layout_top.php';
?>
<h3 class="fw-bold mb-4">Add User</h3>
<form method="POST" class="card border-0 shadow-sm rounded-4 p-4">
    <input name="username" maxlength="40" class="form-control mb-3" placeholder="Username" required>
    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
    <input type="password" name="password" minlength="6" class="form-control mb-3" placeholder="Password" required>
    <select name="role" class="form-select mb-3">
        <option value="instructor">Instructor</option>
        <option value="admin">Admin</option>
    </select>
    <select name="status" class="form-select mb-4">
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
    </select>
    <div>
        <button class="btn btn-primary">Save Record</button>
        <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
<?php require __DIR__ . '/../includes/layout_bottom.php'; ?>