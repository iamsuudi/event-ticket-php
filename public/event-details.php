<?php
require __DIR__ . '/../backend/config/database.php';

// sanitize id
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: index.php');
    exit;
}

// fetch event
$stmt = $conn->prepare('SELECT e.*, u.name AS organizer_name FROM events e LEFT JOIN users u ON e.created_by = u.id WHERE e.id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$event) {
    header('Location: index.php');
    exit;
}

// fetch tickets
$tickets = [];
if ($tstmt = $conn->prepare('SELECT * FROM tickets WHERE event_id = ? ORDER BY id ASC')) {
    $tstmt->bind_param('i', $id);
    $tstmt->execute();
    $tres = $tstmt->get_result();
    $tickets = $tres ? $tres->fetch_all(MYSQLI_ASSOC) : [];
    $tstmt->close();
}

function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function fmtDate($d){ return $d ? date('M d, Y', strtotime($d)) : ''; }

// Determine banner URL (uploaded file may live in project `uploads/` outside `public/`)
$bannerUrl = '';
$bannerPath = $event['banner'] ?? '';
if (!empty($bannerPath)) {
  // If banner is an absolute URL, use it directly
  if (preg_match('#^https?://#i', $bannerPath)) {
    $bannerUrl = $bannerPath;
  } else {
    $projPath = realpath(__DIR__ . '/../') . DIRECTORY_SEPARATOR . ltrim(str_replace(['/',"\\"], DIRECTORY_SEPARATOR, $bannerPath), DIRECTORY_SEPARATOR);
    $publicPath = realpath(__DIR__) . DIRECTORY_SEPARATOR . ltrim(str_replace(['/',"\\"], DIRECTORY_SEPARATOR, $bannerPath), DIRECTORY_SEPARATOR);
    if ($projPath && file_exists($projPath)) {
      // file is stored in project root (e.g. ../uploads/...) — expose as ../uploads/...
      $bannerUrl = '../' . ltrim($bannerPath, '/\\');
    } elseif ($publicPath && file_exists($publicPath)) {
      // file is in the public folder
      $bannerUrl = ltrim($bannerPath, '/\\');
    }
  }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($event['title']) ?> — Pulse Events</title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/custom.css">
  <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
  <style>
    .event-hero { border-radius: .5rem; overflow: hidden; }
    .ticket-card { border: 1px solid rgba(0,0,0,.06); }
  </style>
</head>
<body class="bg-light">
  <div class="container py-4">
    <a href="index.php" class="btn btn-link mb-3">← Back to events</a>

    <div class="row g-4">
      <div class="col-lg-8">
        <div class="card event-hero mb-3">
          <?php if (!empty($bannerUrl)): ?>
            <img src="<?= e($bannerUrl) ?>" class="img-fluid w-100" alt="<?= e($event['title']) ?>">
          <?php elseif (!empty($event['banner'])): ?>
            <img src="<?= e($event['banner']) ?>" class="img-fluid w-100" alt="<?= e($event['title']) ?>">
          <?php else: ?>
            <div class="p-4 bg-secondary text-white">
              <h2 class="mb-1"><?= e($event['title']) ?></h2>
              <div class="small">Hosted by <?= e($event['organizer_name'] ?: 'Organizer') ?></div>
            </div>
          <?php endif; ?>

          <div class="card-body">
            <h3 class="mb-2"><?= e($event['title']) ?></h3>
            <div class="mb-3 text-muted small">
              <strong><?= fmtDate($event['event_date']) ?></strong> · <?= e($event['venue'] ?: 'TBA') ?>
            </div>

            <p class="lead"><?= nl2br(e($event['description'])) ?></p>

            <div class="row">
              <div class="col-md-4">
                <div class="bg-light p-3 rounded">
                  <div class="small text-muted">Capacity</div>
                  <div class="h5"><?= (int)($event['capacity'] ?? 0) ?></div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="bg-light p-3 rounded">
                  <div class="small text-muted">Category</div>
                  <div class="h6"><?= e($event['category'] ?? 'General') ?></div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="bg-light p-3 rounded">
                  <div class="small text-muted">Posted by</div>
                  <div class="h6"><?= e($event['organizer_name'] ?: 'Pulse Events') ?></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="card mb-3 shadow-sm">
          <div class="card-body">
            <h5 class="mb-3">Event details</h5>
            <p class="small text-muted"><?= e($event['venue']) ?> · <?= fmtDate($event['event_date']) ?></p>
            <p><?= nl2br(e($event['description'])) ?></p>
          </div>
        </div>
      </div>

      <aside class="col-lg-4">
        <div class="card mb-3">
          <div class="card-body">
            <h5 class="mb-3">Tickets</h5>

            <?php if (empty($tickets)): ?>
              <div class="text-muted">No tickets available for this event.</div>
            <?php else: ?>
              <form method="post" action="../backend/tickets/book.php" id="bookForm">
                <input type="hidden" name="event_id" value="<?= e($id) ?>">

                <div class="mb-3">
                  <label class="form-label small">Select ticket</label>
                  <select name="ticket_id" id="ticketSelect" class="form-select" required>
                    <?php foreach ($tickets as $t): ?>
                      <?php $tName = $t['type'] ?? ($t['name'] ?? 'Ticket');
                            $tPrice = isset($t['price']) ? number_format($t['price'],2) : '0.00';
                            $tQty = $t['quantity'] ?? ($t['capacity'] ?? null);
                      ?>
                      <option value="<?= e($t['id']) ?>" data-price="<?= isset($t['price']) ? (float)$t['price'] : 0 ?>" data-qty="<?= e($tQty) ?>">
                        <?= e($tName) ?> — $<?= $tPrice ?> <?= $tQty !== null ? '· ' . (int)$tQty . ' left' : '' ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label small">Quantity</label>
                  <input type="number" name="quantity" id="ticketQty" class="form-control" min="1" value="1" required>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div class="small text-muted">Total</div>
                  <div class="h5 mb-0" id="totalPrice">$0.00</div>
                </div>

                <button type="submit" class="btn btn-success w-100">Book now</button>
              </form>
            <?php endif; ?>
          </div>
        </div>

        <div class="card shadow-sm">
          <div class="card-body small text-muted">Need help? Contact support@pulseevents.example or check the event organizer's page.</div>
        </div>
      </aside>
    </div>

    <div class="text-center text-muted small mt-4">© <?= date('Y') ?> Pulse Events</div>
  </div>

  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script>
    // update total price
    function updateTotal(){
      var sel = document.getElementById('ticketSelect');
      if(!sel) return;
      var price = parseFloat(sel.selectedOptions[0].dataset.price || 0);
      var qty = parseInt(document.getElementById('ticketQty').value || 1, 10);
      var total = (price * qty) || 0;
      document.getElementById('totalPrice').textContent = '$' + total.toFixed(2);
    }
    document.addEventListener('DOMContentLoaded', function(){
      updateTotal();
      var sel = document.getElementById('ticketSelect');
      if(sel) sel.addEventListener('change', updateTotal);
      var qty = document.getElementById('ticketQty');
      if(qty) qty.addEventListener('input', updateTotal);
    });
  </script>
</body>
</html>

