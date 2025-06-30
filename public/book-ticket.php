<?php
session_start();
require __DIR__ . '/../backend/config/database.php';

// require login
if (empty($_SESSION['user_id'])) {
    $back = 'event-details.php?id=' . urlencode($_GET['event_id'] ?? '');
    header('Location: login.php?next=' . urlencode($back));
    exit;
}

$event_id = isset($_GET['event_id']) ? (int)$_GET['event_id'] : 0;
$ticket_id = isset($_GET['ticket_id']) ? (int)$_GET['ticket_id'] : 0;

if (!$event_id || !$ticket_id) {
    header('Location: index.php');
    exit;
}

// fetch event
$ev = null;
if ($s = $conn->prepare('SELECT id, title, event_date, venue FROM events WHERE id = ? LIMIT 1')) {
    $s->bind_param('i', $event_id);
    $s->execute();
    $res = $s->get_result();
    $ev = $res ? $res->fetch_assoc() : null;
    $s->close();
}

// fetch ticket
$ticket = null;
if ($t = $conn->prepare('SELECT id, type, price, quantity FROM tickets WHERE id = ? AND event_id = ? LIMIT 1')) {
    $t->bind_param('ii', $ticket_id, $event_id);
    $t->execute();
    $tres = $t->get_result();
    $ticket = $tres ? $tres->fetch_assoc() : null;
    $t->close();
}

if (!$ev || !$ticket) {
    header('Location: event-details.php?id=' . $event_id);
    exit;
}

function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Book ticket — <?= e($ev['title']) ?></title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/custom.css">
  <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
  <style>.summary {background:#f8f9fa;padding:1rem;border-radius:.5rem}</style>
</head>
<body class="bg-light">
  <div class="container py-4">
    <a href="event-details.php?id=<?= e($ev['id']) ?>" class="btn btn-link mb-3">← Back</a>

    <div class="row">
      <div class="col-md-7">
        <div class="card shadow-sm mb-3">
          <div class="card-body">
            <h5 class="mb-1"><?= e($ev['title']) ?></h5>
            <div class="small text-muted mb-3"><?= e($ev['venue']) ?> · <?= date('M d, Y', strtotime($ev['event_date'])) ?></div>

            <h6 class="mb-2">Ticket: <?= e($ticket['type'] ?? 'Ticket') ?></h6>
            <p class="mb-1">Price: <strong>$<?= number_format($ticket['price'] ?? 0, 2) ?></strong></p>
            <p class="small text-muted">Available: <?= (is_null($ticket['quantity']) ? 'Unlimited' : (int)$ticket['quantity']) ?></p>

            <form method="post" action="../backend/tickets/book.php" id="bookForm">
              <input type="hidden" name="event_id" value="<?= e($ev['id']) ?>">
              <input type="hidden" name="ticket_id" value="<?= e($ticket['id']) ?>">

              <div class="mb-3">
                <label class="form-label">Quantity</label>
                <input name="quantity" id="qty" type="number" min="1" value="1" class="form-control" required>
              </div>

              <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="small text-muted">Total</div>
                <div class="h5" id="total">$0.00</div>
              </div>

              <button class="btn btn-success">Confirm booking</button>
            </form>
          </div>
        </div>
      </div>

      <aside class="col-md-5">
        <div class="summary mb-3">
          <div class="fw-semibold">Booking summary</div>
          <div class="small text-muted">Please review your selection before confirming.</div>
          <hr>
          <div class="d-flex justify-content-between"><div>Ticket</div><div><?= e($ticket['type']) ?></div></div>
          <div class="d-flex justify-content-between"><div>Price</div><div>$<?= number_format($ticket['price'],2) ?></div></div>
          <div class="d-flex justify-content-between"><div>Quantity</div><div id="sumQty">1</div></div>
          <div class="d-flex justify-content-between fw-bold mt-2"><div>Total</div><div id="sumTotal">$0.00</div></div>
        </div>

        <div class="card shadow-sm">
          <div class="card-body small text-muted">Bookings are subject to availability. You will receive a confirmation after booking.</div>
        </div>
      </aside>
    </div>
  </div>

  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script>
    const price = <?= isset($ticket['price']) ? (float)$ticket['price'] : 0 ?>;
    function update(){
      const q = Math.max(1, parseInt(document.getElementById('qty').value || 1, 10));
      const total = (price * q) || 0;
      document.getElementById('total').textContent = '$' + total.toFixed(2);
      document.getElementById('sumQty').textContent = q;
      document.getElementById('sumTotal').textContent = '$' + total.toFixed(2);
    }
    document.getElementById('qty').addEventListener('input', update);
    update();
  </script>
</body>
</html>
