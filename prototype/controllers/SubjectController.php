<?php

require_once __DIR__ . '/../init.php';

class SubjectController
{

    public static function getAllSubjects()
    {
        $subject = new Subject();
        return $subject->getAll();
    }

    public static function getSubjectById($id)
    {
        $subject = new Subject();
        return $subject->getById($id);
    }

    public static function getEnrolledSubjects($student_id)
    {
        $subject = new Subject();
        $subjects = $subject->getEnrolledSubjects($student_id);

        foreach ($subjects as &$subj) {
            if (isset($subj['final_grade']) && $subj['final_grade'] !== null) {
                $subj['is_passing'] = $subj['final_grade'] >= 5;
                $subj['formatted_grade'] = number_format($subj['final_grade'], 2) . '/10';
                $subj['grade_class'] = $subj['final_grade'] >= 5 ? 'grade-pass' : 'grade-fail';
            }
        }

        return $subjects;
    }


    public static function getSubjectsByProfessor($professor_id)
    {
        $subject = new Subject();
        return $subject->getByProfessor($professor_id);
    }

    public static function createSubject($data, $professor_id)
    {
        if (empty($data['title']) || empty($data['code'])) {
            return ['success' => false, 'message' => 'All required fields must be filled.'];
        }

        $subject = new Subject();

        if ($subject->codeExists($data['code'])) {
            return ['success' => false, 'message' => 'Subject code already exists.'];
        }

        $subject->title = htmlspecialchars(trim($data['title']));
        $subject->code = htmlspecialchars(trim($data['code']));
        $subject->description = htmlspecialchars(trim($data['description'] ?? ''));
        $subject->professor_id = $professor_id;

        if ($subject->create()) {
            return ['success' => true, 'message' => 'Subject created successfully!'];
        }

        return ['success' => false, 'message' => 'Failed to create subject.'];
    }


    public static function updateSubject($data, $subject_id)
    {
        if (empty($data['title']) || empty($data['code'])) {
            return ['success' => false, 'message' => 'All required fields must be filled.'];
        }

        $subject = new Subject();

        if ($subject->codeExists($data['code'], $subject_id)) {
            return ['success' => false, 'message' => 'Subject code already exists.'];
        }

        $subject->id = $subject_id;
        $subject->title = htmlspecialchars(trim($data['title']));
        $subject->code = htmlspecialchars(trim($data['code']));
        $subject->description = htmlspecialchars(trim($data['description'] ?? ''));

        if ($subject->update()) {
            return ['success' => true, 'message' => 'Subject updated successfully!'];
        }

        return ['success' => false, 'message' => 'Failed to update subject.'];
    }

    public static function deleteSubject($subject_id)
    {
        $subject = new Subject();

        if ($subject->delete($subject_id)) {
            return ['success' => true, 'message' => 'Subject deleted successfully!'];
        }

        return ['success' => false, 'message' => 'Failed to delete subject.'];
    }

    public static function enrollStudent($student_id, $subject_id)
    {
        $enrollment = new Enrollment();

        if ($enrollment->isEnrolled($student_id, $subject_id)) {
            return ['success' => false, 'message' => 'Already enrolled in this subject.'];
        }

        $enrollment->student_id = $student_id;
        $enrollment->subject_id = $subject_id;

        if ($enrollment->enroll()) {
            return ['success' => true, 'message' => 'Successfully enrolled!'];
        }

        return ['success' => false, 'message' => 'Failed to enroll.'];
    }


    public static function canAccessSubject($student_id, $subject_id)
    {
        $enrollment = new Enrollment();
        return $enrollment->isEnrolled($student_id, $subject_id);
    }
}
