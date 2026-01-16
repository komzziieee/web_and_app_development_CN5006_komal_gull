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
    $subject_id = intval($_POST['subject_id'] ?? 0);
    if ($action === 'create') {
        $response = SubjectController::createSubject($_POST, $user['user_id']);
    } 
    elseif ($action === 'update') {
        if ($subject_id > 0) {
            $response = SubjectController::updateSubject($_POST, $subject_id);
        } else {
            $response = ['success' => false, 'message' => 'Subject ID required'];
        }
    } 
    elseif ($action === 'delete') {
        if ($subject_id > 0) {
            $response = SubjectController::deleteSubject($subject_id);
        } else {
            $response = ['success' => false, 'message' => 'Subject ID required'];
        }
    }
}
header('Content-Type: application/json');
echo json_encode($response);
exit();