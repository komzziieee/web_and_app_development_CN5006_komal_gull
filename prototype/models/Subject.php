<?php
require_once __DIR__ . '/../init.php';

class Subject
{
    private $conn;
    private $table = 'subjects';

    public $id;
    public $title;
    public $code;
    public $description;
    public $professor_id;

    public function __construct()
    {
        $this->conn = getConnection();
    }

    public function __destruct()
    {
        closeConnection($this->conn);
    }


    public function create()
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (title, code, description, professor_id) 
     VALUES (?, ?, ?, ?)"
        );

        return $stmt->execute([
            $this->title,
            $this->code,
            $this->description,
            $this->professor_id
        ]);
    }

    public function getAll()
    {
        $stmt = $this->conn->query(
            "SELECT s.*, u.username as professor_name 
             FROM {$this->table} s 
             LEFT JOIN users u ON s.professor_id = u.id 
             ORDER BY s.title"
        );
        return $stmt->fetchAll();
    }


    public function getByProfessor($professor_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->table} WHERE professor_id = ? ORDER BY title"
        );
        $stmt->execute([$professor_id]);
        return $stmt->fetchAll();
    }

    public function getEnrolledSubjects($student_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT s.*, u.username as professor_name, e.status, e.final_grade
             FROM {$this->table} s
             INNER JOIN enrollments e ON s.id = e.subject_id
             LEFT JOIN users u ON s.professor_id = u.id
             WHERE e.student_id = ?
             ORDER BY s.title"
        );
        $stmt->execute([$student_id]);
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT s.*, u.username as professor_name 
             FROM {$this->table} s 
             LEFT JOIN users u ON s.professor_id = u.id 
             WHERE s.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function update()
    {
        $stmt = $this->conn->prepare(
            "UPDATE {$this->table} 
     SET title = ?, code = ?, description = ? 
     WHERE id = ?"
        );

        return $stmt->execute([
            $this->title,
            $this->code,
            $this->description,
            $this->id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Check if code exists
    public function codeExists($code, $exclude_id = null)
    {
        if ($exclude_id) {
            $stmt = $this->conn->prepare("SELECT id FROM {$this->table} WHERE code = ? AND id != ?");
            $stmt->execute([$code, $exclude_id]);
        } else {
            $stmt = $this->conn->prepare("SELECT id FROM {$this->table} WHERE code = ?");
            $stmt->execute([$code]);
        }
        return $stmt->fetch() !== false;
    }

    // Get student count for subject
    public function getStudentCount($subject_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) as count FROM enrollments WHERE subject_id = ? AND status = 'active'"
        );
        $stmt->execute([$subject_id]);
        $result = $stmt->fetch();
        return $result['count'];
    }
    /**
     * Get enrolled students for a subject (for professors)
     */
    public function getEnrolledStudents($subject_id)
    {
        try {
            $query = "SELECT u.id, u.username, u.email,
                        e.enrollment_date, e.status, e.final_grade
                 FROM users u
                 INNER JOIN enrollments e ON u.id = e.student_id
                 WHERE e.subject_id = :subject_id
                 AND u.role_id = 1
                 ORDER BY u.username";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':subject_id', $subject_id);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error getting enrolled students: " . $e->getMessage());
            return [];
        }
    }
}
