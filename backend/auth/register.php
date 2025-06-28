<?php
require __DIR__ . '/../config/database.php';

function redirect($msg = '', $error = false) {
    $loc = '../../public/register.php';
    if ($msg) $loc .= $error ? '?error=' . urlencode($msg) : '?msg=' . urlencode($msg);
    header('Location: ' . $loc);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('Invalid request', true);
}

$firstName = trim($_POST['first_name'] ?? '');
$lastName = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';
$phone = trim($_POST['phone'] ?? '');
$terms = isset($_POST['terms']);

// Validation
if (!$firstName || !$lastName) {
    redirect('First name and last name are required', true);
}
if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect('Valid email is required', true);
}
if (!$password || strlen($password) < 6) {
    redirect('Password must be at least 6 characters', true);
}
if ($password !== $confirmPassword) {
    redirect('Passwords do not match', true);
}
if (!$terms) {
    redirect('You must agree to the Terms of Service', true);
}

$name = $firstName . ($lastName ? ' ' . $lastName : '');

// Check if email already exists
$stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $stmt->close();
    redirect('Email already registered', true);
}
$stmt->close();

// Hash password and insert user
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$role = 'attendee';

$stmt = $conn->prepare('INSERT INTO users (name, email, password, role, phone) VALUES (?, ?, ?, ?, ?)');
$stmt->bind_param('sssss', $name, $email, $hashedPassword, $role, $phone);

if ($stmt->execute()) {
    $stmt->close();
    // Auto login
    $userId = $conn->insert_id;
    session_start();
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_role'] = $role;
    header('Location: ../../public/dashboard.php?msg=' . urlencode('Registration successful!'));
    exit;
} else {
    $stmt->close();
    redirect('Registration failed. Please try again.', true);
}
?>
