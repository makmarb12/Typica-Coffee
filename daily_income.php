<?php
// Daily Income Script
// Run this script daily to add minor daily income to users with positive balance

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/modules/Transaction.php';

$conn = getDBConnection();
$transaction = new Transaction($conn);

// Get all users with balance > 0
$stmt = $conn->prepare("SELECT id, balance FROM users WHERE balance > 0");
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$incomeRate = 0.001; // 0.1% daily income (minor)
$processed = 0;

foreach ($users as $user) {
    $income = $user['balance'] * $incomeRate;
    if ($income > 0.01) { // Minimum 0.01 ETB
        // Add income to balance
        $stmt = $conn->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
        $stmt->bind_param("di", $income, $user['id']);
        $stmt->execute();

        // Log as transaction
        $reference = 'INC' . time() . rand(1000, 9999);
        $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, status, reference, description) VALUES (?, 'income', ?, 'completed', ?, 'Daily income')");
        $stmt->bind_param("ids", $user['id'], $income, $reference);
        $stmt->execute();

        $processed++;
    }
}

echo "Daily income processed for $processed users.\n";
?>