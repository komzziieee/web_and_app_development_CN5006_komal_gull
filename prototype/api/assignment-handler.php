<?php
require_once __DIR__ . '/../init.php';

AuthController::requireAuth();
$user = AuthController::getCurrentUser();


if ($user['role_id'] != User::ROLE_PROFESSOR) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit();
}

$response = ['success' => false, 'message' => 'Invalid request.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $assignment_id = intval($_POST['assignment_id'] ?? 0);
    $subject_id = intval($_POST['subject_id'] ?? 0);

    if ($action === 'create') {
        if ($subject_id > 0) {
            $subject = new Subject();
            $subjectData = $subject->getById($subject_id);
            
            if ($subjectData && $subjectData['professor_id'] == $user['user_id']) {
                $response = AssignmentController::createAssignment($_POST, $subject_id);
            } else {
                $response = ['success' => false, 'message' => 'You do not have permission to create assignments for this course.'];
            }
        } else {
            $response = ['success' => false, 'message' => 'Subject ID required'];
        }
    } 
    elseif ($action === 'update') {
        if ($assignment_id > 0) {
            
            if (AssignmentController::canAccessAssignment($assignment_id, $user['user_id'], $user['role_id'])) {
                $response = AssignmentController::updateAssignment($_POST, $assignment_id);
            } else {
                $response = ['success' => false, 'message' => 'You do not have permission to edit this assignment.'];
            }
        } else {
            $response = ['success' => false, 'message' => 'Assignment ID required'];
        }
    } 
    elseif ($action === 'delete') {
        if ($assignment_id > 0) {
            if (AssignmentController::canAccessAssignment($assignment_id, $user['user_id'], $user['role_id'])) {
                $response = AssignmentController::deleteAssignment($assignment_id);
            } else {
                $response = ['success' => false, 'message' => 'You do not have permission to delete this assignment.'];
            }
        } else {
            $response = ['success' => false, 'message' => 'Assignment ID required'];
        }
    }
}

header('Content-Type: application/json');
echo json_encode($response);
exit();
?>