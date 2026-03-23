<?php
include '../db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit();
}

// 1. Fetch the last moderator to exclude them for fairness
$last_mod_query = "SELECT user_id FROM moderator ORDER BY created_at DESC LIMIT 1";
$last_mod_result = $conn->query($last_mod_query);
$last_mod_id = ($last_mod_result && $last_mod_result->num_rows > 0) ? $last_mod_result->fetch_assoc()['user_id'] : 0;

// 2. Select a random user excluding the last moderator
$query = "SELECT id, name, email FROM users WHERE id != ? ORDER BY RAND() LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $last_mod_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    // 3. Save selection to database
    $insert_query = "INSERT INTO moderator (user_id) VALUES (?)";
    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bind_param("i", $user['id']);
    
    if ($insert_stmt->execute()) {
        echo json_encode([
            'success' => true,
            'user' => [
                'name' => $user['name'],
                'email' => $user['email']
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Database error']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'No eligible moderators found']);
}

$stmt->close();
$conn->close();
?>
