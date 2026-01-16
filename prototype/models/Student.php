<?php
require_once __DIR__ . '/../init.php';
class Student {
    public static function getById($student_id) {
        $conn = getConnection();
        
        $query = "SELECT id, username, email FROM users WHERE id = ? AND role_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$student_id, User::ROLE_STUDENT]);
        $student = $stmt->fetch();
        
        closeConnection($conn);
        return $student;
    }
    

    public static function getAllWithEnrollmentCount() {
        $conn = getConnection();
        
        $query = "SELECT DISTINCT u.id, u.username, u.email,
                        COUNT(DISTINCT e.id) as enrolled_courses
                 FROM users u
                 LEFT JOIN enrollments e ON u.id = e.student_id
                 WHERE u.role_id = ?
                 GROUP BY u.id, u.username, u.email
                 ORDER BY u.username";
        
        $stmt = $conn->prepare($query);
        $stmt->execute([User::ROLE_STUDENT]);
        $students = $stmt->fetchAll();
        
        closeConnection($conn);
        return $students;
    }

    public static function getEnrolledCourses($student_id) {
    $conn = getConnection();
    $query = "SELECT s.id as subject_id, s.code as subject_code, 
                     s.title as subject_title, e.final_grade,
                     COUNT(a.id) as total_assignments,
                     COUNT(CASE WHEN sub.grade IS NOT NULL THEN 1 END) as graded_assignments
              FROM enrollments e
              INNER JOIN subjects s ON e.subject_id = s.id
              LEFT JOIN assignments a ON s.id = a.subject_id
              LEFT JOIN submissions sub ON a.id = sub.assignment_id AND sub.student_id = e.student_id
              WHERE e.student_id = ? AND e.status = 'active'
              GROUP BY s.id, s.code, s.title, e.final_grade
              ORDER BY s.code";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$student_id]);
    $courses = $stmt->fetchAll();
    
    closeConnection($conn);
    return $courses;
}
    
/**
 * Get assignments and grades for a specific course and student
 */
public static function getCourseAssignments($student_id, $subject_id) {
    $conn = getConnection();
    
    // Removed max_grade from query
    $query = "SELECT a.id, a.title, a.due_date,
                     sub.id as submission_id,
                     sub.grade,
                     sub.submitted_at
              FROM assignments a
              LEFT JOIN submissions sub ON a.id = sub.assignment_id AND sub.student_id = ?
              WHERE a.subject_id = ?
              ORDER BY a.due_date DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$student_id, $subject_id]);
    $assignments = $stmt->fetchAll();
    
    closeConnection($conn);
    return $assignments;
}
    
// Calculate GPA from final_grade in enrollments (already 0-10 scale)
public static function calculateGPA($student_id) {
    
    try {
        $conn = getConnection();
        $query = "SELECT AVG(final_grade) as gpa
                  FROM enrollments
                  WHERE student_id = ? AND final_grade IS NOT NULL AND status = 'active'";
        
        $stmt = $conn->prepare($query);
        $stmt->execute([$student_id]);
        $result = $stmt->fetch();
        
        $gpa = $result && $result['gpa'] ? round($result['gpa'], 2) : null;
        
       
        
        closeConnection($conn);
        return $gpa;
    } catch (PDOException $e) {
       
        throw $e;
    }
}

      public static function getStudentGrades($student_id) {
    $conn = getConnection();
    
    $query = "SELECT 
                s.id as subject_id,
                s.code as subject_code,
                s.title as subject_title,
                e.final_grade,
                COUNT(DISTINCT a.id) as total_submissions,
                COUNT(DISTINCT CASE WHEN sub.grade IS NOT NULL THEN sub.id END) as graded_submissions
              FROM enrollments e
              INNER JOIN subjects s ON e.subject_id = s.id
              LEFT JOIN assignments a ON s.id = a.subject_id
              LEFT JOIN submissions sub ON a.id = sub.assignment_id AND sub.student_id = ?
              WHERE e.student_id = ? AND e.status = 'active'
              GROUP BY s.id, s.code, s.title, e.final_grade
              ORDER BY s.code";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$student_id, $student_id]);
    $grades = $stmt->fetchAll();
    
    closeConnection($conn);
    return $grades;
}
    

// Get course info and final grade
public static function getCourseDetails($student_id, $subject_id) {
    $conn = getConnection();
    
    
    $query = "SELECT s.id, s.code, s.title, e.final_grade
              FROM subjects s
              INNER JOIN enrollments e ON s.id = e.subject_id
              WHERE s.id = ? AND e.student_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$subject_id, $student_id]);
    $course = $stmt->fetch();

    if (!$course) {
        closeConnection($conn);
        return null;
    }
    $query = "SELECT a.id, a.title, a.due_date,
                     sub.id as submission_id,
                     sub.grade,
                     sub.submitted_at
              FROM assignments a
              LEFT JOIN submissions sub ON a.id = sub.assignment_id AND sub.student_id = ?
              WHERE a.subject_id = ?
              ORDER BY a.due_date DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute([$student_id, $subject_id]);
    $assignments = $stmt->fetchAll();

    
    $graded_count = 0;
    foreach ($assignments as $assignment) {
        if ($assignment['grade'] !== null) {
            $graded_count++;
        }
    }

    $course['assignments'] = $assignments;
    $course['graded_count'] = $graded_count;

    closeConnection($conn);
    return $course;
}
    
}