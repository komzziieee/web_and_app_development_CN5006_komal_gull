<?php
require_once __DIR__ . '/../init.php';

class Enrollment {
    private $conn;
    private $table = 'enrollments';

    public $id;
    public $student_id;
    public $subject_id;
    public $status;
    public $final_grade;

    public function __construct() {
        $this->conn = getConnection();
    }

    public function __destruct() {
        closeConnection($this->conn);
    }

    public function enroll() {
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->table} (student_id, subject_id, status) VALUES (?, ?, 'active')"
            );
            return $stmt->execute([$this->student_id, $this->subject_id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    
    public function isEnrolled($student_id, $subject_id) {
        $stmt = $this->conn->prepare(
            "SELECT id FROM {$this->table} WHERE student_id = ? AND subject_id = ?"
        );
        $stmt->execute([$student_id, $subject_id]);
        return $stmt->fetch() !== false;
    }


    public function getStudentsBySubject($subject_id) {
        $stmt = $this->conn->prepare(
            "SELECT u.id, u.username, u.email, e.enrollment_date, e.status, e.final_grade
             FROM users u
             INNER JOIN {$this->table} e ON u.id = e.student_id
             WHERE e.subject_id = ?
             ORDER BY u.username"
        );
        $stmt->execute([$subject_id]);
        return $stmt->fetchAll();
    }

    
    public function updateGrade($student_id, $subject_id, $grade) {
        $stmt = $this->conn->prepare(
            "UPDATE {$this->table} SET final_grade = ? WHERE student_id = ? AND subject_id = ?"
        );
        return $stmt->execute([$grade, $student_id, $subject_id]);
    }
}
?>