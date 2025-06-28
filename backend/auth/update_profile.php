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
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');

if (!$name || !$email) {
    header('Location: ../../public/profile.php?error=' . urlencode('Name and email are required'));
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../../public/profile.php?error=' . urlencode('Invalid email format'));
    exit;
}

// Check if email is already taken by another user
$stmt = $conn->prepare('SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1');
$stmt->bind_param('si', $email, $userId);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $stmt->close();
    header('Location: ../../public/profile.php?error=' . urlencode('Email already in use'));
    exit;
}
$stmt->close();

// Update profile
$stmt = $conn->prepare('UPDATE users SET name = ?, email = ? WHERE id = ? LIMIT 1');
$stmt->bind_param('ssi', $name, $email, $userId);

if ($stmt->execute()) {
    $_SESSION['user_name'] = $name;
    $stmt->close();
    header('Location: ../../public/profile.php?msg=' . urlencode('Profile updated successfully'));
    exit;
} else {
    $stmt->close();
    header('Location: ../../public/profile.php?error=' . urlencode('Failed to update profile'));
    exit;
}
?>
