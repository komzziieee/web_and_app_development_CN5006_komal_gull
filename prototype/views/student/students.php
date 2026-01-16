<?php
require_once __DIR__ . '/../../init.php';

AuthController::requireAuth();
$user = AuthController::getCurrentUser();
$roleName = User::getRoleName($user['role_id']);


if ($user['role_id'] != User::ROLE_PROFESSOR) {
    header('Location: ../dashboard.php');
    exit();
}

$page_title = 'My Students';
$current_page = 'students';
$custom_css = 'students.css';
$custom_js = 'students.js';

$students = StudentController::getStudentsByProfessor($user['user_id']);

include INCLUDES_PATH . '/dashboard_header.php';
?>

<div class="students-page">
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">My Students</h1>
            <p class="page-subtitle">Students enrolled in your courses</p>
        </div>
        <div class="header-actions">
            <input type="text" id="studentSearchInput" class="search-input" placeholder="Search students...">
        </div>
    </div>

    <!-- Overview Card -->
    <div class="overview-cards">
        <div class="overview-card">
            <div class="overview-icon">👥</div>
            <div class="overview-content">
                <h3><?php echo count($students); ?></h3>
                <p>Total Students</p>
            </div>
        </div>
    </div>

    <?php if (empty($students)): ?>
        <div class="empty-state">
            <div class="empty-icon">👥</div>
            <h3>No Students Yet</h3>
            <p>No students are enrolled in your courses yet.</p>
        </div>
    <?php else: ?>
        <div class="table-container">
            <div class="table-responsive">
                <table class="students-table table">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Email</th>
                            <th>Enrolled Courses</th>
                            <th>Average Grade</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td>
                                    <div class="student-name-cell">
                                        <div class="student-avatar">
                                            <?php echo strtoupper(substr($student['username'], 0, 1)); ?>
                                        </div>
                                        <span><?php echo htmlspecialchars($student['username']); ?></span>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($student['email']); ?></td>
                                <td>
                                    <span class="course-count">
                                        <?php echo $student['enrolled_courses']; ?> course<?php echo $student['enrolled_courses'] != 1 ? 's' : ''; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (isset($student['avg_grade']) && $student['avg_grade'] !== null): ?>
                                        <?php 
                                    
                                        $gradeClass = $student['avg_grade'] >= 5 ? 'grade-pass' : 'grade-fail';
                                        ?>
                                        <span class="grade-badge <?php echo $gradeClass; ?>">
                                            <?php echo number_format($student['avg_grade'], 2); ?>/10
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button onclick="viewStudentDetails(<?php echo $student['id']; ?>)" 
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
    <?php endif; ?>
</div>


<div id="studentDetailsModal" class="modal">
    <div class="modal-overlay"></div>
    <div class="modal-container">
        <div class="modal-header">
            <h3>Student Details</h3>
            <button class="modal-close" onclick="closeModal('studentDetailsModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="loading-spinner">
                <div class="spinner"></div>
                <p>Loading student details...</p>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo BASE_URL; ?>/js/students.js"></script>
<?php include INCLUDES_PATH . '/dashboard_footer.php'; ?>