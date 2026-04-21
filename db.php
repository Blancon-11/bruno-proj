<?php
// Database configuration and helper for BLANCON
// Update credentials below if your MySQL uses different user/password
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'blancon';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    // Fail gracefully; pages can handle this by showing an error
    die('Database connection failed: ' . $mysqli->connect_error);
}

/**
 * Check whether a registered number exists in the users table.
 * @param string $reg_number Digits-only registered number
 * @return bool
 */
function user_exists($reg_number) {
    global $mysqli;
    $stmt = $mysqli->prepare('SELECT id FROM users WHERE reg_number = ? LIMIT 1');
    if (! $stmt) return false;
    $stmt->bind_param('s', $reg_number);
    $stmt->execute();
    $stmt->store_result();
    $exists = $stmt->num_rows > 0;
    $stmt->close();
    return $exists;
}

/**
 * Get user ID by registered number.
 * @param string $reg_number
 * @return int|null
 */
function get_user_id($reg_number) {
    global $mysqli;
    $stmt = $mysqli->prepare('SELECT id FROM users WHERE reg_number = ? LIMIT 1');
    if (! $stmt) return null;
    $stmt->bind_param('s', $reg_number);
    $stmt->execute();
    $stmt->bind_result($id);
    if ($stmt->fetch()) {
        $stmt->close();
        return $id;
    }
    $stmt->close();
    return null;
}

/**
 * Get notifications for a user.
 * @param int $user_id
 * @return array
 */
function get_notifications($user_id) {
    global $mysqli;
    $stmt = $mysqli->prepare('SELECT id, message, created_at FROM notifications WHERE user_id = ? ORDER BY created_at DESC');
    if (! $stmt) return [];
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $notifications = [];
    while ($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }
    $stmt->close();
    return $notifications;
}

/**
 * Clear all notifications for a user.
 * @param int $user_id
 * @return bool
 */
function clear_notifications($user_id) {
    global $mysqli;
    $stmt = $mysqli->prepare('DELETE FROM notifications WHERE user_id = ?');
    if (! $stmt) return false;
    $stmt->bind_param('i', $user_id);
    $success = $stmt->execute();
    $stmt->close();
    return $success;
}

?>
