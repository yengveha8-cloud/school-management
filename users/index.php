<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../config/database.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    die("Admin only.");
}

$conn = connect_db();
$users = mysqli_query($conn, "SELECT id, username, email, role, status FROM users ORDER BY id DESC");

require __DIR__ . '/../includes/layout_top.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">User List</h3>
    <a href="create.php" class="btn btn-primary"><i class="bi bi-person-plus me-2"></i>Add User</a>
</div>
<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th class="ps-4">#</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th class="text-end pe-4">Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td class="ps-4"><?= $user['id']; ?></td>
                    <td><?= htmlspecialchars($user['username']); ?></td>
                    <td><?= htmlspecialchars($user['email']); ?></td>
                    <td><?= htmlspecialchars($user['role']); ?></td>
                    <td><?= htmlspecialchars($user['status']); ?></td>
                    <td class="text-end pe-4">
                        <a href="update.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil-square"></i></a>
                        <form action="delete.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                            <input type="hidden" name="id" value="<?= $user['id']; ?>">
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../includes/layout_bottom.php'; ?>