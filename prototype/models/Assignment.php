<?php
require_once __DIR__ . '/../init.php';

class Assignment {
    private $conn;
    
    public $id;
    public $subject_id;
    public $topic_id;
    public $title;
    public $description;
    public $due_date;
    public $max_grade;

    public function __construct() {
        $this->conn = getConnection();
    }

    public function getBySubject($subject_id) {
        try {
            $query = "SELECT a.*, t.title as topic_title 
                     FROM assignments a 
                     LEFT JOIN topics t ON a.topic_id = t.id 
                     WHERE a.subject_id = :subject_id 
                     ORDER BY a.due_date DESC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':subject_id', $subject_id);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error fetching assignments: " . $e->getMessage());
            return [];
        }
    }

    public function getByTopic($topic_id) {
        try {
            $query = "SELECT a.*, s.title as subject_title, s.code as subject_code,
                            t.title as topic_title, u.username as professor_name
                     FROM assignments a
                     INNER JOIN subjects s ON a.subject_id = s.id
                     LEFT JOIN topics t ON a.topic_id = t.id
                     INNER JOIN users u ON s.professor_id = u.id
                     WHERE a.topic_id = :topic_id
                     ORDER BY a.due_date DESC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':topic_id', $topic_id);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error fetching assignments by topic: " . $e->getMessage());
            return [];
        }
    }
public function getById($id) {
    try {
        $query = "SELECT a.*, s.title as subject_title, s.code as subject_code,
                        t.title as topic_title, u.username as professor_name
                 FROM assignments a
                 INNER JOIN subjects s ON a.subject_id = s.id
                 LEFT JOIN topics t ON a.topic_id = t.id
                 INNER JOIN users u ON s.professor_id = u.id
                 WHERE a.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching assignment: " . $e->getMessage());
        return null;
    }
}

 public function getStudentAssignments($student_id) {
    try {
        $query = "SELECT a.*, 
                        s.title as subject_title, 
                        s.code as subject_code,
                        t.title as topic_title,
                        sub.id as submission_id, 
                        sub.grade, 
                        sub.submitted_at
                 FROM assignments a
                 INNER JOIN subjects s ON a.subject_id = s.id
                 INNER JOIN enrollments e ON s.id = e.subject_id
                 LEFT JOIN topics t ON a.topic_id = t.id
                 LEFT JOIN submissions sub ON a.id = sub.assignment_id AND sub.student_id = ?
                 WHERE e.student_id = ? AND e.status = 'active'
                 ORDER BY a.due_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$student_id, $student_id]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching student assignments: " . $e->getMessage());
        return [];
    }
}

    public function getProfessorAssignments($professor_id) {
        try {
            $query = "SELECT a.*, s.title as subject_title, s.code as subject_code,
                            t.title as topic_title,
                            COUNT(DISTINCT sub.id) as submission_count,
                            COUNT(DISTINCT CASE WHEN sub.grade IS NOT NULL THEN sub.id END) as graded_count
                     FROM assignments a
                     INNER JOIN subjects s ON a.subject_id = s.id
                     LEFT JOIN topics t ON a.topic_id = t.id
                     LEFT JOIN submissions sub ON a.id = sub.assignment_id
                     WHERE s.professor_id = :professor_id
                     GROUP BY a.id
                     ORDER BY a.due_date DESC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':professor_id', $professor_id);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error fetching professor assignments: " . $e->getMessage());
            return [];
        }
    }

   
public function create() {
    try {
        $query = "INSERT INTO assignments 
                 (subject_id, topic_id, title, description, due_date) 
                 VALUES (:subject_id, :topic_id, :title, :description, :due_date)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':subject_id', $this->subject_id);
        $stmt->bindParam(':topic_id', $this->topic_id);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':due_date', $this->due_date);
        
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error creating assignment: " . $e->getMessage());
        return false;
    }
}

   public function update() {
    try {
        $query = "UPDATE assignments 
                 SET title = :title, 
                     description = :description, 
                     topic_id = :topic_id,
                     due_date = :due_date
                 WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':topic_id', $this->topic_id);
        $stmt->bindParam(':due_date', $this->due_date);
        
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error updating assignment: " . $e->getMessage());
        return false;
    }
}

    public function delete($id) {
        try {
            $query = "DELETE FROM assignments WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error deleting assignment: " . $e->getMessage());
            return false;
        }
    }
public function getSubmissionStats($assignment_id) {
    try {
        $query = "SELECT 
                    COUNT(DISTINCT e.student_id) as total_students,
                    COUNT(DISTINCT sub.id) as total_submissions,
                    COUNT(DISTINCT CASE WHEN sub.grade IS NOT NULL THEN sub.id END) as graded_count,
                    COUNT(DISTINCT CASE WHEN sub.grade IS NULL THEN sub.id END) as pending_count,
                    AVG(sub.grade) as average_grade
                 FROM enrollments e
                 INNER JOIN assignments a ON e.subject_id = a.subject_id
                 LEFT JOIN submissions sub ON a.id = sub.assignment_id AND e.student_id = sub.student_id
                 WHERE a.id = :assignment_id AND e.status = 'active'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':assignment_id', $assignment_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return [
            'total_students' => (int)($result['total_students'] ?? 0),
            'total_submissions' => (int)($result['total_submissions'] ?? 0),
            'graded_count' => (int)($result['graded_count'] ?? 0),
            'pending_count' => (int)($result['pending_count'] ?? 0),
            'average_grade' => $result['average_grade'] ? round($result['average_grade'], 2) : 0
        ];
    } catch (PDOException $e) {
        error_log("Error fetching submission stats: " . $e->getMessage());
        return [
            'total_students' => 0,
            'total_submissions' => 0,
            'graded_count' => 0,
            'pending_count' => 0,
            'average_grade' => 0
        ];
    }
}

}
?>