<?php
require_once __DIR__ . '/../init.php';
AuthController::requireAuth();
$user = AuthController::getCurrentUser();
$roleName = User::getRoleName($user['role_id']);

$isProfessor = $user['role_id'] == User::ROLE_PROFESSOR;
$isStudent = $user['role_id'] == User::ROLE_STUDENT;


$subjectModel = new Subject();
$assignmentModel = new Assignment();

$stats = [];
$recentActivity = [];

if ($isStudent) {
    $enrolledSubjects = $subjectModel->getEnrolledSubjects($user['user_id']);
    $enrolledCount = count($enrolledSubjects);
    $assignments = AssignmentController::getStudentAssignments($user['user_id']);

    $pendingAssignments = array_filter($assignments, function($a) {
        return empty($a['submission_id']) && strtotime($a['due_date']) > time();
    });
    $pendingCount = count($pendingAssignments);

    $upcomingAssignments = array_filter($assignments, function($a) {
        $dueTime = strtotime($a['due_date']);
        $now = time();
        $sevenDaysLater = $now + (7 * 24 * 60 * 60);
        return empty($a['submission_id']) && $dueTime > $now && $dueTime <= $sevenDaysLater;
    });
    $upcomingCount = count($upcomingAssignments);

    usort($assignments, function($a, $b) {
        if (!empty($a['submitted_at']) && !empty($b['submitted_at'])) {
            return strtotime($b['submitted_at']) - strtotime($a['submitted_at']);
        }
        return strtotime($b['due_date']) - strtotime($a['due_date']);
    });
    $recentActivity = array_slice($assignments, 0, 5);
    
    $stats = [
        'enrolled_courses' => $enrolledCount,
        'pending_assignments' => $pendingCount,
        'upcoming_assignments' => $upcomingCount,
    ];
    
} else {
    $professorSubjects = $subjectModel->getByProfessor($user['user_id']);
    $coursesCount = count($professorSubjects);
  $totalStudents = StudentController::getTotalStudentsByProfessor($user['user_id']);
    $allAssignments = [];
    foreach ($professorSubjects as $subject) {
        $subjectAssignments = $assignmentModel->getBySubject($subject['id']);
        $allAssignments = array_merge($allAssignments, $subjectAssignments);
    }

    $papersToGrade = 0;
    $ungradedSubmissions = [];
    foreach ($allAssignments as $assignment) {
        $submissions = SubmissionController::getAssignmentSubmissions($assignment['id']);
        foreach ($submissions as $submission) {
            if ($submission['grade'] === null) {
                $papersToGrade++;
                $ungradedSubmissions[] = $submission;
            }
        }
    }
    

    $now = time();
    $oneWeekLater = $now + (7 * 24 * 60 * 60);
    $assignmentsDueThisWeek = array_filter($allAssignments, function($a) use ($now, $oneWeekLater) {
        $dueTime = strtotime($a['due_date']);
        return $dueTime >= $now && $dueTime <= $oneWeekLater;
    });
    $dueSoonCount = count($assignmentsDueThisWeek);

    usort($ungradedSubmissions, function($a, $b) {
        return strtotime($b['submitted_at']) - strtotime($a['submitted_at']);
    });
    $recentActivity = array_slice($ungradedSubmissions, 0, 5);
    
    $stats = [
        'courses_teaching' => $coursesCount,
        'total_students' => $totalStudents,
        'papers_to_grade' => $papersToGrade,
        'assignments_due_soon' => $dueSoonCount
    ];
}

$page_title = 'Dashboard';
$current_page = 'dashboard';
$custom_css = 'dashboard.css';
include INCLUDES_PATH . '/dashboard_header.php';
?>

<div class="dashboard-page">
<div class="user-welcome-wrapper">
    <div class="welcome-container">
        <h1 class="dashboard-title">Welcome back, <?php echo htmlspecialchars($user['username']); ?>! 👋</h1>
        <p class="dashboard-subtitle">
            <?php echo $roleName; ?>
        </p>
    </div>
</div>
  

    <?php if ($isStudent): ?>
        <div class="stats-grid">
            <div class="stat-card stat-primary">
                <div class="stat-icon">📚</div>
                <div class="stat-content">
                    <h3><?php echo $stats['enrolled_courses']; ?></h3>
                    <p>Enrolled Courses</p>
                </div>
                <a href="<?php echo BASE_URL; ?>/views/subject/subjects.php" class="stat-link">View all →</a>
            </div>

            <div class="stat-card stat-warning">
                <div class="stat-icon">📝</div>
                <div class="stat-content">
                    <h3><?php echo $stats['pending_assignments']; ?></h3>
                    <p>Pending Assignments</p>
                </div>
                <a href="<?php echo BASE_URL; ?>/views/assignment/assignments.php" class="stat-link">View all →</a>
            </div>

            <div class="stat-card stat-danger">
                <div class="stat-icon">⏰</div>
                <div class="stat-content">
                    <h3><?php echo $stats['upcoming_assignments']; ?></h3>
                    <p>Due This Week</p>
                </div>
                <a href="<?php echo BASE_URL; ?>/views/assignment/assignments.php" class="stat-link">View all →</a>
            </div>
        </div>

        <div class="activity-section">
            <h2 class="section-title">Recent Activity</h2>
            
            <?php if (empty($recentActivity)): ?>
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <h3>No Recent Activity</h3>
                    <p>Enroll in courses to see assignments and activities here.</p>
                    <a href="<?php echo BASE_URL; ?>/views/subject/browse-subjects.php" class="btn btn-primary">
                        Browse Courses
                    </a>
                </div>
            <?php else: ?>
                <div class="activity-list">
                    <?php foreach ($recentActivity as $activity): ?>
                        <div class="activity-item">
                            <div class="activity-icon">
                                <?php
                                if ($activity['grade'] !== null) {
                                    echo '<span class="status-icon status-graded">✅</span>';
                                } elseif (!empty($activity['submission_id'])) {
                                    echo '<span class="status-icon status-submitted">📤</span>';
                                } elseif (strtotime($activity['due_date']) < time()) {
                                    echo '<span class="status-icon status-overdue">⚠️</span>';
                                } else {
                                    echo '<span class="status-icon status-pending">📝</span>';
                                }
                                ?>
                            </div>
                            <div class="activity-content">
                                <h4><?php echo htmlspecialchars($activity['title']); ?></h4>
                                <p class="activity-meta">
                                    <?php echo htmlspecialchars($activity['subject_code']); ?> - <?php echo htmlspecialchars($activity['subject_title']); ?>
                                </p>
                                <p class="activity-status">
                                    <?php
                                    if ($activity['grade'] !== null) {
                                        echo '<span class="badge badge-success">Graded: ' . number_format($activity['grade'], 2) . '/10</span>';
                                    } elseif (!empty($activity['submission_id'])) {
                                        echo '<span class="badge badge-info">Submitted • Awaiting Grade</span>';
                                    } elseif (strtotime($activity['due_date']) < time()) {
                                        echo '<span class="badge badge-danger">Overdue</span>';
                                    } else {
                                        echo '<span class="badge badge-warning">Due: ' . date('M d, Y', strtotime($activity['due_date'])) . '</span>';
                                    }
                                    ?>
                                </p>
                            </div>
                            <a href="<?php echo BASE_URL; ?>/views/assignment/assignment-detail.php?id=<?php echo $activity['id']; ?>" 
                               class="activity-link">
                                View →
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <div class="stats-grid">
            <div class="stat-card stat-primary">
                <div class="stat-icon">📚</div>
                <div class="stat-content">
                    <h3><?php echo $stats['courses_teaching']; ?></h3>
                    <p>Courses Teaching</p>
                </div>
                <a href="<?php echo BASE_URL; ?>/views/subject/subjects.php" class="stat-link">Manage →</a>
            </div>

            <div class="stat-card stat-info">
                <div class="stat-icon">👥</div>
                <div class="stat-content">
                    <h3><?php echo $stats['total_students']; ?></h3>
                    <p>Total Students</p>
                </div>
                <a href="<?php echo BASE_URL; ?>/views/student/students.php" class="stat-link">View all →</a>
            </div>

            <div class="stat-card stat-warning">
                <div class="stat-icon">📋</div>
                <div class="stat-content">
                    <h3><?php echo $stats['papers_to_grade']; ?></h3>
                    <p>Papers to Grade</p>
                </div>
                <a href="<?php echo BASE_URL; ?>/views/assignment/assignments.php" class="stat-link">Grade now →</a>
            </div>

            <div class="stat-card stat-danger">
                <div class="stat-icon">⏰</div>
                <div class="stat-content">
                    <h3><?php echo $stats['assignments_due_soon']; ?></h3>
                    <p>Due This Week</p>
                </div>
                <a href="<?php echo BASE_URL; ?>/views/assignment/assignments.php" class="stat-link">View all →</a>
            </div>
        </div>

        <div class="activity-section">
            <h2 class="section-title">Recent Submissions Awaiting Grading</h2>
            
            <?php if (empty($recentActivity)): ?>
                <div class="empty-state">
                    <div class="empty-icon">✅</div>
                    <h3>All Caught Up!</h3>
                    <p>No submissions awaiting grading at the moment.</p>
                </div>
            <?php else: ?>
                <div class="activity-list">
                    <?php foreach ($recentActivity as $submission): ?>
                        <div class="activity-item">
                            <div class="activity-icon">
                                <span class="status-icon status-pending">⏳</span>
                            </div>
                            <div class="activity-content">
                                <h4><?php echo htmlspecialchars($submission['username']); ?></h4>
                                <p class="activity-meta">
                                    Submitted: <?php echo date('M d, Y g:i A', strtotime($submission['submitted_at'])); ?>
                                </p>
                                <p class="activity-status">
                                    <span class="badge badge-warning">Awaiting Grade</span>
                                </p>
                            </div>
                            <a href="<?php echo BASE_URL; ?>/views/assignment/assignment-detail.php?id=<?php echo $submission['assignment_id']; ?>" 
                               class="btn btn-sm btn-primary">
                                Grade Now
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>


<?php include INCLUDES_PATH . '/dashboard_footer.php'; ?>