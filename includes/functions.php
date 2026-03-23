<?php
/**
 * Moderator App - Central Functions
 */

/**
 * Generate CSRF Token
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF Token
 */
function validateCsrfToken($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    return true;
}

/**
 * Weekly Game Reset Logic
 * Checks if an active game exists and is valid. If not, resets the game.
 */
function checkAndResetGame($conn) {
    // 1. Check if an active game exists
    $active_res = $conn->query("SELECT * FROM game WHERE status = 'active' LIMIT 1");
    $active_game = ($active_res) ? $active_res->fetch_assoc() : null;
    
    $now = new DateTime();
    $needs_reset = false;
    
    if (!$active_game) {
        $needs_reset = true;
    } else {
        if (empty($active_game['expires_at'])) {
            $needs_reset = true;
        } else {
            $expires = new DateTime($active_game['expires_at']);
            if ($now > $expires) {
                $needs_reset = true;
            }
        }
    }
    
    if ($needs_reset) {
        // Clear picks
        $conn->query("DELETE FROM picks");
        
        // Count users for random range
        $u_res = $conn->query("SELECT COUNT(*) as count FROM users");
        $u_row = ($u_res) ? $u_res->fetch_assoc() : ['count' => 0];
        $user_count = $u_row['count'] ?: 0;
        
        $winning_number = ($user_count > 0) ? rand(1, $user_count) : 1;
        
        // Expiration: 7 days from now
        $expires_at = (new DateTime())->modify('+7 days')->format('Y-m-d H:i:s');
        
        // Close old active games if any
        $conn->query("UPDATE game SET status = 'completed' WHERE status = 'active'");
        
        // Insert new game
        $stmt = $conn->prepare("INSERT INTO game (winning_number, status, expires_at) VALUES (?, 'active', ?)");
        if ($stmt) {
            $stmt->bind_param("is", $winning_number, $expires_at);
            $stmt->execute();
        } else {
            // Log error or handle gracefully - fallback removed as it was unsafe and unlikely to be needed if first prepare fails
            error_log("Failed to prepare game insert: " . $conn->error);
        }
        
        return true; // Reset performed
    }
    
    return false;
}
?>
