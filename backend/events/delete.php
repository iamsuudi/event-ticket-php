<?php
require __DIR__ . '/../config/database.php';
session_start();

// Only admin
if (empty($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../../public/login.php');
    exit;
}

// Accept POST id primarily, fallback to GET
$id = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
if (!$id) {
    header('Location: ../../admin/manage-events.php?error=' . urlencode('Missing event id'));
    exit;
}

function redirect_msg($msg='',$error=false){
    $loc = '../../admin/manage-events.php';
    if ($msg) $loc .= ($error? '?error=' : '?msg=') . urlencode($msg);
    header('Location: ' . $loc);
    exit;
}

// get banner path to remove file
$banner = null;
if ($s = $conn->prepare('SELECT banner FROM events WHERE id = ? LIMIT 1')) {
    $s->bind_param('i', $id);
    $s->execute();
    $s->bind_result($banner);
    $s->fetch();
    $s->close();
}

try {
    $conn->begin_transaction();

    // delete bookings for tickets of this event
    $delBookings = $conn->prepare('DELETE b FROM bookings b JOIN tickets t ON b.ticket_id = t.id WHERE t.event_id = ?');
    $delBookings->bind_param('i', $id);
    $delBookings->execute();
    $delBookings->close();

    // delete tickets
    $delTickets = $conn->prepare('DELETE FROM tickets WHERE event_id = ?');
    $delTickets->bind_param('i', $id);
    $delTickets->execute();
    $delTickets->close();

    // delete event
    $delEvent = $conn->prepare('DELETE FROM events WHERE id = ? LIMIT 1');
    $delEvent->bind_param('i', $id);
    $delEvent->execute();
    $deleted = $delEvent->affected_rows;
    $delEvent->close();

    $conn->commit();

    // remove banner file if present
    if (!empty($banner)) {
        $candidate = realpath(__DIR__ . '/../../' . ltrim($banner, '/\\'));
        if ($candidate && is_file($candidate)) {
            @unlink($candidate);
        }
    }

    if ($deleted) redirect_msg('Event deleted');
    redirect_msg('No event deleted', true);

} catch (Exception $e) {
    if ($conn->errno) $conn->rollback();
    redirect_msg('Failed to delete event', true);
}
