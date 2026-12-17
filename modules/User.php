<?php
class User {
    private $conn;
    public function __construct($db) { $this->conn = $db; }
    public function get($id) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>