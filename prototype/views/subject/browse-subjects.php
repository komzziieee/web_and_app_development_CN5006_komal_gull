<?php
require_once __DIR__ . '/../../init.php';

AuthController::requireAuth();
$user = AuthController::getCurrentUser();
$roleName = User::getRoleName($user['role_id']);

$subjectModel = new Subject();
$enrollmentModel = new Enrollment();

$isStudent = $user['role_id'] == User::ROLE_STUDENT;


$subjects = $subjectModel->getAll();

$enrolledSubjectIds = [];
if ($isStudent) {
    $enrolledSubjects = $subjectModel->getEnrolledSubjects($user['user_id']);
    $enrolledSubjectIds = array_column($enrolledSubjects, 'id');
}

$page_title = 'Browse Courses';
$current_page = 'browse-subjects';
$custom_css = 'browse-subjects.css';
include INCLUDES_PATH . '/dashboard_header.php';
?>

<div class="browse-subjects-page">
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">
                <?php if ($isStudent): ?>
                    📚 Available Courses
                <?php else: ?>
                    📚 All Courses
                <?php endif; ?>
            </h1>
            <p class="page-subtitle">
                <?php if ($isStudent): ?>
                    Browse and enroll in available courses
                <?php else: ?>
                    Browse all courses in the system
                <?php endif; ?>
            </p>
        </div>
    </div>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?php echo $_SESSION['message_type'] ?? 'info'; ?>">
            <?php
            echo htmlspecialchars($_SESSION['message']);
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
            ?>
        </div>
    <?php endif; ?>

    <?php if (empty($subjects)): ?>
        <div class="empty-state">
            <div class="empty-icon">📚</div>
            <h3>No Courses Available</h3>
            <p>
                <?php if ($isStudent): ?>
                    No courses are available yet. Check back later!
                <?php else: ?>
                    No courses have been created yet. Create your first course to get started!
                <?php endif; ?>
            </p>
            <?php if (!$isStudent): ?>
                <a href="<?php echo BASE_URL; ?>/views/subject/subjects.php" class="btn btn-primary">
                    Create First Course
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="subjects-grid">
            <?php foreach ($subjects as $subject): ?>
                <?php
                $isEnrolled = in_array($subject['id'], $enrolledSubjectIds);
                $studentCount = $subjectModel->getStudentCount($subject['id']);
                ?>

                <div class="subject-card <?php echo $isEnrolled ? 'enrolled' : ''; ?>">
                    <div class="subject-header">
                        <div class="subject-badges">
                            <span class="subject-code"><?php echo htmlspecialchars($subject['code']); ?></span>
                            <?php if ($isEnrolled): ?>
                                <span class="badge-enrolled">✓ Enrolled</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="subject-body">
                        <h3 class="subject-title"><?php echo htmlspecialchars($subject['title']); ?></h3>

                        <p class="subject-description">
                            <?php
                            $description = htmlspecialchars($subject['description']);
                            echo strlen($description) > 150 ? substr($description, 0, 150) . '...' : $description;
                            ?>
                        </p>

                        <div class="subject-meta">
                            <div class="meta-item">
                                <span class="meta-icon">👨‍🏫</span>
                                <span><?php echo htmlspecialchars($subject['professor_name'] ?? 'TBA'); ?></span>
                            </div>
                            <?php if (!$isStudent): ?>
                                <div class="meta-item">
                                    <span class="meta-icon">👥</span>
                                    <span><?php echo $studentCount; ?> student<?php echo $studentCount != 1 ? 's' : ''; ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="subject-footer">
                        <a href="<?php echo BASE_URL; ?>/views/subject/subject-detail.php?id=<?php echo $subject['id']; ?>"
                            class="btn btn-outline">
                            View Details
                        </a>

                        <?php if ($isStudent && !$isEnrolled): ?>
                            <form method="POST" action="<?php echo BASE_URL; ?>/views/subject/subject-detail.php?id=<?php echo $subject['id']; ?>" style="display: inline;">
                                <input type="hidden" name="enroll" value="1">
                                <button type="submit" class="btn btn-primary">
                                    Enroll Now
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>


<?php include INCLUDES_PATH . '/dashboard_footer.php'; ?>