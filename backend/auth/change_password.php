<?php
session_start();
require __DIR__ . '/../config/database.php';

// Ensure user is logged in
if (empty($_SESSION['user_id'])) {
    header('Location: ../../public/login.php');
    exit;
}

// Verify CSRF token
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    header('Location: ../../public/profile.php?error=' . urlencode('Invalid security token'));
    exit;
}

$userId = (int)$_SESSION['user_id'];
$currentPassword = $_POST['current_password'] ?? '';
$newPassword = $_POST['new_password'] ?? '';

if (!$currentPassword || !$newPassword) {
    header('Location: ../../public/profile.php?error=' . urlencode('All fields are required'));
    exit;
}

if (strlen($newPassword) < 6) {
    header('Location: ../../public/profile.php?error=' . urlencode('New password must be at least 6 characters'));
    exit;
}

// Verify current password
$stmt = $conn->prepare('SELECT password FROM users WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user || !password_verify($currentPassword, $user['password'])) {
    header('Location: ../../public/profile.php?error=' . urlencode('Current password is incorrect'));
    exit;
}

// Update password
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
$stmt = $conn->prepare('UPDATE users SET password = ? WHERE id = ? LIMIT 1');
$stmt->bind_param('si', $hashedPassword, $userId);

if ($stmt->execute()) {
    $stmt->close();
    header('Location: ../../public/profile.php?msg=' . urlencode('Password changed successfully'));
    exit;
} else {
    $stmt->close();
    header('Location: ../../public/profile.php?error=' . urlencode('Failed to change password'));
    exit;
}
?>
