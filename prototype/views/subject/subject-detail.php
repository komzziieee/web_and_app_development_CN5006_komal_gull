<?php
require_once __DIR__ . '/../../init.php';

AuthController::requireAuth();
$user = AuthController::getCurrentUser();
$roleName = User::getRoleName($user['role_id']);

if (!isset($_GET['id'])) {
    header('Location: subjects.php');
    exit();
}

$subject_id = intval($_GET['id']);
$subjectModel = new Subject();
$subject = $subjectModel->getById($subject_id);

if (!$subject) {
    header('Location: subjects.php');
    exit();
}

$enrollmentModel = new Enrollment();
$isProfessor = $user['role_id'] == User::ROLE_PROFESSOR;
$isStudent = $user['role_id'] == User::ROLE_STUDENT;
$isEnrolled = $enrollmentModel->isEnrolled($user['user_id'], $subject_id);
$isOwnCourse = $isProfessor && $subject['professor_id'] == $user['user_id'];

if ($isProfessor && !$isOwnCourse) {
    $_SESSION['message'] = 'You do not have access to this course.';
    $_SESSION['message_type'] = 'error';
    header('Location: subjects.php');
    exit();
}

$canViewContent = $isOwnCourse || $isEnrolled;


if ($canViewContent) {
    $topics = TopicController::getTopicsBySubject($subject_id);
    $allAssignments = AssignmentController::getAssignmentsBySubject($subject_id);


    $assignmentsByTopic = [];
    $assignmentsWithoutTopic = [];

    foreach ($allAssignments as $assignment) {
        if ($assignment['topic_id']) {
            if (!isset($assignmentsByTopic[$assignment['topic_id']])) {
                $assignmentsByTopic[$assignment['topic_id']] = [];
            }
            $assignmentsByTopic[$assignment['topic_id']][] = $assignment;
        } else {
            $assignmentsWithoutTopic[] = $assignment;
        }
    }
} else {
    $topics = [];
    $allAssignments = [];
    $assignmentsByTopic = [];
    $assignmentsWithoutTopic = [];
}

$enrolledStudents = [];
if ($isProfessor) {
    $enrolledStudents = $subjectModel->getEnrolledStudents($subject_id);
}

$page_title = $subject['title'];
$current_page = 'subjects';
$custom_css = 'subject-detail.css';
include INCLUDES_PATH . '/dashboard_header.php';
?>

<div class="subject-detail-page">
    <div class="page-header">
        <a href="<?php echo $isProfessor ? 'subjects.php' : 'browse-subjects.php'; ?>" class="back-link">
            ← Back to <?php echo $isProfessor ? 'My Courses' : 'Courses'; ?>
        </a>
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

    <div class="subject-detail-header">
        <div class="subject-info">
            <div class="subject-badges">
                <span class="code-badge"><?php echo htmlspecialchars($subject['code']); ?></span>
                <?php if ($isEnrolled && !$isProfessor): ?>
                    <span class="enrolled-badge">✓ Enrolled</span>
                <?php endif; ?>
            </div>

            <h1 class="subject-title"><?php echo htmlspecialchars($subject['title']); ?></h1>

            <div class="subject-meta">
                <div class="meta-item">
                    <span class="meta-icon">👨‍🏫</span>
                    <span>Professor: <?php echo htmlspecialchars($subject['professor_name'] ?? 'TBA'); ?></span>
                </div>
                <?php if ($isProfessor): ?>
                    <div class="meta-item">
                        <span class="meta-icon">👥</span>
                        <span><?php echo count($enrolledStudents); ?> enrolled student<?php echo count($enrolledStudents) != 1 ? 's' : ''; ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($subject['description']): ?>
                <div class="subject-description">
                    <h3>Course Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($subject['description'])); ?></p>
                </div>
            <?php endif; ?>

            <?php if ($isStudent): ?>
                <div class="enrollment-actions">
                    <?php if (!$isEnrolled): ?>
                        <form class="enrollment-form">
                            <input type="hidden" name="action" value="enroll">
                            <input type="hidden" name="subject_id" value="<?php echo $subject_id; ?>">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <span class="btn-icon">✓</span>
                                Enroll in This Course
                            </button>
                        </form>
                        <p class="enrollment-note">
                            💡 Enroll now to access course materials and assignments.
                        </p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!$canViewContent && $isStudent): ?>
        <div class="content-locked">
            <div class="lock-icon">🔒</div>
            <h3>Course Content Locked</h3>
            <p>Enroll in this course to access topics, assignments, and materials.</p>
        </div>
    <?php else: ?>
        <!-- TOPICS SECTION -->
        <div class="content-section">
            <div class="section-header">
                <h2 class="section-title">📖 Course Topics</h2>
                <?php if ($isOwnCourse): ?>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createTopicModal">
                        + Add Topic
                    </button>
                <?php endif; ?>
            </div>

            <?php if (empty($topics)): ?>
                <div class="empty-state-small">
                    <p>No topics have been added yet.</p>
                    <?php if ($isOwnCourse): ?>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTopicModal">
                            Add First Topic
                        </button>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="topics-list">
                    <?php foreach ($topics as $topic): ?>
                        <div class="topic-card">
                            <div class="topic-header">
                                <div class="topic-number"><?php echo $topic['order_num']; ?></div>
                                <div class="topic-info">
                                    <h4><?php echo htmlspecialchars($topic['title']); ?></h4>
                                    <?php if ($topic['description']): ?>
                                        <p><?php echo htmlspecialchars($topic['description']); ?></p>
                                    <?php endif; ?>
                                </div>
                                <?php if ($isOwnCourse): ?>
                                    <div class="topic-actions">
                                        <button onclick='editTopic(<?php echo json_encode($topic); ?>)'
                                            class="btn-icon-small" title="Edit">✏️</button>
                                        
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if ($topic['content'] && ($isEnrolled || $isOwnCourse)): ?>
                                <div class="topic-content">
                                    <button class="btn btn-sm btn-outline"
                                        onclick="toggleTopicContent(<?php echo $topic['id']; ?>)">
                                        View Content
                                    </button>
                                    <div id="content-<?php echo $topic['id']; ?>" class="topic-content-body" style="display: none;">
                                        <?php echo nl2br(htmlspecialchars($topic['content'])); ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- UPDATED: Assignments for this topic -->
                            <?php if (isset($assignmentsByTopic[$topic['id']]) && !empty($assignmentsByTopic[$topic['id']])): ?>
                                <div class="topic-assignments">
                                    <h5 style="font-size: 0.95rem; margin-bottom: 12px; color: #6b7280;">📝 Assignments for this topic:</h5>
                                    <?php foreach ($assignmentsByTopic[$topic['id']] as $assignment): ?>
                                        <?php
                                        $isOverdue = strtotime($assignment['due_date']) < time();
                                        $dueLabel = $isOverdue ? 'Overdue' : 'Due: ' . date('M d, Y', strtotime($assignment['due_date']));

                                        $gradeDisplay = '';
                                        if ($isStudent) {
                                            $mySubmission = SubmissionController::getSubmission($assignment['id'], $user['user_id']);
                                            if ($mySubmission && $mySubmission['grade'] !== null) {
                                                $gradeDisplay = formatGrade($mySubmission['grade']);
                                            }
                                        }
                                        ?>
                                               <div class="mini-assignment-card">
                                            <div>
                                                <strong><?php echo htmlspecialchars($assignment['title']); ?></strong><br>
                                                <small style="color: #6b7280;">
                                                    <span class="<?php echo $isOverdue ? 'text-danger' : ''; ?>"><?php echo $dueLabel; ?></span>
                                                    <?php if ($gradeDisplay): ?>
                                                        • <span class="<?php echo getGradeClass($mySubmission['grade']); ?>">
                                                            Grade: <?php echo $gradeDisplay; ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                            <a href="<?php echo BASE_URL; ?>/views/assignment/assignment-detail.php?id=<?php echo $assignment['id']; ?>"
                                                class="btn btn-sm btn-outline">View</a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- ASSIGNMENTS SECTION (General assignments not linked to topics) -->
        <div class="content-section">
            <div class="section-header">
                <h2 class="section-title">📝 <?php echo empty($topics) ? 'Assignments' : 'General Assignments'; ?></h2>
                <?php if ($isOwnCourse): ?>
                    <a href="<?php echo BASE_URL; ?>/views/assignment/assignments.php?create=1&subject_id=<?php echo $subject_id; ?>"
                        class="btn btn-sm btn-primary">
                        + Create Assignment
                    </a>
                <?php endif; ?>
            </div>

            <?php if (empty($assignmentsWithoutTopic)): ?>
                <div class="empty-state-small">
                    <p>No assignments have been created yet.</p>
                    <?php if ($isOwnCourse): ?>
                        <a href="<?php echo BASE_URL; ?>/views/assignment/assignments.php?create=1&subject_id=<?php echo $subject_id; ?>"
                            class="btn btn-primary">
                            Create First Assignment
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="assignments-list">
                    <?php foreach ($assignmentsWithoutTopic as $assignment): ?>
                        <?php
                        $isOverdue = strtotime($assignment['due_date']) < time();
                        $dueLabel = $isOverdue ? 'Overdue' : 'Due: ' . date('M d, Y', strtotime($assignment['due_date']));

                        $gradeDisplay = '';
                        if ($isStudent) {
                            $mySubmission = SubmissionController::getSubmission($assignment['id'], $user['user_id']);
                            if ($mySubmission && $mySubmission['grade'] !== null) {
                                 $gradeDisplay = formatGrade($mySubmission['grade']);
                            }
                        }
                        ?>
                          <div class="assignment-card">
                            <div class="assignment-info">
                                <h4><?php echo htmlspecialchars($assignment['title']); ?></h4>
                                <p class="assignment-meta">
                                    <span class="<?php echo $isOverdue ? 'text-danger' : 'text-muted'; ?>">
                                        <?php echo $dueLabel; ?>
                                    </span>
                                    <?php if ($gradeDisplay): ?>
                                        <span class="separator">•</span>
                                        <span class="<?php echo getGradeClass($mySubmission['grade']); ?>">
                                            Your Grade: <?php echo $gradeDisplay; ?>
                                        </span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <a href="<?php echo BASE_URL; ?>/views/assignment/assignment-detail.php?id=<?php echo $assignment['id']; ?>"
                                class="btn btn-sm btn-outline">
                                View Details
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($isProfessor && $isOwnCourse): ?>
            <div class="content-section">
                <div class="section-header">
                    <h2 class="section-title">👥 Enrolled Students</h2>
                    <span class="count-badge"><?php echo count($enrolledStudents); ?> student<?php echo count($enrolledStudents) != 1 ? 's' : ''; ?></span>
                </div>

                <?php if (empty($enrolledStudents)): ?>
                    <div class="empty-state-small">
                        <p>No students enrolled yet.</p>
                    </div>
                <?php else: ?>
                    <div class="students-grid">
                        <?php foreach ($enrolledStudents as $student): ?>
                            <div class="student-card">
                                <div class="student-avatar">
                                    <?php echo strtoupper(substr($student['username'], 0, 1)); ?>
                                </div>
                                <div class="student-info">
                                    <h5><?php echo htmlspecialchars($student['username']); ?></h5>
                                    <p><?php echo htmlspecialchars($student['email']); ?></p>
                                    <?php if ($student['final_grade'] !== null): ?>
                                        <span class="grade-badge">Grade: <?php echo number_format($student['final_grade'], 2); ?></span>
                                    <?php else: ?>
                                        <span class="grade-badge pending">Pending</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php if ($isOwnCourse): ?>
    <div class="modal fade" id="createTopicModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="topicModalTitle">Add New Topic</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="topicForm" method="POST" action="<?php echo BASE_URL; ?>/api/topic-handler.php">
                    <input type="hidden" name="subject_id" value="<?php echo $subject_id; ?>">
                    <input type="hidden" id="topic_id" name="topic_id">
                    <input type="hidden" id="topic_action" name="action" value="create">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="topic_title" class="form-label">Title *</label>
                            <input type="text" class="form-control" id="topic_title" name="title" required>
                        </div>

                        <div class="mb-3">
                            <label for="topic_description" class="form-label">Description</label>
                            <textarea class="form-control" id="topic_description" name="description" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="topic_order" class="form-label">Order</label>
                            <input type="number" class="form-control" id="topic_order" name="order_num" min="1" value="1">
                        </div>

                        <div class="mb-3">
                            <label for="topic_content" class="form-label">Content</label>
                            <textarea class="form-control" id="topic_content" name="content" rows="8"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="topicSubmitBtn">Add Topic</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>


<script src="<?php echo BASE_URL; ?>/js/topic-manager.js"></script>

<?php include INCLUDES_PATH . '/dashboard_footer.php'; ?>