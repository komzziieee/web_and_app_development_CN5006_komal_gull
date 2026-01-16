<?php


require_once __DIR__ . '/../init.php';

class Submission
{
    private $conn;
    private $table = 'submissions';

    public $id;
    public $assignment_id;
    public $student_id;
    public $submission_text;
    public $file_uploaded;  // 0 or 1 (checkbox)
    public $grade;
    public $feedback;

    public function __construct()
    {
        $this->conn = getConnection();
    }

    public function __destruct()
    {
        closeConnection($this->conn);
    }

    /**
     * Get submission by assignment and student
     */
    public function getByAssignmentAndStudent($assignment_id, $student_id)
    {
        try {
            $query = "SELECT s.*, u.username, u.email,
                a.title as assignment_title
         FROM {$this->table} s
                     INNER JOIN users u ON s.student_id = u.id
                     INNER JOIN assignments a ON s.assignment_id = a.id
                     WHERE s.assignment_id = :assignment_id 
                     AND s.student_id = :student_id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':assignment_id', $assignment_id);
            $stmt->bindParam(':student_id', $student_id);
            $stmt->execute();

            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error fetching submission: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Get all submissions for an assignment
     */
    public function getByAssignment($assignment_id)
    {
        try {
            $query = "SELECT s.*, u.username, u.email
                     FROM {$this->table} s
                     INNER JOIN users u ON s.student_id = u.id
                     WHERE s.assignment_id = :assignment_id
                     ORDER BY s.submitted_at DESC";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':assignment_id', $assignment_id);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error fetching submissions: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get all submissions by a student
     */
    public function getByStudent($student_id)
    {
        try {
           $query = "SELECT s.*, a.title as assignment_title,
                a.due_date, sub.title as subject_title, sub.code as subject_code
         FROM {$this->table} s
                     INNER JOIN assignments a ON s.assignment_id = a.id
                     INNER JOIN subjects sub ON a.subject_id = sub.id
                     WHERE s.student_id = :student_id
                     ORDER BY s.submitted_at DESC";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':student_id', $student_id);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error fetching student submissions: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Create new submission with checkbox
     */
    public function create()
    {
        try {
            $query = "INSERT INTO {$this->table}
                     (assignment_id, student_id, submission_text, file_uploaded) 
                     VALUES (:assignment_id, :student_id, :submission_text, :file_uploaded)";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':assignment_id', $this->assignment_id);
            $stmt->bindParam(':student_id', $this->student_id);
            $stmt->bindParam(':submission_text', $this->submission_text);
            $stmt->bindParam(':file_uploaded', $this->file_uploaded);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error creating submission: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update existing submission with checkbox
     */
    public function update()
    {
        try {
            $query = "UPDATE {$this->table}
                     SET submission_text = :submission_text,
                         file_uploaded = :file_uploaded,
                         updated_at = CURRENT_TIMESTAMP
                     WHERE id = :id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':id', $this->id);
            $stmt->bindParam(':submission_text', $this->submission_text);
            $stmt->bindParam(':file_uploaded', $this->file_uploaded);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error updating submission: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Grade submission
     */
    public function grade()
    {
        try {
            $query = "UPDATE {$this->table}
                     SET grade = :grade,
                         feedback = :feedback,
                         graded_at = CURRENT_TIMESTAMP
                     WHERE id = :id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':id', $this->id);
            $stmt->bindParam(':grade', $this->grade);
            $stmt->bindParam(':feedback', $this->feedback);

            if ($stmt->execute()) {
                // Update enrollment grade
                $this->updateEnrollmentGrade();
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Error grading submission: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update enrollment grade (average of all graded assignments)
     */
    private function updateEnrollmentGrade()
    {
        try {
            $query = "SELECT subject_id FROM assignments WHERE id = :assignment_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':assignment_id', $this->assignment_id);
            $stmt->execute();
            $result = $stmt->fetch();

            if (!$result) return false;
            $subject_id = $result['subject_id'];

            // Get all grades (already 0-10 scale)
            $query = "SELECT s.grade
                 FROM {$this->table} s
                 INNER JOIN assignments a ON s.assignment_id = a.id
                 WHERE a.subject_id = :subject_id 
                 AND s.student_id = :student_id 
                 AND s.grade IS NOT NULL";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':subject_id', $subject_id);
            $stmt->bindParam(':student_id', $this->student_id);
            $stmt->execute();
            $grades = $stmt->fetchAll(PDO::FETCH_COLUMN);

            if (empty($grades)) {
                return true;
            }

            // Simple average (no normalization needed)
            $averageGrade = array_sum($grades) / count($grades);

            $query = "UPDATE enrollments 
                 SET final_grade = :grade 
                 WHERE student_id = :student_id 
                 AND subject_id = :subject_id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':grade', $averageGrade);
            $stmt->bindParam(':student_id', $this->student_id);
            $stmt->bindParam(':subject_id', $subject_id);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error updating enrollment grade: " . $e->getMessage());
            return false;
        }
    }
    public function delete($id)
    {
        try {
            $query = "DELETE FROM {$this->table} WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error deleting submission: " . $e->getMessage());
            return false;
        }
    }

    public function hasSubmitted($assignment_id, $student_id)
    {
        try {
            $query = "SELECT COUNT(*) as count 
                     FROM {$this->table}
                     WHERE assignment_id = :assignment_id 
                     AND student_id = :student_id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':assignment_id', $assignment_id);
            $stmt->bindParam(':student_id', $student_id);
            $stmt->execute();

            $result = $stmt->fetch();
            return $result['count'] > 0;
        } catch (PDOException $e) {
            error_log("Error checking submission: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get student grades for all subjects
     */
    public function getStudentGrades($student_id)
    {
        try {
            $query = "SELECT 
                    s.id as subject_id,
                    s.title as subject_title,
                    s.code as subject_code,
                    e.final_grade,
                    e.status,
                    COUNT(sub.id) as total_submissions,
                    COUNT(CASE WHEN sub.grade IS NOT NULL THEN 1 END) as graded_submissions,
                    AVG(sub.grade) as calculated_average
                 FROM enrollments e
                 INNER JOIN subjects s ON e.subject_id = s.id
                 LEFT JOIN assignments a ON s.id = a.subject_id
                 LEFT JOIN {$this->table} sub ON a.id = sub.assignment_id AND sub.student_id = e.student_id
                 WHERE e.student_id = :student_id
                 GROUP BY s.id, e.id
                 ORDER BY s.code";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':student_id', $student_id);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error fetching student grades: " . $e->getMessage());
            return [];
        }
    }
}
