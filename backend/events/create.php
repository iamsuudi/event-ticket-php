<?php
require __DIR__ . '/../config/database.php';
session_start();
// Only admin users can create/update events
if (empty($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
	header('Location: ../../public/login.php');
	exit;
}

// Helper
function redirect_back($msg = '', $error = false) {
	$loc = '../../admin/manage-events.php';
	if ($error) $loc .= '?error=' . urlencode($msg);
	elseif ($msg) $loc .= '?msg=' . urlencode($msg);
	header('Location: ' . $loc);
	exit;
}
$action = $_POST['_action'] ?? 'create';
$title = trim($_POST['title'] ?? '');
$date = $_POST['date'] ?? null;
$time = $_POST['time'] ?? null;
$venue = trim($_POST['venue'] ?? '');
$capacity = (int)($_POST['capacity'] ?? 0);
$description = trim($_POST['description'] ?? '');

// handle file upload
$bannerPath = null;
if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
	$uploaddir = __DIR__ . '/../../uploads';
	if (!is_dir($uploaddir)) mkdir($uploaddir, 0755, true);
	$tmp = $_FILES['image']['tmp_name'];
	$orig = basename($_FILES['image']['name']);
	$ext = pathinfo($orig, PATHINFO_EXTENSION);
	$filename = uniqid('evt_', true) . ($ext ? '.' . $ext : '');
	$target = $uploaddir . DIRECTORY_SEPARATOR . $filename;
	if (move_uploaded_file($tmp, $target)) {
		$bannerPath = 'uploads/' . $filename;
	}
}

// basic validation
if ($title === '') redirect_back('Title is required', true);
if (empty($date)) redirect_back('Date is required', true);
$userId = $_SESSION['user_id'] ?? null;

if ($action === 'create') {
	$sql = 'INSERT INTO events (title, description, event_date, venue, capacity, banner, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)';
	$stmt = $conn->prepare($sql);
	$bannerVal = $bannerPath ?: null;
	$stmt->bind_param('ssssisi', $title, $description, $date, $venue, $capacity, $bannerVal, $userId);
	if ($stmt->execute()) {
		redirect_back('Event created successfully');
	} else {
		redirect_back('Failed to create event: ' . $conn->error, true);
	}
}

if ($action === 'update') {
	$id = (int)($_POST['id'] ?? 0);
	if (!$id) redirect_back('Missing event id', true);

	// build update query; include banner only if uploaded
	if ($bannerPath) {
		$sql = 'UPDATE events SET title = ?, description = ?, event_date = ?, venue = ?, capacity = ?, banner = ? WHERE id = ? LIMIT 1';
		$stmt = $conn->prepare($sql);
		$stmt->bind_param('sssisii', $title, $description, $date, $venue, $capacity, $bannerPath, $id);
	} else {
		$sql = 'UPDATE events SET title = ?, description = ?, event_date = ?, venue = ?, capacity = ? WHERE id = ? LIMIT 1';
		$stmt = $conn->prepare($sql);
		$stmt->bind_param('ssssii', $title, $description, $date, $venue, $capacity, $id);
	}

	if ($stmt->execute()) {
		redirect_back('Event updated');
	} else {
		redirect_back('Failed to update event: ' . $conn->error, true);
	}
}

redirect_back('Unknown action', true);

?>
