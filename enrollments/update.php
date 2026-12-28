<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../config/database.php';
$conn = connect_db();
$error = "";

// Get enrollment ID
$id = (int)($_GET['id'] ?? 0);

// Get old enrollment
$stmt = mysqli_prepare($conn, "SELECT * FROM enrollments WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$old = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$old) {
    header("Location: index.php");
    exit;
}

// Update enrollment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = (int)($_POST['student_id'] ?? 0);
    $course_id  = (int)($_POST['course_id'] ?? 0);

    $stmt = mysqli_prepare($conn, "SELECT id FROM enrollments WHERE student_id = ? AND course_id = ? AND id <> ?");
    mysqli_stmt_bind_param($stmt, "iii", $student_id, $course_id, $id);
    mysqli_stmt_execute($stmt);

    if (!$student_id || !$course_id || mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
        $error = "Please choose a student and a course that are not already enrolled.";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE enrollments SET student_id = ?, course_id = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "iii", $student_id, $course_id, $id);
        mysqli_stmt_execute($stmt);
        header("Location: index.php");
        exit;
    }
}

$students = mysqli_query($conn, "SELECT id, name FROM students ORDER BY name");
$courses  = mysqli_query($conn, "SELECT id, course_name FROM courses ORDER BY course_name");

require __DIR__ . '/../includes/layout_top.php';
?>
<h3 class="fw-bold mb-4">Edit Enrollment</h3>
<form method="POST" class="card border-0 shadow-sm rounded-4 p-4">
    <label class="form-label fw-semibold">Student</label>
    <select name="student_id" class="form-select mb-3" required>
        <option value="">Select student</option>
        <?php foreach ($students as $s): ?>
            <option value="<?= $s['id']; ?>" <?= $s['id'] == $old['student_id'] ? 'selected' : ''; ?>>
                <?= htmlspecialchars($s['name']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label class="form-label fw-semibold">Course</label>
    <select name="course_id" class="form-select mb-4" required>
        <option value="">Select course</option>
        <?php foreach ($courses as $c): ?>
            <option value="<?= $c['id']; ?>" <?= $c['id'] == $old['course_id'] ? 'selected' : ''; ?>>
                <?= htmlspecialchars($c['course_name']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <div>
        <button class="btn btn-primary">Update Record</button>
        <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
<?php require __DIR__ . '/../includes/layout_bottom.php'; ?>