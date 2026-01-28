<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['donation_id'])) {
    $donation_id = $_POST['donation_id'];
    $user_id = $_SESSION['user_id'];

    // Count today's claims
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM claims WHERE user_id = ? AND DATE(claimed_at) = CURDATE()");
    $countStmt->execute([$user_id]);
    $claimsToday = $countStmt->fetchColumn();

    if ($claimsToday >= 2) {
        // Limit reached
        header("Location: search.php?claimed=limit");
        exit;
    }

    // Check if already claimed
    $check = $pdo->prepare("SELECT id FROM claims WHERE donation_id = ?");
    $check->execute([$donation_id]);
    if ($check->fetch()) {
        header("Location: search.php?claimed=duplicate");
        exit;
    }

    // Insert new claim
    $stmt = $pdo->prepare("INSERT INTO claims (user_id, donation_id) VALUES (?, ?)");
    $stmt->execute([$user_id, $donation_id]);

    // Auto-delete donation after claim
    $delete = $pdo->prepare("DELETE FROM donations WHERE id = ?");
    $delete->execute([$donation_id]);

    header("Location: search.php?claimed=success");
    exit;
}
?>
