<?php

require_once __DIR__ . '/../init.php';

AuthController::requireAuth();
$user = AuthController::getCurrentUser();


if ($user['role_id'] != User::ROLE_PROFESSOR) {
    header('Location: subjects.php');
    exit();
}

$response = ['success' => false, 'message' => 'Invalid request.'];
$redirect = 'subjects.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $subject_id = intval($_POST['subject_id'] ?? 0);
    $redirect = "subject-detail.php?id=" . $subject_id;

    if ($action === 'create' && $subject_id > 0) {
        $response = TopicController::createTopic($_POST, $subject_id);
    } elseif ($action === 'update') {
        $topic_id = intval($_POST['topic_id'] ?? 0);
        if ($topic_id > 0) {
            $response = TopicController::updateTopic($_POST, $topic_id);
        }
    } elseif ($action === 'delete') {
        $topic_id = intval($_POST['topic_id'] ?? 0);
        if ($topic_id > 0) {
            $response = TopicController::deleteTopic($topic_id);
        }
    }
}
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}


$_SESSION['message'] = $response['message'];
$_SESSION['message_type'] = $response['success'] ? 'success' : 'error';
header('Location: ' . $redirect);
exit();
?>