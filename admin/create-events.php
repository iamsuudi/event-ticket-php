<?php
session_start();
if (empty($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}

require __DIR__ . '/../backend/config/database.php';

$isEdit = false;
$event = [
    'id' => '', 'title' => '', 'event_date' => '', 'venue' => '',
    'capacity' => '', 'price' => '', 'description' => '', 'category' => '', 'banner' => ''
  ];

if (!empty($_GET['edit'])) {
    $isEdit = true;
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare('SELECT id, title, event_date, venue, capacity, price, description, category, banner FROM events WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $row = $res->fetch_assoc()) {
        $event = array_merge($event, $row);
    }
}

function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $isEdit ? 'Edit Event' : 'Create Event' ?> — Admin</title>
  <link rel="stylesheet" href="../public/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../public/assets/css/custom.css">
   <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

  <style>
    .hero-small { background: linear-gradient(90deg,#0d6efd22,#6f42c122); padding: 1.25rem; border-radius: .5rem; }
  </style>
</head>
<body class="bg-light">
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h4 class="mb-0"><?= $isEdit ? 'Edit event' : 'Create new event' ?></h4>
        <div class="text-muted small">Build an event listing your customers will love.</div>
      </div>
      <div>
        <a href="manage-events.php" class="btn btn-outline-secondary">Back to events</a>
        <a href="dashboard.php" class="btn btn-outline-primary ms-2">Dashboard</a>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-8">
        <div class="card mb-4 shadow-sm">
          <div class="card-body">
            <div class="hero-small mb-3">
              <strong><?= $isEdit ? 'Updating an existing event' : 'Create an event' ?></strong>
              <div class="small text-muted">Complete the fields below and click <?= $isEdit ? 'Update' : 'Create' ?>.</div>
            </div>

            <form method="post" action="../backend/events/create.php" enctype="multipart/form-data">
              <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?= e($event['id']) ?>">
                <input type="hidden" name="_action" value="update">
              <?php else: ?>
                <input type="hidden" name="_action" value="create">
              <?php endif; ?>

              <div class="mb-3">
                <label class="form-label">Event title</label>
                <input name="title" class="form-control" placeholder="e.g., Summer Jazz Night" required value="<?= e($event['title']) ?>">
              </div>

              <div class="row g-2">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Date</label>
                  <input name="date" type="date" class="form-control" required value="<?= e($event['event_date']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Time</label>
                  <input name="time" type="time" class="form-control" value="<?= e($event['event_time'] ?? '') ?>">
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Venue</label>
                <input name="venue" class="form-control" placeholder="Venue or address" value="<?= e($event['venue']) ?>">
              </div>

              <div class="row g-2">
                <div class="col-md-4 mb-3">
                  <label class="form-label">Capacity</label>
                  <input name="capacity" type="number" min="1" class="form-control" value="<?= e($event['capacity']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Ticket price</label>
                  <div class="input-group">
                    <span class="input-group-text">$</span>
                    <input name="price" type="number" step="0.01" min="0" class="form-control" value="<?= e($event['price']) ?>">
                  </div>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Event image</label>
                  <input name="image" type="file" accept="image/*" class="form-control">
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" rows="5" class="form-control" placeholder="Describe your event, highlight speakers or performers..."><?= e($event['description']) ?></textarea>
              </div>

              <div class="d-flex justify-content-end">
                <?php if ($isEdit): ?>
                  <button class="btn btn-outline-secondary me-2" type="button" onclick="location.href='manage-events.php'">Cancel</button>
                  <button class="btn btn-success"><?= $isEdit ? 'Update Event' : 'Create Event' ?></button>
                <?php else: ?>
                  <button class="btn btn-primary">Create Event</button>
                <?php endif; ?>
              </div>
            </form>
          </div>
        </div>
      </div>

      <aside class="col-lg-4">
        <div class="card shadow-sm mb-3">
          <div class="card-body">
            <h6 class="mb-2">Quick tips</h6>
            <ul class="small mb-0">
              <li>Use a concise title and a clear cover image.</li>
              <li>Set capacity and price to manage expectations.</li>
              <li>Provide location details and contact info in description.</li>
            </ul>
          </div>
        </div>

        <div class="card shadow-sm">
          <div class="card-body small text-muted">Events you create will appear on the public landing page. Manage tickets from the Tickets panel after creation.</div>
        </div>
      </aside>
    </div>

    <div class="text-center text-muted small mt-4">© <?= date('Y') ?> Pulse Events</div>
  </div>

  <script src="../public/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>

