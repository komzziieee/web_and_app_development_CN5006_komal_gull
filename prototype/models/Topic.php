<?php
require_once __DIR__ . '/../init.php';

class Topic {
    private $conn;
    private $table = 'topics';

    public $id;
    public $subject_id;
    public $title;
    public $description;
    public $order_num;
    public $content;

    public function __construct() {
        $this->conn = getConnection();
    }

    public function __destruct() {
        closeConnection($this->conn);
    }

    public function create() {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (subject_id, title, description, order_num, content) 
             VALUES (?, ?, ?, ?, ?)"
        );
        
        return $stmt->execute([
            $this->subject_id,
            $this->title,
            $this->description,
            $this->order_num,
            $this->content
        ]);
    }

    public function getBySubject($subject_id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->table} WHERE subject_id = ? ORDER BY order_num"
        );
        $stmt->execute([$subject_id]);
        return $stmt->fetchAll();
    }


    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    
    public function update() {
        $stmt = $this->conn->prepare(
            "UPDATE {$this->table} 
             SET title = ?, description = ?, order_num = ?, content = ? 
             WHERE id = ?"
        );
        
        return $stmt->execute([
            $this->title,
            $this->description,
            $this->order_num,
            $this->content,
            $this->id
        ]);
    }

    
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getNextOrderNum($subject_id) {
        $stmt = $this->conn->prepare(
            "SELECT MAX(order_num) as max_order FROM {$this->table} WHERE subject_id = ?"
        );
        $stmt->execute([$subject_id]);
        $result = $stmt->fetch();
        return ($result['max_order'] ?? 0) + 1;
    }
}
?>