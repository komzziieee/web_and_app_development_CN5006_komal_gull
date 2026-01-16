<?php
require_once __DIR__ . '/../../init.php';

AuthController::requireAuth();
$user = AuthController::getCurrentUser();
$roleName = User::getRoleName($user['role_id']);

if (!isset($_GET['id'])) {
    header('Location: assignments.php');
    exit();
}

$assignment_id = intval($_GET['id']);
$assignment = AssignmentController::getAssignmentById($assignment_id);

if (!$assignment) {
    header('Location: assignments.php');
    exit();
}

if (!AssignmentController::canAccessAssignment($assignment_id, $user['user_id'], $user['role_id'])) {
    header('Location: assignments.php');
    exit();
}

$isProfessor = $user['role_id'] == User::ROLE_PROFESSOR;
$isOverdue = strtotime($assignment['due_date']) < time();

if ($isProfessor) {
    $submissions = SubmissionController::getAssignmentSubmissions($assignment_id);
    $stats = AssignmentController::getSubmissionStats($assignment_id);
} else {
    $mySubmission = SubmissionController::getSubmission($assignment_id, $user['user_id']);
}

$page_title = $assignment['title'];
$current_page = 'assignments';
$custom_css = 'assignment-detail.css';
include INCLUDES_PATH . '/dashboard_header.php';
?>

<div class="assignment-detail-page">
    <div class="page-header">
        <a href="assignments.php" class="back-link">← Back to Assignments</a>
    </div>

    <div class="assignment-header-card">
        <div class="assignment-badges">
            <span class="badge badge-code"><?php echo htmlspecialchars($assignment['subject_code']); ?></span>
            <?php if (!empty($assignment['topic_title'])): ?>
                <span class="badge badge-topic"><?php echo htmlspecialchars($assignment['topic_title']); ?></span>
            <?php endif; ?>
            <?php if ($isOverdue): ?>
                <span class="badge badge-overdue">⚠️ Overdue</span>
            <?php endif; ?>
        </div>

        <h1 class="assignment-title"><?php echo htmlspecialchars($assignment['title']); ?></h1>

        <div class="assignment-meta-grid">
            <div class="meta-card">
                <span class="meta-icon">📚</span>
                <div>
                    <div class="meta-label">Course</div>
                    <div class="meta-value"><?php echo htmlspecialchars($assignment['subject_title']); ?></div>
                </div>
            </div>
            <div class="meta-card">
                <span class="meta-icon">👨‍🏫</span>
                <div>
                    <div class="meta-label">Professor</div>
                    <div class="meta-value"><?php echo htmlspecialchars($assignment['professor_name']); ?></div>
                </div>
            </div>
            <div class="meta-card">
                <span class="meta-icon">📅</span>
                <div>
                    <div class="meta-label">Due Date</div>
                    <div class="meta-value <?php echo $isOverdue ? 'text-danger' : ''; ?>">
                        <?php echo date('M d, Y g:i A', strtotime($assignment['due_date'])); ?>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($assignment['description']): ?>
            <div class="assignment-description">
                <h3>📝 Assignment Instructions</h3>
                <p><?php echo nl2br(htmlspecialchars($assignment['description'])); ?></p>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($isProfessor): ?>
        <div class="professor-view">
            <div class="stats-cards">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_submissions']; ?></div>
                    <div class="stat-label">Total Submissions</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['graded_count']; ?></div>
                    <div class="stat-label">Graded</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['pending_count']; ?></div>
                    <div class="stat-label">Pending Grade</div>
                </div>
            </div>

            <div class="submissions-section">
                <h2>Student Submissions</h2>

                <?php if (empty($submissions)): ?>
                    <div class="empty-state">
                        <div class="empty-icon">📭</div>
                        <h3>No Submissions Yet</h3>
                        <p>Students haven't submitted their work yet.</p>
                    </div>
                <?php else: ?>
                    <div class="submissions-grid">
                        <?php foreach ($submissions as $submission): ?>
                            <div class="submission-card">
                                <div class="submission-header">
                                    <div class="student-info">
                                        <div class="student-avatar">
                                            <?php echo strtoupper(substr($submission['username'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <h4><?php echo htmlspecialchars($submission['username']); ?></h4>
                                            <p><?php echo htmlspecialchars($submission['email']); ?></p>
                                        </div>
                                    </div>
                                    <?php
                                    $gradeDisplay = '';
                                    $gradeClass = 'pending';

                                    if ($submission['grade'] !== null) {
                                        $gradeDisplay = formatGrade($submission['grade']);
                                        $gradeClass = getGradeClass($submission['grade']);
                                    }
                                    ?>

                                    <span class="grade-badge <?php echo $gradeClass; ?>">
                                        <?php echo $submission['grade'] !== null ? $gradeDisplay : 'Pending'; ?>
                                    </span>
                                </div>

                                <div class="submission-meta">
                                    <span>📅 Submitted: <?php echo date('M d, Y g:i A', strtotime($submission['submitted_at'])); ?></span>
                                    <?php if ($submission['file_uploaded']): ?>
                                        <span>📎 File Confirmed</span>
                                    <?php endif; ?>
                                </div>

                                <button onclick='viewSubmission(<?php echo json_encode($submission); ?>)'
                                    class="btn btn-primary btn-sm">
                                    <?php echo $submission['grade'] !== null ? 'View & Edit Grade' : 'Grade Now'; ?>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Grade Modal -->
        <div class="modal" id="gradeModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Grade Submission</h3>
                    <button class="modal-close" onclick="closeModal()">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="student-name-display" id="student_name"></div>

                    <div class="submission-content">
                        <h4>Submission Details:</h4>
                        <div id="submission_text_display" class="submission-text"></div>
                        <div id="submission_file_display"></div>
                    </div>

                    <form id="gradeForm">
                        <input type="hidden" name="action" value="grade">
                        <input type="hidden" name="assignment_id" value="<?php echo $assignment_id; ?>">
                        <input type="hidden" id="grade_submission_id" name="submission_id">
                        <input type="hidden" id="grade_student_id" name="student_id">

                        <div class="form-group">
                            <label for="grade">Grade (out of 10)</label>
                            <input type="number" id="grade" name="grade"
                                min="0" max="10"
                                step="0.01" required class="form-control"
                                oninput="updateGradePreview(this.value)">
                            <small class="form-text text-muted">
                                Enter grade on a 0-10 scale.
                            </small>
                        </div>

                        <div id="grade-preview" style="display: none; margin-top: 12px; padding: 12px; background: #f3f4f6; border-radius: 8px;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <span style="color: #6b7280;">Grade:</span>
                                <span id="preview-grade" style="font-size: 1.3rem; font-weight: 700;">-</span>
                                <span style="font-size: 1.3rem;">/10</span>
                                <span id="preview-status" style="margin-left: auto; padding: 4px 12px; border-radius: 12px; font-size: 0.85rem; font-weight: 600;"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Feedback (optional)</label>
                            <textarea id="feedback" name="feedback" rows="5"
                                class="form-control" placeholder="Provide feedback to the student..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">Submit Grade</button>
                    </form>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- STUDENT VIEW -->
        <div class="student-view">
            <div class="submission-status-card">
                <?php if ($mySubmission): ?>
                    <?php if ($mySubmission['grade'] !== null): ?>
                        <div class="status-graded">
                            <div class="status-icon">✅</div>
                            <div class="status-content">
                                <h3>Graded</h3>
                                <div class="grade-display-large">
                                    <?php
                                    $gradeClass = getGradeClass($mySubmission['grade']);
                                    ?>
                                    <div class="normalized-grade">
                                        <span class="<?php echo $gradeClass; ?>">
                                            <?php echo number_format($mySubmission['grade'], 2); ?>/10
                                        </span>
                                        <?php if ($mySubmission['grade'] >= 5): ?>
                                            <span class="pass-indicator">✓ Passing</span>
                                        <?php else: ?>
                                            <span class="fail-indicator">✗ Not Passing</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <p>Submitted: <?php echo date('M d, Y g:i A', strtotime($mySubmission['submitted_at'])); ?></p>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="status-submitted">
                            <div class="status-icon">⏳</div>
                            <div class="status-content">
                                <h3>Awaiting Review</h3>
                                <p>Your submission is pending professor review</p>
                                <p class="submitted-date">Submitted: <?php echo date('M d, Y g:i A', strtotime($mySubmission['submitted_at'])); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php elseif ($isOverdue): ?>
                    <div class="status-overdue">
                        <div class="status-icon">⚠️</div>
                        <div class="status-content">
                            <h3>Overdue</h3>
                            <p>This assignment deadline has passed</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="status-pending">
                        <div class="status-icon">📝</div>
                        <div class="status-content">
                            <h3>Not Submitted</h3>
                            <p>Please submit your work before the deadline</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($mySubmission): ?>
                <div class="submission-view-card" id="submissionViewCard">
                    <h3>Your Submitted Work</h3>

                    <div class="submission-status-display">
                        <div class="status-icon-large <?php echo $mySubmission['file_uploaded'] ? 'success' : 'error'; ?>">
                            <?php echo $mySubmission['file_uploaded'] ? '✓' : '✕'; ?>
                        </div>
                        <h4><?php echo $mySubmission['file_uploaded'] ? 'File Confirmed' : 'No File Confirmed'; ?></h4>
                        <p>Submitted on: <?php echo date('M d, Y g:i A', strtotime($mySubmission['submitted_at'])); ?></p>
                    </div>

                    <?php if ($mySubmission['submission_text']): ?>
                        <div class="submission-text-display">
                            <h4>Your Notes:</h4>
                            <div class="text-content">
                                <?php echo nl2br(htmlspecialchars($mySubmission['submission_text'])); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($mySubmission['feedback']): ?>
                        <div class="feedback-section">
                            <h4>Professor's Feedback</h4>
                            <div class="feedback-content">
                                <?php echo nl2br(htmlspecialchars($mySubmission['feedback'])); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($mySubmission['grade'] === null && !$isOverdue): ?>
                        <button class="btn btn-secondary" onclick="toggleEditMode()">
                            ✏️ Edit Submission
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

         <?php if ((!$mySubmission && !$isOverdue) || ($mySubmission && $mySubmission['grade'] === null && !$isOverdue)): ?>
    <div class="submission-form-card" id="submissionFormCard"
        style="display: <?php echo $mySubmission ? 'none' : 'block'; ?>">

                    <h3><?php echo $mySubmission ? 'Edit Your Submission' : 'Submit Your Work'; ?></h3>

                    <form id="submitAssignmentForm" method="POST">
                        <input type="hidden" name="action" value="submit">
                        <input type="hidden" name="assignment_id" value="<?php echo $assignment_id; ?>">

                        <div class="form-group">
                            <label for="submission_text">Notes (Optional)</label>
                            <textarea class="form-control submission-textarea"
                                id="submission_text"
                                name="submission_text"
                                rows="5"
                                placeholder="Add any notes about your submission (optional)..."><?php echo $mySubmission ? htmlspecialchars($mySubmission['submission_text']) : ''; ?></textarea>
                            <small class="form-hint">You can add notes or comments about your submission here.</small>
                        </div>

                        <div class="checkbox-confirmation">
                            <label class="checkbox-container">
                                <input type="checkbox"
                                    id="file_uploaded"
                                    name="file_uploaded"
                                    value="1"
                                    <?php echo ($mySubmission && $mySubmission['file_uploaded']) ? 'checked' : ''; ?>
                                    required>
                                <span class="checkmark"></span>
                                <span class="checkbox-label-text">✓ I confirm that I have uploaded my assignment file</span>
                            </label>
                            <p class="checkbox-hint">
                                📎 Check this box to confirm you have uploaded your assignment file through the designated method (email, cloud storage, or as instructed by your professor).
                            </p>
                        </div>

                        <div class="form-actions">
                            <?php if ($mySubmission): ?>
                                <button type="button" class="btn btn-secondary" onclick="toggleEditMode()">
                                    Cancel
                                </button>
                            <?php endif; ?>
                            <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                                <span class="btn-icon">✓</span>
                                <?php echo $mySubmission ? 'Update Submission' : 'Submit Assignment'; ?>
                            </button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<script src="<?php echo BASE_URL; ?>/js/assignment-detail.js"></script>

<?php include INCLUDES_PATH . '/dashboard_footer.php'; ?>