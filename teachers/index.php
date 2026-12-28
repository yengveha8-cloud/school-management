<?php
// Authentication
require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$conn = connect_db();
$teachers = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM teachers ORDER BY id DESC"), MYSQLI_ASSOC);
$total  = count($teachers);
$genders = array_count_values(array_column($teachers, 'gender'));
$male   = $genders['male'] ?? 0;
$female = $genders['female'] ?? 0;

// Header: Bootstrap CSS + Bootstrap Icons
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Dashboard Layout -->
<div class="d-flex vh-100 overflow-hidden">

    <!-- Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <!-- Main Area -->
    <div class="d-flex flex-column flex-grow-1 overflow-hidden">

        <!-- Navbar -->
        <div class="sticky-top flex-shrink-0">
            <?php include __DIR__ . '/../includes/navbar.php'; ?>
        </div>

        <!-- Main Content -->
        <main class="flex-grow-1 overflow-auto bg-body-tertiary p-3 p-md-4">

            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                <div>
                    <h3 class="fw-bold mb-1">Teacher Management</h3>
                    <p class="text-body-secondary mb-0">
                        Manage and view all teacher information.
                    </p>
                </div>

                <a href="create.php" class="btn btn-primary rounded-3 px-4">
                    <i class="bi bi-person-plus me-2"></i>
                    Add Teacher
                </a>

            </div>

            <!-- Statistics Cards -->
            <div class="row g-3 mb-4">

                <!-- Total Teachers -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-body-secondary mb-1">Total Teachers</p>
                                <h3 class="fw-bold mb-0"><?= $total ?></h3>
                                <small class="text-success">
                                    <i class="bi bi-people-fill me-1"></i>
                                    Registered teachers
                                </small>
                            </div>

                            <div class="bg-primary-subtle text-primary rounded-3 p-3">
                                <i class="bi bi-people-fill fs-4"></i>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Male Teachers -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-body-secondary mb-1">Male Teachers</p>
                                <h3 class="fw-bold mb-0"><?= $male ?></h3>
                                <small class="text-body-secondary">
                                    <?= $total ? round($male / $total * 100) : 0 ?>% of total teachers
                                </small>
                            </div>

                            <div class="bg-info-subtle text-info rounded-3 p-3">
                                <i class="bi bi-person-fill fs-4"></i>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Female Teachers -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-body-secondary mb-1">Female Teachers</p>
                                <h3 class="fw-bold mb-0"><?= $female ?></h3>
                                <small class="text-body-secondary">
                                    <?= $total ? round($female / $total * 100) : 0 ?>% of total teachers
                                </small>
                            </div>

                            <div class="bg-danger-subtle text-danger rounded-3 p-3">
                                <i class="bi bi-person-hearts fs-4"></i>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <!-- Teacher Table Card -->
            <div class="card border-0 shadow-sm rounded-4">

                <!-- Card Header -->
                <div class="card-header bg-body border-0 p-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                        <div>
                            <h5 class="fw-bold mb-1">Teacher List</h5>
                            <small class="text-body-secondary">
                                Academic Year 2026–2027
                            </small>
                        </div>

                        <!-- Search -->
                        <div class="input-group" style="max-width: 280px;">

                            <span class="input-group-text bg-body border-end-0">
                                <i class="bi bi-search"></i>
                            </span>

                            <input type="text"
                                   class="form-control border-start-0"
                                   id="search" placeholder="Search teacher...">

                        </div>

                    </div>

                </div>

                <!-- Table -->
                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3">#</th>
                                    <th>Teacher Name</th>
                                    <th>Gender</th>
                                    <th>Age</th>
                                    <th>Position</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($teachers as $t): ?>
                                <tr class="teacher-row">
                                    <td class="ps-4"><?= (int)$t['id'] ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php if (!empty($t['profile'])): ?>
                                                <img src="../uploads/teachers/<?= htmlspecialchars($t['profile']) ?>"
                                                     class="rounded-circle" style="width:40px;height:40px;object-fit:cover;" alt="">
                                            <?php else: ?>
                                                <i class="bi bi-person-circle fs-2 text-primary"></i>
                                            <?php endif; ?>
                                            <span class="fw-semibold"><?= htmlspecialchars($t['name']) ?></span>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars(ucfirst($t['gender'])) ?></td>
                                    <td><?= (int)$t['age'] ?></td>
                                    <td><?= htmlspecialchars($t['position']) ?></td>
                                    <td class="text-end pe-4">
                                        <a href="update.php?id=<?= (int)$t['id'] ?>" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="delete.php" method="POST" class="d-inline"
                                              onsubmit="return confirm('Delete this teacher?')">
                                            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

                <!-- Table Footer -->
                <div class="card-footer bg-body border-0 p-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                        <small class="text-body-secondary">
                            Total: <?= $total ?> teachers
                        </small>

                    </div>

                </div>

            </div>

        </main>

    </div>

</div>

<script>
document.getElementById('search').addEventListener('input', function () {
    const word = this.value.toLowerCase();
    document.querySelectorAll('.teacher-row').forEach(function (row) {
        row.hidden = !row.textContent.toLowerCase().includes(word);
    });
});
</script>