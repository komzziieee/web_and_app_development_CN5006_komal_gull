<?php
require_once __DIR__ . '/../../init.php';
AuthController::requireAuth();
$user = AuthController::getCurrentUser();
$roleName = User::getRoleName($user['role_id']);
$page_title = 'My Courses';
$current_page = 'subjects';
$custom_css = 'subjects.css';
$subjectModel = new Subject();
if ($user['role_id'] == User::ROLE_PROFESSOR) {
    $subjects = $subjectModel->getByProfessor($user['user_id']);
} else {
    $subjects = $subjectModel->getEnrolledSubjects($user['user_id']);
}
include INCLUDES_PATH . '/dashboard_header.php';
?>
<div class="page-header">
    <h1 class="page-title">
        <?php echo $user['role_id'] == User::ROLE_PROFESSOR ? 'My Courses' : 'Enrolled Courses'; ?>
    </h1>
    <?php if ($user['role_id'] == User::ROLE_PROFESSOR): ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createSubjectModal">
            <span>+ Create New Course</span>
        </button>
    <?php else: ?>
        <a href="browse-subjects.php" class="btn btn-primary">
            <span>Browse All Courses</span>
        </a>
    <?php endif; ?>
</div>

<?php if (empty($subjects)): ?>
    <div class="empty-state">
        <div class="empty-icon">📚</div>
        <h3>No courses yet</h3>
        <p>
            <?php if ($user['role_id'] == User::ROLE_PROFESSOR): ?>
                Get started by creating your first course.
            <?php else: ?>
                Browse available courses and enroll to get started.
            <?php endif; ?>
        </p>
    </div>
<?php else: ?>
    <div class="subjects-grid">
        <?php foreach ($subjects as $subject): ?>
            <div class="subject-card">
                <div class="subject-header">
                    <div class="subject-code"><?php echo htmlspecialchars($subject['code']); ?></div>
                </div>
                <h3 class="subject-title"><?php echo htmlspecialchars($subject['title']); ?></h3>
                <p class="subject-description">
                    <?php echo htmlspecialchars(substr($subject['description'] ?? '', 0, 120)); ?>
                    <?php if (strlen($subject['description'] ?? '') > 120) echo '...'; ?>
                </p>
                <div class="subject-meta">
                    <?php if ($user['role_id'] == User::ROLE_STUDENT && isset($subject['final_grade'])): ?>
                        <span class="meta-item">
                            <span class="meta-icon">📊</span>
                            Grade: <?php echo $subject['final_grade'] ?? 'N/A'; ?>
                        </span>
                    <?php endif; ?>
                    <?php if ($user['role_id'] == User::ROLE_PROFESSOR): ?>
                        <span class="meta-item">
                            <span class="meta-icon">👥</span>
                            <?php 
                            $count = $subjectModel->getStudentCount($subject['id']);
                            echo $count; ?> Student<?php echo $count != 1 ? 's' : ''; ?>
                        </span>
                    <?php endif; ?>
                </div>
                <div class="subject-actions">
                    <a href="subject-detail.php?id=<?php echo $subject['id']; ?>" class="btn btn-secondary btn-sm">
                        View Details
                    </a>
                    <?php if ($user['role_id'] == User::ROLE_PROFESSOR): ?>
                        <button class="btn-icon" onclick="editSubject(<?php echo htmlspecialchars(json_encode($subject)); ?>)" 
                                title="Edit">
                            ✏️
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($user['role_id'] == User::ROLE_PROFESSOR): ?>
<div class="modal fade" id="createSubjectModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="subjectModalTitle">Create New Course</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
                <form id="subjectForm" method="POST"  action="<?php echo BASE_URL; ?>/api/subject-handler.php">
                <input type="hidden" id="subject_id" name="subject_id">
                <input type="hidden" name="action" id="form_action" value="create">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Course Title *</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="code" class="form-label">Course Code *</label>
                            <input type="text" class="form-control" id="code" name="code" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">Create Course</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="<?php echo BASE_URL; ?>/js/subject-manager.js"></script>

<?php include INCLUDES_PATH . '/dashboard_footer.php'; ?>