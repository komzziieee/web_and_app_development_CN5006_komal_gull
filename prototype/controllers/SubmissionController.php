<?php
require_once __DIR__ . '/../init.php';
class SubmissionController
{
    public static function submitAssignment($data, $student_id)
    {
        if (empty($data['assignment_id'])) {
            return ['success' => false, 'message' => 'Assignment ID is required.'];
        }
        $fileUploaded = isset($data['file_uploaded']) && $data['file_uploaded'] == '1' ? 1 : 0;
        $assignment_id = intval($data['assignment_id']);
        $assignment = new Assignment();
        $assignmentData = $assignment->getById($assignment_id);

        if (!$assignmentData) {
            return ['success' => false, 'message' => 'Assignment not found.'];
        }
        if (strtotime($assignmentData['due_date']) < time()) {
            return ['success' => false, 'message' => 'Assignment deadline has passed.'];
        }
        $enrollment = new Enrollment();
        if (!$enrollment->isEnrolled($student_id, $assignmentData['subject_id'])) {
            return ['success' => false, 'message' => 'You are not enrolled in this course.'];
        }

        $submission = new Submission();

        if ($submission->hasSubmitted($assignment_id, $student_id)) {
            $existing = $submission->getByAssignmentAndStudent($assignment_id, $student_id);

            $submission->id = $existing['id'];
            $submission->submission_text = trim($data['submission_text'] ?? '');
            $submission->file_uploaded = $fileUploaded;

            if ($submission->update()) {
                return ['success' => true, 'message' => 'Submission updated successfully!'];
            }
            return ['success' => false, 'message' => 'Failed to update submission.'];
        }

        $submission->assignment_id = $assignment_id;
        $submission->student_id = $student_id;
        $submission->submission_text = trim($data['submission_text'] ?? '');
        $submission->file_uploaded = $fileUploaded;

        if ($submission->create()) {
            return ['success' => true, 'message' => 'Assignment submitted successfully!'];
        }

        return ['success' => false, 'message' => 'Failed to submit assignment.'];
    }

    public static function gradeSubmission($data)
    {
        if (empty($data['submission_id'])) {
            return ['success' => false, 'message' => 'Submission ID is required.'];
        }

        if (!isset($data['grade']) || $data['grade'] === '') {
            return ['success' => false, 'message' => 'Grade is required.'];
        }

        $grade = floatval($data['grade']);
        $submission_id = intval($data['submission_id']);
        $assignment_id = intval($data['assignment_id'] ?? 0);
        $student_id = intval($data['student_id'] ?? 0);


        $validation = validateGrade($grade);
        if (!$validation['valid']) {
            return ['success' => false, 'message' => $validation['message']];
        }
        $submission = new Submission();
        $conn = getConnection();

        $query = "SELECT * FROM submissions WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$submission_id]);
        $submissionData = $stmt->fetch();
        closeConnection($conn);

        if (!$submissionData) {
            return ['success' => false, 'message' => 'Submission not found.'];
        }

        $submission->id = $submission_id;
        $submission->assignment_id = $submissionData['assignment_id'];
        $submission->student_id = $submissionData['student_id'];
        $submission->grade = $grade;
        $submission->feedback = htmlspecialchars(trim($data['feedback'] ?? ''));

        if ($submission->grade()) {
            return ['success' => true, 'message' => 'Submission graded successfully!'];
        }

        return ['success' => false, 'message' => 'Failed to grade submission.'];
    }
    public static function deleteSubmission($submission_id)
    {
        $submission = new Submission();

        if ($submission->delete($submission_id)) {
            return ['success' => true, 'message' => 'Submission deleted successfully!'];
        }

        return ['success' => false, 'message' => 'Failed to delete submission.'];
    }


    public static function getSubmission($assignment_id, $student_id)
    {
        $submission = new Submission();
        return $submission->getByAssignmentAndStudent($assignment_id, $student_id);
    }


    public static function getAssignmentSubmissions($assignment_id)
    {
        $submission = new Submission();
        return $submission->getByAssignment($assignment_id);
    }

    public static function getStudentSubmissions($student_id)
    {
        $submission = new Submission();
        return $submission->getByStudent($student_id);
    }
}
