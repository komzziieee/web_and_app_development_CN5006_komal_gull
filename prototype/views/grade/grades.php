<?php
require_once __DIR__ . '/../../init.php';

AuthController::requireAuth();
$user = AuthController::getCurrentUser();
$roleName = User::getRoleName($user['role_id']);

if ($user['role_id'] != User::ROLE_STUDENT) {
    header('Location: dashboard.php');
    exit();
}

$page_title = 'My Grades';
$current_page = 'grades';
$custom_css = 'grades.css';


$grades = StudentController::getMyGrades($user['user_id']);

include INCLUDES_PATH . '/dashboard_header.php';
?>

<div class="page-header">
    <h1 class="page-title">My Grades</h1>
</div>

<?php if (empty($grades)): ?>
    <div class="empty-state">
        <div class="empty-icon">📊</div>
        <h3>No grades yet</h3>
        <p>Your grades will appear here once your professors post them.</p>
    </div>
<?php else: ?>
    <div class="grades-container">

        <div class="summary-cards">
            <div class="summary-card">
                <div class="summary-icon">📚</div>
                <div class="summary-content">
                    <div class="summary-value"><?php echo count($grades); ?></div>
                    <div class="summary-label">Total Courses</div>
                </div>
            </div>
        </div>

        <div class="grades-table-section">
            <h2 class="section-title">Course Grades</h2>

            <div class="table-responsive">
                <table class="grades-table">
                    <thead>
                        <tr>
                            <th>Course Code</th>
                            <th>Course Title</th>
                            <th>Submissions</th>
                            <th>Final Grade</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($grades as $grade): ?>
                            <tr>
                                <td>
                                    <span class="course-code">
                                        <?php echo htmlspecialchars($grade['subject_code']); ?>
                                    </span>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($grade['subject_title']); ?></strong>
                                </td>
                                <td>
                                    <span class="submission-count">
                                        <?php echo $grade['graded_submissions']; ?> /
                                        <?php echo $grade['total_submissions']; ?> graded
                                    </span>
                                </td>
                                <td>
                                    <?php if ($grade['final_grade'] !== null): ?>
                                        <span class="grade-value <?php echo $grade['grade_class']; ?>">
                                            <?php echo $grade['formatted_grade']; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button onclick="viewCourseDetails(<?php echo $grade['subject_id']; ?>)"
                                        class="btn btn-sm btn-primary">
                                        View Details
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>


<div id="courseDetailsModal" class="modal">
    <div class="modal-overlay"></div>
    <div class="modal-container">
        <div class="modal-header">
            <h3>Course Grade Details</h3>
            <button class="modal-close" onclick="closeModal('courseDetailsModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="loading-spinner">
                <div class="spinner"></div>
                <p>Loading course details...</p>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo BASE_URL; ?>/js/grades.js"></script>

<?php include INCLUDES_PATH . '/dashboard_footer.php'; ?>