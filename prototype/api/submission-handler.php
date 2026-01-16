<?php
require_once __DIR__ . '/../init.php';

AuthController::requireAuth();
$user = AuthController::getCurrentUser();

$response = ['success' => false, 'message' => 'Invalid request.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'submit') {
        if ($user['role_id'] != User::ROLE_STUDENT) {
            $response = ['success' => false, 'message' => 'Only students can submit assignments.'];
        } else {
            $response = SubmissionController::submitAssignment($_POST, $user['user_id']);
        }
    } 
    elseif ($action === 'grade') {
        if ($user['role_id'] != User::ROLE_PROFESSOR) {
            $response = ['success' => false, 'message' => 'Only professors can grade submissions.'];
        } else {
            $assignment_id = intval($_POST['assignment_id'] ?? 0);
            
            if ($assignment_id) {
                $assignment = new Assignment();
                $assignmentData = $assignment->getById($assignment_id);
                
                if ($assignmentData) {
                    $subject = new Subject();
                    $subjectData = $subject->getById($assignmentData['subject_id']);
                    
                    if ($subjectData && $subjectData['professor_id'] == $user['user_id']) {
                        $response = SubmissionController::gradeSubmission($_POST);
                    } else {
                        $response = ['success' => false, 'message' => 'You do not have permission to grade this submission.'];
                    }
                } else {
                    $response = ['success' => false, 'message' => 'Assignment not found.'];
                }
            } else {
                $response = ['success' => false, 'message' => 'Invalid assignment ID.'];
            }
        }
    }
    elseif ($action === 'delete') {
        if ($user['role_id'] != User::ROLE_STUDENT) {
            $response = ['success' => false, 'message' => 'Access denied.'];
        } else {
            $submission_id = intval($_POST['submission_id'] ?? 0);
            $assignment_id = intval($_POST['assignment_id'] ?? 0);
            $submission = new Submission();
            $submissionData = $submission->getByAssignmentAndStudent($assignment_id, $user['user_id']);
            
            if ($submissionData && $submissionData['id'] == $submission_id) {
                if ($submissionData['grade'] !== null) {
                    $response = ['success' => false, 'message' => 'Cannot delete a graded submission.'];
                } else {
                    $response = SubmissionController::deleteSubmission($submission_id);
                }
            } else {
                $response = ['success' => false, 'message' => 'Submission not found.'];
            }
        }
    }
}

header('Content-Type: application/json');
echo json_encode($response);
exit();
?>