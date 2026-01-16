<?php


require_once __DIR__ . '/../init.php';

class User {
    private $conn;
    private $table = 'users';

    public $id;
    public $username;
    public $email;
    public $password;
    public $role_id;

    const STUDENT_CODE = 'STUD2025';
    const PROFESSOR_CODE = 'PROF2025';

    const ROLE_STUDENT = 1;
    const ROLE_PROFESSOR = 2;

    public function __construct() {
        $this->conn = getConnection();
    }

    public function __destruct() {
        closeConnection($this->conn);
    }

    public function emailExists($email) {
        $stmt = $this->conn->prepare("SELECT id FROM {$this->table} WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() !== false;
    }

    public function usernameExists($username) {
        $stmt = $this->conn->prepare("SELECT id FROM {$this->table} WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch() !== false;
    }


    public function create() {
    $hashedPassword = password_hash($this->password, PASSWORD_DEFAULT);
    
    $stmt = $this->conn->prepare(
        "INSERT INTO {$this->table} (username, email, password, role_id) 
         VALUES (?, ?, ?, ?)"
    );
    
    if ($stmt->execute([$this->username, $this->email, $hashedPassword, $this->role_id])) {
        $this->id = $this->conn->lastInsertId();
        return true;
    }

    return false;
    }

    public function findByIdentifier($identifier) {
        $stmt = $this->conn->prepare(
            "SELECT id, username, email, password, role_id
             FROM {$this->table} 
             WHERE email = ? OR username = ?"
        );
        
        $stmt->execute([$identifier, $identifier]);
        return $stmt->fetch();
    }


    public function findById($id) {
        $stmt = $this->conn->prepare(
            "SELECT id, username, email, role_id
             FROM {$this->table} 
             WHERE id = ?"
        );
        
        $stmt->execute([$id]);
        return $stmt->fetch();
    }




    
    public static function getRoleName($role_id) {
        switch ($role_id) {
            case self::ROLE_STUDENT:
                return 'Student';
            case self::ROLE_PROFESSOR:
                return 'Professor';
            default:
                return 'Unknown';
        }
    }

  
}
?>