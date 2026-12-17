<?php
class Transaction {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function history($userId) {
        $stmt = $this->conn->prepare("SELECT * FROM transactions WHERE user_id=? ORDER BY created_at DESC");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function deposit($userId, $amount, $description = '', $receiptPath = null) {
        if ($amount <= 0) {
            return "Amount must be greater than 0";
        }

        $this->ensureReceiptColumn();
        $this->conn->begin_transaction();
        try {
            $reference = 'DEP' . time() . rand(1000, 9999);
            $status = 'pending';
            $type = 'deposit';
            $stmt = $this->conn->prepare("INSERT INTO transactions (user_id, type, amount, status, reference, description, receipt_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if (!$stmt) {
                throw new Exception("Deposit registration failed");
            }
            $stmt->bind_param("isdssss", $userId, $type, $amount, $status, $reference, $description, $receiptPath);
            $stmt->execute();

            $this->conn->commit();
            return $reference;
        } catch (Exception $e) {
            $this->conn->rollback();
            return $e->getMessage();
        }
    }

    private function ensureReceiptColumn() {
        $result = $this->conn->query("SHOW COLUMNS FROM transactions LIKE 'receipt_path'");
        if ($result && $result->num_rows === 0) {
            $this->conn->query("ALTER TABLE transactions ADD COLUMN receipt_path VARCHAR(255) NULL AFTER description");
        }
    }

    public function withdraw($userId, $amount, $description = '') {
        if ($amount <= 0) {
            return "Amount must be greater than 0";
        }

        $this->conn->begin_transaction();
        try {
            $stmt = $this->conn->prepare("SELECT balance FROM users WHERE id = ?");
            if (!$stmt) {
                throw new Exception("Balance check failed");
            }
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            if (!$result) {
                throw new Exception("User account not found");
            }

            $balance = floatval($result['balance']);
            if ($balance < $amount) {
                throw new Exception("Insufficient funds");
            }

            $stmt = $this->conn->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
            if (!$stmt) {
                throw new Exception("Balance update failed");
            }
            $stmt->bind_param("di", $amount, $userId);
            $stmt->execute();

            $reference = 'WDL' . time() . rand(1000, 9999);
            $status = 'completed';
            $type = 'withdrawal';
            $stmt = $this->conn->prepare("INSERT INTO transactions (user_id, type, amount, status, reference, description) VALUES (?, ?, ?, ?, ?, ?)");
            if (!$stmt) {
                throw new Exception("Withdrawal registration failed");
            }
            $stmt->bind_param("isdsss", $userId, $type, $amount, $status, $reference, $description);
            $stmt->execute();

            $this->conn->commit();
            return $reference;
        } catch (Exception $e) {
            $this->conn->rollback();
            return $e->getMessage();
        }
    }
}
