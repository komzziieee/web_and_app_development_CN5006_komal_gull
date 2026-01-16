<?php
require_once __DIR__ . '/../init.php';

AuthController::requireAuth();

header('Content-Type: application/json');

if (!isset($_GET['subject_id'])) {
    echo json_encode(['success' => false, 'message' => 'Subject ID required']);
    exit();
}

$subject_id = intval($_GET['subject_id']);
$topics = TopicController::getTopicsBySubject($subject_id);

echo json_encode([
    'success' => true,
    'topics' => $topics
]);
exit();
?>