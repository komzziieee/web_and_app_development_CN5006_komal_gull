<?php
require_once __DIR__ . '/../init.php';

class StudentController
{
 
    public static function getStudentsByProfessor($professor_id)
    {
        try {
            $conn = getConnection();
            $query = "SELECT DISTINCT 
                    u.id, 
                    u.username, 
                    u.email,
                    COUNT(DISTINCT e.subject_id) as enrolled_courses,
                    AVG(e.final_grade) as avg_grade
                 FROM users u
                 INNER JOIN enrollments e ON u.id = e.student_id
                 INNER JOIN subjects s ON e.subject_id = s.id
                 WHERE u.role_id = ? 
                 AND s.professor_id = ?
                 AND e.status = 'active'
                 GROUP BY u.id, u.username, u.email
                 ORDER BY u.username";

            $stmt = $conn->prepare($query);
            $stmt->execute([User::ROLE_STUDENT, $professor_id]);
            $students = $stmt->fetchAll();

            closeConnection($conn);
            return $students;
        } catch (Exception $e) {
            error_log("Error getting professor's students: " . $e->getMessage());
            return [];
        }
    }
public static function getTotalStudentsByProfessor($professor_id)
{
    try {
        $conn = getConnection();
        
        $query = "SELECT COUNT(DISTINCT e.student_id) as total_students
                  FROM enrollments e
                  INNER JOIN subjects s ON e.subject_id = s.id
                  WHERE s.professor_id = ? AND e.status = 'active'";
        
        $stmt = $conn->prepare($query);
        $stmt->execute([$professor_id]);
        $result = $stmt->fetch();
        
        closeConnection($conn);
        return $result['total_students'] ?? 0;
        
    } catch (Exception $e) {
        error_log("Error getting total students count: " . $e->getMessage());
        return 0;
    }
}
    public static function getStudentDetails($student_id, $professor_id = null)
    {
        try {
            $student = Student::getById($student_id);

            if (!$student) {
                return ['success' => false, 'message' => 'Student not found'];
            }
            if ($professor_id !== null) {
                $conn = getConnection();
                $query = "SELECT COUNT(*) as has_access
                     FROM enrollments e
                     INNER JOIN subjects s ON e.subject_id = s.id
                     WHERE e.student_id = ? AND s.professor_id = ?";
                $stmt = $conn->prepare($query);
                $stmt->execute([$student_id, $professor_id]);
                $result = $stmt->fetch();
                closeConnection($conn);

                if ($result['has_access'] == 0) {
                    return ['success' => false, 'message' => 'You do not have access to this student'];
                }
            }

            $courses = Student::getEnrolledCourses($student_id);

            // Filter courses to only show professor's courses if professor_id provided
            if ($professor_id !== null) {
                $conn = getConnection();
                $query = "SELECT id FROM subjects WHERE professor_id = ?";
                $stmt = $conn->prepare($query);
                $stmt->execute([$professor_id]);
                $professorSubjectIds = array_column($stmt->fetchAll(), 'id');
                closeConnection($conn);

                $courses = array_filter($courses, function ($course) use ($professorSubjectIds) {
                    return in_array($course['subject_id'], $professorSubjectIds);
                });
            }

            foreach ($courses as &$course) {
                $course['assignments'] = Student::getCourseAssignments($student_id, $course['subject_id']);

                if (isset($course['final_grade']) && $course['final_grade'] !== null) {
                    $course['is_passing'] = ($course['final_grade'] >= 5);
                    $course['formatted_grade'] = number_format($course['final_grade'], 2) . '/10';
                    $course['grade_class'] = ($course['final_grade'] >= 5) ? 'grade-pass' : 'grade-fail';
                }

                if (isset($course['assignments'])) {
                    foreach ($course['assignments'] as &$assignment) {
                        if ($assignment['grade'] !== null) {
                            $assignment['formatted_grade'] = number_format($assignment['grade'], 2) . '/10';
                            $assignment['is_passing'] = ($assignment['grade'] >= 5);
                            $assignment['grade_class'] = ($assignment['grade'] >= 5) ? 'grade-pass' : 'grade-fail';
                        }
                    }
                }
            }

            $gpa = Student::calculateGPA($student_id);

            return [
                'success' => true,
                'student' => [
                    'id' => $student['id'],
                    'username' => $student['username'],
                    'email' => $student['email'],
                    'gpa' => $gpa,
                    'courses' => array_values($courses)
                ]
            ];
        } catch (PDOException $e) {
            error_log("PDO Error getting student details: " . $e->getMessage());
            return ['success' => false, 'message' => 'Database error'];
        } catch (Error $e) {
            error_log("Fatal error getting student details: " . $e->getMessage());
            return ['success' => false, 'message' => 'Fatal error occurred'];
        } catch (Exception $e) {
            error_log("Error getting student details: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error retrieving student details'];
        }
    }




    public static function getAllStudents()
    {
        try {
            return Student::getAllWithEnrollmentCount();
        } catch (Exception $e) {
            error_log("Error getting students: " . $e->getMessage());
            return [];
        }
    }


    public static function getMyGrades($student_id)
    {
        try {
            $grades = Student::getStudentGrades($student_id);

            foreach ($grades as &$grade) {
                if ($grade['final_grade'] !== null) {
                    $grade['is_passing'] = isGradePassing($grade['final_grade']);
                    $grade['formatted_grade'] = formatGrade($grade['final_grade']);
                    $grade['grade_class'] = getGradeClass($grade['final_grade']);
                }
            }

            return $grades;
        } catch (Exception $e) {
            error_log("Error getting student grades: " . $e->getMessage());
            return [];
        }
    }

    public static function getMyCourseDetails($student_id, $subject_id)
    {
        try {
            $course = Student::getCourseDetails($student_id, $subject_id);

            if (!$course) {
                return ['success' => false, 'message' => 'Course not found or you are not enrolled'];
            }

            if (isset($course['assignments'])) {
                foreach ($course['assignments'] as &$assignment) {
                    if ($assignment['grade'] !== null) {
                        $assignment['formatted_grade'] = formatGrade($assignment['grade']);
                        $assignment['is_passing'] = isGradePassing($assignment['grade']);
                        $assignment['grade_class'] = getGradeClass($assignment['grade']);
                    }
                }
            }

            if (isset($course['final_grade']) && $course['final_grade'] !== null) {
                $course['is_passing'] = isGradePassing($course['final_grade']);
                $course['formatted_grade'] = formatGrade($course['final_grade']);
                $course['grade_class'] = getGradeClass($course['final_grade']);
            }

            return ['success' => true, 'course' => $course];
        } catch (Exception $e) {
            error_log("Error getting course details: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error retrieving course details'];
        }
    }

    public static function calculateGPA($student_id, $detailed = false)
    {
        try {
            return Student::calculateGPA($student_id, $detailed);
        } catch (Exception $e) {
            error_log("Error calculating GPA: " . $e->getMessage());
            return $detailed ? [
                'gpa' => 0,
                'total_credits' => 0,
                'passed_credits' => 0,
                'failed_courses' => 0,
                'details' => []
            ] : 0;
        }
    }
}
