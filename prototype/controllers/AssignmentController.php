<?php
require_once __DIR__ . '/../init.php';

class AssignmentController {

    public static function getAssignmentsBySubject($subject_id) {
        $assignment = new Assignment();
        return $assignment->getBySubject($subject_id);
    }

    // NEW METHOD: Get assignments by topic
    public static function getAssignmentsByTopic($topic_id) {
        $assignment = new Assignment();
        return $assignment->getByTopic($topic_id);
    }

    public static function getAssignmentById($id) {
        $assignment = new Assignment();
        return $assignment->getById($id);
    }

    public static function getStudentAssignments($student_id) {
        $assignment = new Assignment();
        return $assignment->getStudentAssignments($student_id);
    }

    public static function getProfessorAssignments($professor_id) {
        $assignment = new Assignment();
        return $assignment->getProfessorAssignments($professor_id);
    }

    public static function createAssignment($data, $subject_id) {
    if (empty($data['title']) || empty($data['due_date'])) {
        return ['success' => false, 'message' => 'Title and due date are required.'];
    }

    if (strtotime($data['due_date']) < time()) {
        return ['success' => false, 'message' => 'Due date must be in the future.'];
    }

    $assignment = new Assignment();
    $assignment->subject_id = $subject_id;
    $assignment->topic_id = !empty($data['topic_id']) ? intval($data['topic_id']) : null;
    $assignment->title = htmlspecialchars(trim($data['title']));
    $assignment->description = htmlspecialchars(trim($data['description'] ?? ''));
    $assignment->due_date = $data['due_date'];

    if ($assignment->create()) {
        return ['success' => true, 'message' => 'Assignment created successfully!'];
    }

    return ['success' => false, 'message' => 'Failed to create assignment.'];
}

    public static function updateAssignment($data, $assignment_id) {
    if (empty($data['title']) || empty($data['due_date'])) {
        return ['success' => false, 'message' => 'Title and due date are required.'];
    }

    $assignment = new Assignment();
    $assignment->id = $assignment_id;
    $assignment->topic_id = !empty($data['topic_id']) ? intval($data['topic_id']) : null;
    $assignment->title = htmlspecialchars(trim($data['title']));
    $assignment->description = htmlspecialchars(trim($data['description'] ?? ''));
    $assignment->due_date = $data['due_date'];

    if ($assignment->update()) {
        return ['success' => true, 'message' => 'Assignment updated successfully!'];
    }

    return ['success' => false, 'message' => 'Failed to update assignment.'];
}

    public static function deleteAssignment($assignment_id) {
        $assignment = new Assignment();
        
        if ($assignment->delete($assignment_id)) {
            return ['success' => true, 'message' => 'Assignment deleted successfully!'];
        }
        
        return ['success' => false, 'message' => 'Failed to delete assignment.'];
    }

 public static function getSubmissionStats($assignment_id) {
    $assignment = new Assignment();
    $stats = $assignment->getSubmissionStats($assignment_id);
    
    return $stats;
}
    public static function canAccessAssignment($assignment_id, $user_id, $role_id) {
        $assignment = new Assignment();
        $assignmentData = $assignment->getById($assignment_id);
        
        if (!$assignmentData) {
            return false;
        }

        if ($role_id == User::ROLE_PROFESSOR) {
            $subject = new Subject();
            $subjectData = $subject->getById($assignmentData['subject_id']);
            return $subjectData && $subjectData['professor_id'] == $user_id;
        } else {
            $enrollment = new Enrollment();
            return $enrollment->isEnrolled($user_id, $assignmentData['subject_id']);
        }
    }
}
?>