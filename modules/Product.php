<?php
class Product {
    private $conn;
    public function __construct($db) { $this->conn = $db; }
    public function all() {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE status='active' ORDER BY price ASC");
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>