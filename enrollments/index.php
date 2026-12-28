<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../config/database.php';
$conn = connect_db();

$sql = "SELECT e.id, s.name, c.course_name FROM enrollments e
        JOIN students s ON s.id = e.student_id
        JOIN courses c ON c.id = e.course_id
        ORDER BY e.id DESC";
$enrollments = mysqli_query($conn, $sql);

require __DIR__ . '/../includes/layout_top.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Enrollment List</h3>
    <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Add Enrollment</a>
</div>
<div class="card border-0 shadow-sm rounded-4">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr><th class="ps-4">#</th><th>Student</th><th>Course</th><th class="text-end pe-4">Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($enrollments as $row): ?>
            <tr>
                <td class="ps-4"><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['name']); ?></td>
                <td><?= htmlspecialchars($row['course_name']); ?></td>
                <td class="text-end pe-4">
                    <a href="update.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil-square"></i></a>
                    <form action="delete.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/layout_bottom.php'; ?>