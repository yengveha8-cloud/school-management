<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../config/database.php';
$conn = connect_db();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['course_name'] ?? '');

    try {
        if (isset($_POST['delete'])) {
            mysqli_execute_query($conn, 'DELETE FROM courses WHERE id = ?', [$id]);
        } elseif ($name !== '' && $id) {
            mysqli_execute_query($conn, 'UPDATE courses SET course_name = ?, updated_at = NOW() WHERE id = ?', [$name, $id]);
        } elseif ($name !== '') {
            mysqli_execute_query($conn, 'INSERT INTO courses (course_name) VALUES (?)', [$name]);
        }
        header('Location: index.php');
        exit;
    } catch (mysqli_sql_exception $e) {
        $error = 'Not allowed: the name already exists, or students are enrolled in this course.';
    }
}

$rows = mysqli_query($conn, 'SELECT c.id, c.course_name, c.created_at, COUNT(e.id) AS total
    FROM courses c
    LEFT JOIN enrollments e ON e.course_id = c.id
    GROUP BY c.id, c.course_name, c.created_at
    ORDER BY c.id DESC')->fetch_all(MYSQLI_ASSOC);

$edit = null;
foreach ($rows as $r) {
    if ($r['id'] == ($_GET['edit'] ?? 0)) {
        $edit = $r;
    }
}

require __DIR__ . '/../includes/layout_top.php';
?>

<div class="mb-4">
    <h3 class="fw-bold mb-1">Course Management</h3>
    <p class="text-body-secondary mb-0">Add and manage school courses.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <p class="text-body-secondary mb-1"><i class="bi bi-book me-2 text-primary"></i>Total Courses</p>
            <h3 class="fw-bold mb-0"><?= count($rows) ?></h3>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <p class="text-body-secondary mb-1"><i class="bi bi-people me-2 text-success"></i>Total Enrollments</p>
            <h3 class="fw-bold mb-0"><?= array_sum(array_column($rows, 'total')) ?></h3>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <h5 class="fw-bold mb-3"><?= $edit ? 'Edit Course' : 'Add New Course' ?></h5>
    <form method="POST" action="index.php" class="input-group">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <span class="input-group-text"><i class="bi bi-journal-plus"></i></span>
        <input name="course_name" maxlength="50" class="form-control" placeholder="Course name"
               value="<?= htmlspecialchars($edit['course_name'] ?? '') ?>" required>
        <button class="btn btn-primary px-4"><?= $edit ? 'Update' : 'Add Course' ?></button>
        <?php if ($edit): ?>
            <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 p-4 d-flex flex-wrap justify-content-between gap-3">
        <h5 class="fw-bold mb-0">Course List</h5>
        <input id="search" class="form-control" style="max-width:260px" placeholder="Search course...">
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th class="ps-4">#</th><th>Course</th><th>Students</th><th>Created</th><th class="text-end pe-4">Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $i => $r): ?>
                <tr class="course-row">
                    <td class="ps-4"><?= $i + 1 ?></td>
                    <td class="fw-semibold"><i class="bi bi-book text-primary me-2"></i><?= htmlspecialchars($r['course_name']) ?></td>
                    <td><span class="badge bg-success-subtle text-success rounded-pill px-3"><?= (int)$r['total'] ?></span></td>
                    <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                    <td class="text-end pe-4">
                        <a href="index.php?edit=<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <form method="POST" class="d-inline" onsubmit="return confirm('Delete this course?')">
                            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                            <button name="delete" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?>
                <tr><td colspan="5" class="text-center text-body-secondary py-4">No courses yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('search').addEventListener('input', function () {
    const word = this.value.toLowerCase();
    document.querySelectorAll('.course-row').forEach(function (row) {
        row.hidden = !row.textContent.toLowerCase().includes(word);
    });
});
</script>

<?php require __DIR__ . '/../includes/layout_bottom.php'; ?>