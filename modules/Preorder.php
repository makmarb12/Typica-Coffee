<?php
class Preorder {
    private $conn;
    public function __construct($db) { $this->conn = $db; }
    public function create($uid, $pid, $amount) {
        $this->conn->begin_transaction();
        try {
            $stmt = $this->conn->prepare("SELECT balance FROM users WHERE id=?");
            $stmt->bind_param("i", $uid);
            $stmt->execute();
            $bal = $stmt->get_result()->fetch_assoc()['balance'];
            if ($bal < $amount) throw new Exception("Insufficient balance");

            $stmt = $this->conn->prepare("UPDATE users SET balance=balance-? WHERE id=?");
            $stmt->bind_param("di", $amount, $uid);
            $stmt->execute();

            $stmt = $this->conn->prepare("INSERT INTO preorders (user_id,product_id,amount_reserved,status) VALUES (?,?,?,'active')");
            $stmt->bind_param("iid", $uid, $pid, $amount);
            $stmt->execute();

            $this->conn->commit();
            return "Preorder successful!";
        } catch(Exception $e) {
            $this->conn->rollback();
            return $e->getMessage();
        }
    }
}
?>