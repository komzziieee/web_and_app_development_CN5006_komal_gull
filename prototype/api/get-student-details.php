<?php
require_once __DIR__ . '/../init.php';

header('Content-Type: application/json');

AuthController::requireAuth();
$user = AuthController::getCurrentUser();

if ($user['role_id'] != User::ROLE_PROFESSOR) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit();
}

$student_id = intval($_GET['student_id'] ?? 0);
if ($student_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid student ID']);
    exit();
}
$result = StudentController::getStudentDetails($student_id, $user['user_id']);
echo json_encode($result);