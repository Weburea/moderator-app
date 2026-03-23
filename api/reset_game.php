<?php
include '../db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// CSRF Validation (Expect token as GET or POST parameter since this is an admin action)
$token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';
if (!validateCsrfToken($token)) {
    echo json_encode(['success' => false, 'message' => 'CSRF token validation failed.']);
    exit();
}

if (!$conn->query("DELETE FROM picks")) {
    // Sanitize error: avoid leaking internal details
    error_log("Database error clearing picks: " . $conn->error);
    echo json_encode(['success' => false, 'message' => 'Internal server error clearing session data.']);
    exit();
}

// Phase 34: Check if user is on cooldown (exclude them from next game range)
$stmt = $conn->prepare("SELECT user_id FROM moderator ORDER BY id DESC LIMIT 1");
$stmt->execute();
$last_mod_res = $stmt->get_result();
$last_mod_id = ($last_mod_res && $last_mod_res->num_rows > 0) ? $last_mod_res->fetch_assoc()['user_id'] : null;

// Use Prepared Statement for count
if ($last_mod_id) {
    $u_stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE id != ?");
    $u_stmt->bind_param("i", $last_mod_id);
} else {
    $u_stmt = $conn->prepare("SELECT COUNT(*) as count FROM users");
}

if (!$u_stmt->execute()) {
    echo json_encode(['success' => false, 'message' => 'Internal server error counting users']);
    exit();
}
$u_row = $u_stmt->get_result()->fetch_assoc();
$user_count = (int)($u_row['count'] ?? 0);

$winning_number = ($user_count > 0) ? rand(1, $user_count) : 1;

// Expiration: 7 days from now
$expires_at = (new DateTime())->modify('+7 days')->format('Y-m-d H:i:s');

// Get all active games to mark as completed (insurance against duplicates)
$stmt = $conn->prepare("UPDATE game SET status = ? WHERE status = ?");
$completed_status = 'completed';
$active_status = 'active';
$stmt->bind_param("ss", $completed_status, $active_status);
$stmt->execute();

// Insert new game
$stmt = $conn->prepare("INSERT INTO game (winning_number, status, expires_at) VALUES (?, 'active', ?)");
if (!$stmt) {
    error_log("Prepare failed: " . $conn->error);
    echo json_encode(['success' => false, 'message' => 'Internal server error creating game.']);
    exit();
}
$stmt->bind_param("is", $winning_number, $expires_at);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Game reset successfully']);
} else {
    error_log("Failed to create new game: " . $stmt->error);
    echo json_encode(['success' => false, 'message' => 'Internal server error finalising game creation.']);
}
?>
