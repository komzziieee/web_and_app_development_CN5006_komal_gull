<?php
require_once __DIR__ . '/../../init.php';

AuthController::requireAuth();
$user = AuthController::getCurrentUser();
$roleName = User::getRoleName($user['role_id']);

$page_title = 'Assignments';
$current_page = 'assignments';
$custom_css = 'assignments.css';


if ($user['role_id'] == User::ROLE_PROFESSOR) {
    $assignments = AssignmentController::getProfessorAssignments($user['user_id']);
} else {
    $assignments = AssignmentController::getStudentAssignments($user['user_id']);
}


if ($user['role_id'] == User::ROLE_PROFESSOR) {
    $subjectModel = new Subject();
    $subjects = $subjectModel->getByProfessor($user['user_id']);
}

include INCLUDES_PATH . '/dashboard_header.php';
?>

<div class="page-header">
    <h1 class="page-title">
        <?php echo $user['role_id'] == User::ROLE_PROFESSOR ? 'Manage Assignments' : 'My Assignments'; ?>
    </h1>
    <?php if ($user['role_id'] == User::ROLE_PROFESSOR): ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createAssignmentModal">
            <span>+ Create New Assignment</span>
        </button>
    <?php endif; ?>
</div>


<?php if ($user['role_id'] == User::ROLE_STUDENT): ?>
    <div class="filter-section">
        <select id="statusFilter" class="filter-select">
            <option value="">All Assignments</option>
            <option value="pending">Pending</option>
            <option value="submitted">Submitted</option>
            <option value="graded">Graded</option>
            <option value="overdue">Overdue</option>
        </select>
        <input type="text" id="searchInput" class="search-input" placeholder="Search assignments...">
    </div>
<?php endif; ?>

<?php if (empty($assignments)): ?>
    <div class="empty-state">
        <div class="empty-icon">📝</div>
        <h3>No assignments yet</h3>
        <p>
            <?php if ($user['role_id'] == User::ROLE_PROFESSOR): ?>
                Create your first assignment to get started.
            <?php else: ?>
                Your professors haven't posted any assignments yet.
            <?php endif; ?>
        </p>
    </div>
<?php else: ?>
    <div class="assignments-container" id="assignmentsContainer">
        <?php foreach ($assignments as $assignment):
            $isOverdue = strtotime($assignment['due_date']) < time();
            $isPending = $user['role_id'] == User::ROLE_STUDENT && empty($assignment['submission_id']);
            $isGraded = $user['role_id'] == User::ROLE_STUDENT && !empty($assignment['grade']);
            $isSubmitted = $user['role_id'] == User::ROLE_STUDENT && !empty($assignment['submission_id']);

            $status = 'pending';
            if ($isGraded) $status = 'graded';
            elseif ($isSubmitted) $status = 'submitted';
            elseif ($isOverdue && $isPending) $status = 'overdue';
        ?>
            <div class="assignment-card"
                data-status="<?php echo $status; ?>"
                data-search="<?php echo strtolower($assignment['title'] . ' ' . $assignment['subject_title']); ?>">
                <div class="assignment-header">
                    <div class="assignment-meta">
                        <span class="subject-badge"><?php echo htmlspecialchars($assignment['subject_code']); ?></span>
                        <?php if ($user['role_id'] == User::ROLE_STUDENT): ?>
                            <?php if ($isGraded): ?>
                                <span class="status-badge status-graded">✓ Graded</span>
                            <?php elseif ($isSubmitted): ?>
                                <span class="status-badge status-submitted">✓ Submitted</span>
                            <?php elseif ($isOverdue): ?>
                                <span class="status-badge status-overdue">⚠ Overdue</span>
                            <?php else: ?>
                                <span class="status-badge status-pending">⏳ Pending</span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="submission-stats">
                                <?php echo $assignment['submission_count'] ?? 0; ?> /
                                <?php
                                $subjectModel = new Subject();
                                echo $subjectModel->getStudentCount($assignment['subject_id']);
                                ?> submitted
                            </span>
                        <?php endif; ?>
                    </div>
                    <h3 class="assignment-title"><?php echo htmlspecialchars($assignment['title']); ?></h3>
                    <p class="assignment-subject">
                        <?php echo htmlspecialchars($assignment['subject_title']); ?>
                        <?php if (!empty($assignment['topic_title'])): ?>
                            • <?php echo htmlspecialchars($assignment['topic_title']); ?>
                        <?php endif; ?>
                    </p>
                </div>

                <?php if (!empty($assignment['description'])): ?>
                    <p class="assignment-description">
                        <?php echo nl2br(htmlspecialchars($assignment['description'])); ?>
                    </p>
                <?php endif; ?>

                <div class="assignment-footer">
                    <div class="assignment-info">
                        <div class="info-item">
                            <span class="info-icon">📅</span>
                            <span>Due: <?php echo date('M d, Y g:i A', strtotime($assignment['due_date'])); ?></span>
                        </div>
                        <?php if ($user['role_id'] == User::ROLE_STUDENT && $isGraded): ?>
                            <div class="info-item grade-display">
                                <span class="info-icon">📊</span>
                                <span>Your Grade: <strong><?php echo formatGrade($assignment['grade']); ?></strong></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="assignment-actions">
                        <a href="assignment-detail.php?id=<?php echo $assignment['id']; ?>"
                            class="btn btn-secondary btn-sm">
                            View Details
                        </a>

                        <?php if ($user['role_id'] == User::ROLE_PROFESSOR): ?>
                            <button class="btn-icon"
                                onclick="editAssignment(<?php echo htmlspecialchars(json_encode($assignment)); ?>)"
                                title="Edit">
                                ✏️
                            </button>
                        <?php elseif (!$isGraded && !$isOverdue): ?>
                            <a href="assignment-detail.php?id=<?php echo $assignment['id']; ?>#submit"
                                class="btn btn-primary btn-sm">
                                <?php echo $isSubmitted ? 'Update Submission' : 'Submit'; ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div id="noResults" style="display: none;" class="empty-state">
        <div class="empty-icon">🔍</div>
        <h3>No assignments found</h3>
        <p>Try adjusting your search or filters.</p>
    </div>
<?php endif; ?>

<?php if ($user['role_id'] == User::ROLE_PROFESSOR): ?>
    <div class="modal fade" id="createAssignmentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="assignmentModalTitle">Create New Assignment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="assignmentForm" method="POST" action="<?php echo BASE_URL; ?>/api/assignment-handler.php">
                    <input type="hidden" id="assignment_id" name="assignment_id">
                    <input type="hidden" id="form_action" name="action" value="create">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="subject_id" class="form-label">Course *</label>
                            <select class="form-control" id="subject_id" name="subject_id" required
                                onchange="loadTopics(this.value)">
                                <option value="">Select a course</option>
                                <?php foreach ($subjects as $subject): ?>
                                    <option value="<?php echo $subject['id']; ?>">
                                        <?php echo htmlspecialchars($subject['code'] . ' - ' . $subject['title']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="topic_id" class="form-label">Topic (Optional)</label>
                            <select class="form-control" id="topic_id" name="topic_id">
                                <option value="">No specific topic</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label">Assignment Title *</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="due_date" class="form-label">Due Date & Time *</label>
                                <input type="datetime-local" class="form-control" id="due_date"
                                    name="due_date" required>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">Create Assignment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<script src="<?php echo BASE_URL; ?>/js/assignment-manager.js"></script>

<?php include INCLUDES_PATH . '/dashboard_footer.php'; ?>