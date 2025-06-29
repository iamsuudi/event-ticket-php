<?php
require __DIR__ . '/../config/database.php';
session_start();

// Only admin users
if (empty($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../../public/login.php');
    exit;
}

function redirect_back($event_id, $msg = '', $error = false) {
    $loc = '../../admin/add-tickets.php';
    if ($event_id) $loc .= '?event=' . urlencode($event_id);
    if ($msg) $loc .= ($error ? '&error=' : '&msg=') . urlencode($msg);
    header('Location: ' . $loc);
    exit;
}

$action = $_POST['_action'] ?? 'create';
$event_id = isset($_POST['event_id']) ? (int)$_POST['event_id'] : 0;

if (!$event_id) {
    redirect_back(0, 'Missing event id', true);
}

$type = trim($_POST['type'] ?? '');
$price = isset($_POST['price']) ? (float)$_POST['price'] : 0.00;
$qty = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;

if ($type === '') redirect_back($event_id, 'Ticket name is required', true);
if ($price < 0) redirect_back($event_id, 'Price must be >= 0', true);
if ($qty < 0) redirect_back($event_id, 'Quantity must be >= 0', true);

if ($action === 'create') {
    $sql = 'INSERT INTO tickets (event_id, type, price, quantity) VALUES (?, ?, ?, ?)';
    $stmt = $conn->prepare($sql);
    if (!$stmt) redirect_back($event_id, 'Prepare failed: ' . $conn->error, true);
    $stmt->bind_param('isdi', $event_id, $type, $price, $qty);
    if ($stmt->execute()) {
        redirect_back($event_id, 'Ticket type created');
    } else {
        redirect_back($event_id, 'Insert failed: ' . $conn->error, true);
    }
}

if ($action === 'update') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    if (!$id) redirect_back($event_id, 'Missing ticket id', true);

    $sql = 'UPDATE tickets SET type = ?, price = ?, quantity = ? WHERE id = ? AND event_id = ? LIMIT 1';
    $stmt = $conn->prepare($sql);
    if (!$stmt) redirect_back($event_id, 'Prepare failed: ' . $conn->error, true);
    $stmt->bind_param('sdiii', $type, $price, $qty, $id, $event_id);
    if ($stmt->execute()) {
        redirect_back($event_id, 'Ticket updated');
    } else {
        redirect_back($event_id, 'Update failed: ' . $conn->error, true);
    }
}

redirect_back($event_id, 'Unknown action', true);

?>
