<?php
require_once __DIR__ . '/auth/auth_check.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';

$conn = connect_db();

// Count rows in a table
function total($conn, $table) {
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM $table");
    return mysqli_fetch_assoc($result)['total'];
}

$students = mysqli_query($conn, "SELECT id, name, gender, age FROM students ORDER BY id DESC LIMIT 5");
?>

<div class="d-flex vh-100 overflow-hidden">

    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <div class="d-flex flex-column flex-grow-1 overflow-hidden">

        <div class="sticky-top flex-shrink-0">
            <?php include __DIR__ . '/includes/navbar.php'; ?>
        </div>

        <main class="flex-grow-1 overflow-auto bg-body-tertiary p-3 p-md-4">

            <h3 class="fw-bold mb-1">Dashboard Overview</h3>
            <p class="text-body-secondary mb-4">Welcome to your School Management System.</p>

            <!-- Statistics -->
            <div class="row g-4 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                        <span class="text-body-secondary"><i class="bi bi-people-fill text-primary me-2"></i>Total Students</span>
                        <h2 class="fw-bold mt-3 mb-0"><?= total($conn, 'students'); ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                        <span class="text-body-secondary"><i class="bi bi-person-workspace text-success me-2"></i>Total Teachers</span>
                        <h2 class="fw-bold mt-3 mb-0"><?= total($conn, 'teachers'); ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                        <span class="text-body-secondary"><i class="bi bi-book text-info me-2"></i>Total Courses</span>
                        <h2 class="fw-bold mt-3 mb-0"><?= total($conn, 'courses'); ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                        <span class="text-body-secondary"><i class="bi bi-card-checklist text-warning me-2"></i>Total Enrollments</span>
                        <h2 class="fw-bold mt-3 mb-0"><?= total($conn, 'enrollments'); ?></h2>
                    </div>
                </div>
            </div>
                         <!-- Users -->
            <div class="row g-4 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <a href="users/index.php" class="card border-0 shadow-sm rounded-4 p-4 h-100 text-decoration-none">
                        <span class="text-body-secondary"><i class="bi bi-person-gear text-danger me-2"></i>Total Users</span>
                        <h2 class="fw-bold text-body mt-3 mb-0"><?= total($conn, 'users'); ?></h2>
                    </a>
                </div>
            </div>

            <!-- Recent Students -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 p-4">
                    <h5 class="fw-bold mb-0">Recent Students</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 py-3">Student ID</th>
                                <th>Full Name</th>
                                <th>Gender</th>
                                <th>Age</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td class="ps-4"><?= $student['id']; ?></td>
                                    <td><?= htmlspecialchars($student['name']); ?></td>
                                    <td><?= htmlspecialchars(ucfirst($student['gender'] ?? '')); ?></td>
                                    <td><?= $student['age']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
           

        </main>

    </div>

</div>