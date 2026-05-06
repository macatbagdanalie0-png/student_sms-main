<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/models/Student.php';

requireLogin();

if ($_SESSION['role'] !== 'student') {
    header('Location: ' . APP_URL . '/dashboard.php');
    exit;
}

refreshSessionPermissions();

$studentModel = new Student();
$student = $studentModel->findById($_SESSION['user_id']);

if (!$student) {
    flashMessage('danger', 'Your profile could not be loaded.');
    $student = null;
}

$flash = getFlash();
$pageTitle = 'My Dashboard';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="page-wrapper">
    <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible alert-auto-dismiss fade show">
            <?= htmlspecialchars($flash['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="mb-4">
        <h1 class="page-title">
            Welcome back, <?= htmlspecialchars($_SESSION['username']) ?>
            <span class="badge-student ms-2" style="font-size:0.9rem;vertical-align:middle">Student</span>
        </h1>
        <p class="page-subtitle">View your student information and account details.</p>
    </div>

    <!-- STUDENT PROFILE -->
    <div class="sms-card">
        <div class="sms-card-header">
            <h5><i class="bi bi-person me-2"></i>My Student Information</h5>
        </div>
        <div class="p-4">
            <?php if ($student): ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Student ID</label>
                        <p class="mb-0"><code style="color:var(--accent-2)"><?= htmlspecialchars($student['student_id']) ?></code></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Username</label>
                        <p class="mb-0"><code style="color:var(--accent-2)"><?= htmlspecialchars($student['username']) ?></code></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">First Name</label>
                        <p class="mb-0"><?= htmlspecialchars($student['first_name']) ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Middle Name</label>
                        <p class="mb-0"><?= htmlspecialchars($student['middle_name'] ?: '—') ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Last Name</label>
                        <p class="mb-0"><?= htmlspecialchars($student['last_name']) ?></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <p class="mb-0"><?= htmlspecialchars($student['email']) ?></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Phone</label>
                        <p class="mb-0"><?= htmlspecialchars($student['phone'] ?: '—') ?></p>
                    </div>
                </div>
                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Address</label>
                        <p class="mb-0"><?= htmlspecialchars($student['address']) ?></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Date Added</label>
                        <p class="mb-0"><?= date('M d, Y', strtotime($student['created_at'])) ?></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Added By</label>
                        <p class="mb-0"><?= htmlspecialchars($student['created_by_name'] ?? '—') ?></p>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">❌</div>
                <p>Unable to load your profile. Please contact an administrator.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>