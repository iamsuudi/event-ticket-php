<?php
session_start();
if (empty($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}

require __DIR__ . '/../backend/config/database.php';

// Fetch events (avoid get_result for compatibility)
$events = [];
if ($stmt = $conn->prepare('SELECT id, title FROM events ORDER BY event_date DESC')) {
    $stmt->execute();
    $stmt->bind_result($eid, $etitle);
    while ($stmt->fetch()) {
        $events[] = ['id' => $eid, 'title' => $etitle];
    }
    $stmt->close();
}

$event_id = 0;
if (!empty($_GET['event'])) {
    $event_id = (int)$_GET['event'];
} elseif (!empty($events)) {
    $event_id = $events[0]['id'];
}

$events = $events;
// Fetch tickets for selected event
$tickets = [];
if ($event_id) {
  if ($tstmt = $conn->prepare('SELECT id, type, price, quantity FROM tickets WHERE event_id = ? ORDER BY id ASC')) {
    $tstmt->bind_param('i', $event_id);
    $tstmt->execute();
    $tstmt->bind_result($tid, $ttype, $tprice, $tqty);
    while ($tstmt->fetch()) {
      $tickets[] = ['id' => $tid, 'type' => $ttype, 'price' => $tprice, 'quantity' => $tqty];
    }
    $tstmt->close();
  }
}

function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tickets — Admin</title>
  <link rel="stylesheet" href="../public/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../public/assets/css/custom.css">
   <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

</head>
<body class="bg-light">
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h4 class="mb-0">Tickets & Pricing</h4>
        <div class="small text-muted">Manage ticket types and capacities for your events.</div>
      </div>
      <div>
        <a href="manage-events.php" class="btn btn-outline-secondary">Events</a>
        <a href="dashboard.php" class="btn btn-primary ms-2">Dashboard</a>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-7">
        <div class="card mb-3 shadow-sm">
          <div class="card-body">
            <form class="row g-2 align-items-end" method="get" action="">
              <div class="col-auto">
                <label class="form-label small mb-1">Event</label>
                <select name="event" class="form-select" onchange="this.form.submit()">
                  <?php foreach ($events as $ev): ?>
                    <option value="<?= e($ev['id']) ?>" <?= $ev['id']==$event_id? 'selected':'' ?>><?= e($ev['title']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-auto">
                <label class="form-label small mb-1">&nbsp;</label>
                <a href="create-events.php" class="btn btn-outline-secondary d-block">Edit event</a>
              </div>
            </form>
          </div>
        </div>

        <div class="card shadow-sm mb-3">
          <div class="card-body">
            <h6 class="mb-3">Ticket types for this event</h6>
            <?php if (empty($tickets)): ?>
              <div class="text-muted">No ticket types yet. Create one using the form on the right.</div>
            <?php else: ?>
              <div class="list-group">
                <?php foreach ($tickets as $t): ?>
                  <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                          <div class="fw-semibold"><?= e($t['type']) ?></div>
                          <div class="small text-muted">Available: <?= is_null($t['quantity']) ? 'Unlimited' : (int)$t['quantity'] ?> · Price: $<?= number_format($t['price'],2) ?></div>
                    </div>
                    <div class="btn-group">
                      <a href="add-tickets.php?event=<?= e($event_id) ?>&edit=<?= e($t['id']) ?>" class="btn btn-sm btn-outline-secondary">Edit</a>

                      <form method="post" action="../backend/tickets/delete.php" class="d-inline" onsubmit="return confirm('Delete this ticket type?');">
                        <input type="hidden" name="id" value="<?= e($t['id']) ?>">
                        <button class="btn btn-sm btn-danger">Delete</button>
                      </form>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <aside class="col-lg-5">
        <div class="card shadow-sm mb-3">
          <div class="card-body">
            <h6 class="mb-3"><?= !empty($_GET['edit']) ? 'Edit ticket' : 'Create ticket type' ?></h6>

            <?php
            $editing = false;
            $tData = ['id'=>'','type'=>'','price'=>'','quantity'=>''];
            if (!empty($_GET['edit'])) {
              $eid = (int)$_GET['edit'];
              if ($q = $conn->prepare('SELECT id, type, price, quantity FROM tickets WHERE id = ? LIMIT 1')) {
                $q->bind_param('i',$eid);
                $q->execute();
                $q->bind_result($qid,$qtype,$qprice,$qqty);
                if ($q->fetch()) {
                  $editing = true;
                  $tData = ['id'=>$qid,'type'=>$qtype,'price'=>$qprice,'quantity'=>$qqty];
                }
                $q->close();
              }
            }
            ?>

            <form method="post" action="../backend/tickets/create.php">
              <?php if ($event_id): ?>
                <input type="hidden" name="event_id" value="<?= e($event_id) ?>">
              <?php endif; ?>
              <?php if ($editing): ?>
                <input type="hidden" name="id" value="<?= e($tData['id']) ?>">
                <input type="hidden" name="_action" value="update">
              <?php else: ?>
                <input type="hidden" name="_action" value="create">
              <?php endif; ?>

              <div class="mb-3">
                <label class="form-label">Ticket name</label>
                <input name="type" class="form-control" required value="<?= e($tData['type']) ?>" placeholder="General Admission, VIP">
              </div>

              <div class="row g-2">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Price</label>
                  <input name="price" type="number" step="0.01" min="0" class="form-control" value="<?= e($tData['price']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Capacity</label>
                  <input name="quantity" type="number" min="1" class="form-control" value="<?= e($tData['quantity']) ?>">
                </div>
              </div>

              <div class="d-flex justify-content-end">
                <?php if ($editing): ?>
                  <a href="add-tickets.php?event=<?= e($event_id) ?>" class="btn btn-outline-secondary me-2">Cancel</a>
                  <button class="btn btn-success">Update ticket</button>
                <?php else: ?>
                  <button class="btn btn-primary">Create ticket</button>
                <?php endif; ?>
              </div>
            </form>
          </div>
        </div>

        <div class="card shadow-sm">
          <div class="card-body small text-muted">Tip: Create ticket types for each pricing tier. After creating, customers will be able to select a ticket type when booking.</div>
        </div>
      </aside>
    </div>

    <div class="text-center text-muted small mt-4">© <?= date('Y') ?> Pulse Events</div>
  </div>

  <script src="../public/assets/js/bootstrap.bundle.min.js"></script>
  <script>
    // simple client-side confirmation for deletes already added via onsubmit
  </script>
</body>
</html>
