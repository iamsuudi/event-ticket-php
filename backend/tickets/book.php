<?php
require __DIR__ . '/../config/database.php';
session_start();

// Ensure user is logged in
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header('Location: ../../public/login.php');
    exit;
}

$ticket_id = isset($_POST['ticket_id']) ? (int)$_POST['ticket_id'] : 0;
$qty = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
$event_id = isset($_POST['event_id']) ? (int)$_POST['event_id'] : 0;

if ($ticket_id <= 0 || $qty <= 0) {
    header('Location: ../../public/event-details.php?id=' . urlencode($event_id) . '&error=' . urlencode('Invalid ticket or quantity'));
    exit;
}

// Transactional booking to avoid race conditions
try {
    $conn->begin_transaction();

    // Lock the ticket row
    $stmt = $conn->prepare('SELECT id, quantity FROM tickets WHERE id = ? FOR UPDATE');
    $stmt->bind_param('i', $ticket_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $ticket = $res ? $res->fetch_assoc() : null;
    $stmt->close();

    if (!$ticket) {
        $conn->rollback();
        header('Location: ../../public/event-details.php?id=' . urlencode($event_id) . '&error=' . urlencode('Ticket not found'));
        exit;
    }

    // quantity NULL means unlimited
    if (!is_null($ticket['quantity']) && (int)$ticket['quantity'] < $qty) {
        $conn->rollback();
        header('Location: ../../public/event-details.php?id=' . urlencode($event_id) . '&error=' . urlencode('Not enough tickets available'));
        exit;
    }

    // insert booking
    $ins = $conn->prepare('INSERT INTO bookings (user_id, ticket_id, quantity) VALUES (?, ?, ?)');
    $ins->bind_param('iii', $user_id, $ticket_id, $qty);
    if (!$ins->execute()) {
        $ins->close();
        $conn->rollback();
        header('Location: ../../public/event-details.php?id=' . urlencode($event_id) . '&error=' . urlencode('Failed to create booking'));
        exit;
    }
    $ins->close();

    // decrement ticket quantity when not unlimited
    if (!is_null($ticket['quantity'])) {
        $upd = $conn->prepare('UPDATE tickets SET quantity = quantity - ? WHERE id = ?');
        $upd->bind_param('ii', $qty, $ticket_id);
        if (!$upd->execute()) {
            $upd->close();
            $conn->rollback();
            header('Location: ../../public/event-details.php?id=' . urlencode($event_id) . '&error=' . urlencode('Failed to update ticket inventory'));
            exit;
        }
        $upd->close();
    }

    $conn->commit();
    header('Location: ../../public/profile.php?msg=' . urlencode('Booking successful'));
    exit;

} catch (Exception $e) {
    if ($conn->errno) $conn->rollback();
    header('Location: ../../public/event-details.php?id=' . urlencode($event_id) . '&error=' . urlencode('Booking failed'));
    exit;
}

