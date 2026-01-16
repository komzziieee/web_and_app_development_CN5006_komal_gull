<?php
require_once __DIR__ . '/../init.php';

header('Content-Type: application/json');

AuthController::requireAuth();
$user = AuthController::getCurrentUser();


if ($user['role_id'] != User::ROLE_STUDENT) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit();
}

$subject_id = intval($_GET['subject_id'] ?? 0);

if ($subject_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid course ID']);
    exit();
}


$result = StudentController::getMyCourseDetails($user['user_id'], $subject_id);

echo json_encode($result);