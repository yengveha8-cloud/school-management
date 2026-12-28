<?php require_once __DIR__ . '/header.php'; ?>
<div class="d-flex vh-100 overflow-hidden">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="d-flex flex-column flex-grow-1 overflow-hidden">
        <?php include __DIR__ . '/navbar.php'; ?>
        <main class="flex-grow-1 overflow-auto bg-body-tertiary p-3 p-md-4">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>