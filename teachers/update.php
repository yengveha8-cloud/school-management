<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../config/database.php';
$conn = connect_db();
$error = "";
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

$stmt = mysqli_prepare($conn, "SELECT * FROM teachers WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$teacher = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$teacher) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $gender   = $_POST['gender'] ?? '';
    $age      = filter_var($_POST['age'] ?? '', FILTER_VALIDATE_INT);
    $position = trim($_POST['position'] ?? '');
    $profile  = $teacher['profile'];
    $file     = $_FILES['profile'] ?? null;

    if ($name === '' || $position === '' || !in_array($gender, ['male', 'female'], true) || $age < 18 || $age > 100) {
        $error = "Please enter valid teacher information.";
    } elseif ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = $file['error'] === UPLOAD_ERR_OK ? (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) : '';

        if (!isset($allowed[$mime]) || $file['size'] > 2 * 1024 * 1024) {
            $error = "Use a JPG, PNG or WEBP image up to 2MB.";
        } else {
            $profile = uniqid('teacher_', true) . '.' . $allowed[$mime];
            if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/teachers/' . $profile)) {
                $error = "Failed to save profile image.";
            }
        }
    }

    if ($error === '') {
        $stmt = mysqli_prepare($conn, "UPDATE teachers SET name = ?, gender = ?, age = ?, position = ?, profile = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssissi", $name, $gender, $age, $position, $profile, $id);

        if (mysqli_stmt_execute($stmt)) {
            if ($profile !== $teacher['profile'] && !empty($teacher['profile'])) {
                $old = __DIR__ . '/../uploads/teachers/' . basename($teacher['profile']);
                if (is_file($old)) {
                    unlink($old);
                }
            }
            header("Location: index.php");
            exit;
        }
        $error = "Failed to update teacher.";
    }
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<div class="d-flex vh-100 overflow-hidden">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    <div class="d-flex flex-column flex-grow-1 overflow-hidden">
        <?php include __DIR__ . '/../includes/navbar.php'; ?>
        <main class="flex-grow-1 overflow-auto bg-body-tertiary p-3 p-md-4">
            <h3 class="fw-bold mb-3">Update Teacher</h3>
            <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <form method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm p-4">
                <label class="form-label">Full Name</label>
                <input name="name" class="form-control mb-3" value="<?= htmlspecialchars($teacher['name']) ?>" required>
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select mb-3">
                    <option value="male" <?= $teacher['gender'] === 'male' ? 'selected' : '' ?>>Male</option>
                    <option value="female" <?= $teacher['gender'] === 'female' ? 'selected' : '' ?>>Female</option>
                </select>
                <label class="form-label">Age</label>
                <input type="number" name="age" min="18" max="100" class="form-control mb-3" value="<?= (int)$teacher['age'] ?>" required>
                <label class="form-label">Position</label>
                <input name="position" class="form-control mb-3" value="<?= htmlspecialchars($teacher['position']) ?>" required>
                <label class="form-label">New photo (optional)</label>
                <input type="file" name="profile" class="form-control mb-4" accept="image/png,image/jpeg,image/webp">
                <div><button class="btn btn-primary">Update</button> <a href="index.php" class="btn btn-outline-secondary">Cancel</a></div>
            </form>
        </main>
    </div>
</div>