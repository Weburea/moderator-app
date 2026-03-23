<?php
include '../db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user']['id'];
$data = json_decode(file_get_contents('php://input'), true);

// CSRF Validation for JSON
if (!isset($data['csrf_token']) || !validateCsrfToken($data['csrf_token'])) {
    echo json_encode(['success' => false, 'message' => 'CSRF token validation failed.']);
    exit();
}

$picked_number = isset($data['pick']) ? (int)$data['pick'] : 0;

if (!$picked_number) {
    echo json_encode(['success' => false, 'message' => 'Invalid pick']);
    exit();
}

// Phase 34: Check if user is on cooldown
$stmt = $conn->prepare("SELECT user_id FROM moderator ORDER BY id DESC LIMIT 1");
$stmt->execute();
$last_mod_res = $stmt->get_result();
$last_mod_id = ($last_mod_res && $last_mod_res->num_rows > 0) ? $last_mod_res->fetch_assoc()['user_id'] : null;
if ($user_id == $last_mod_id) {
    echo json_encode(['success' => false, 'message' => 'You served as moderator last week and are on cooldown.']);
    exit();
}

// 1. Get current active game
$stmt = $conn->prepare("SELECT * FROM game WHERE status = ? ORDER BY id DESC LIMIT 1");
$active_status = 'active';
$stmt->bind_param("s", $active_status);
$stmt->execute();
$res = $stmt->get_result();
$game = $res->fetch_assoc();

if (!$game) {
    echo json_encode(['success' => false, 'message' => 'No active game']);
    exit();
}

$game_id = $game['id'];
$winning_number = $game['winning_number'];

// 2. Check if user already picked
$check_user = $conn->prepare("SELECT id FROM picks WHERE user_id = ?");
$check_user->bind_param("i", $user_id);
$check_user->execute();
if ($check_user->get_result()->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'You have already picked']);
    exit();
}

// 3. Check if card already picked
$check_card = $conn->prepare("SELECT id FROM picks WHERE picked_number = ?");
$check_card->bind_param("i", $picked_number);
$check_card->execute();
if ($check_card->get_result()->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'This card is already taken']);
    exit();
}

// 4. Determine if this is the last pick
// Phase 34: Check if user is on cooldown (exclude them from count)
// Use Prepared Statement for count
if ($last_mod_id) {
    $u_stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE id != ?");
    $u_stmt->bind_param("i", $last_mod_id);
} else {
    $u_stmt = $conn->prepare("SELECT COUNT(*) as count FROM users");
}
$u_stmt->execute();
$user_count = $u_stmt->get_result()->fetch_assoc()['count'];

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM picks");
$stmt->execute();
$p_res = $stmt->get_result();
$pick_count = $p_res->fetch_assoc()['count'];

$is_correct = ($picked_number == $winning_number) ? 1 : 0;
$type = $is_correct ? 'winner' : 'loser';

// Check for last user fallback
if (!$is_correct && $pick_count == $user_count - 1) {
    $is_correct = 1; // Last user automatically wins
    $type = 'default';
}

// 5. Record pick
$stmt = $conn->prepare("INSERT INTO picks (user_id, picked_number, is_correct) VALUES (?, ?, ?)");
$stmt->bind_param("iii", $user_id, $picked_number, $is_correct);

if ($stmt->execute()) {
    if ($is_correct) {
        $upd = $conn->prepare("UPDATE game SET status = 'completed' WHERE id = ?");
        $upd->bind_param("i", $game_id);
        $upd->execute();
        
        $ins = $conn->prepare("INSERT INTO moderator (user_id) VALUES (?)");
        $ins->bind_param("i", $user_id);
        $ins->execute();
        
        // Count users for random range (excluding the moderator who was just picked)
        $u_stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE id != ?");
        $u_stmt->bind_param("i", $user_id);
        $u_stmt->execute();
        $user_count = $u_stmt->get_result()->fetch_assoc()['count'];
        $winning_number = ($user_count > 0) ? rand(1, $user_count) : 1;
        
        $expires_at = (new DateTime())->modify('+7 days')->format('Y-m-d H:i:s');
        $stmt = $conn->prepare("INSERT INTO game (winning_number, status, expires_at) VALUES (?, 'active', ?)");
        $stmt->bind_param("is", $winning_number, $expires_at);
        $stmt->execute();
    }
    echo json_encode(['success' => true, 'type' => $type, 'is_correct' => $is_correct]);
} else {
    echo json_encode(['success' => false, 'message' => 'Pick failed']);
}
?>
