<?php
session_start();
// Admin-only
if (empty($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}

require __DIR__ . '/../backend/config/database.php';

// Fetch events
$stmt = $conn->prepare('SELECT id, title, event_date, venue, description FROM events ORDER BY event_date DESC');
$stmt->execute();
$res = $stmt->get_result();
$events = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function fmt($d) { return $d ? date('M d, Y', strtotime($d)) : ''; }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Events — Admin</title>
  <link rel="stylesheet" href="../public/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../public/assets/css/custom.css">
   <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

  <style>.small-desc{max-width:420px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}</style>
</head>
<body class="bg-light">
  <div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between py-3">
      <h4 class="mb-0">Manage Events</h4>
      <div>
        <a href="create-events.php" class="btn btn-primary">Create Event</a>
        <a href="dashboard.php" class="btn btn-outline-secondary ms-2">Back to Dashboard</a>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body p-0">
        <?php if (empty($events)): ?>
          <div class="p-4 text-center text-muted">No events found. Create your first event.</div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>ID</th>
                  <th>Title</th>
                  <th>Date</th>
                  <th>Venue</th>
                  <th>Description</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($events as $ev): ?>
                  <tr>
                    <td><?= (int)$ev['id'] ?></td>
                    <td><?= e($ev['title']) ?></td>
                    <td><?= fmt($ev['event_date']) ?></td>
                    <td><?= e($ev['venue'] ?: 'TBA') ?></td>
                    <td class="small-desc text-muted" title="<?= e($ev['description']) ?>"><?= e($ev['description']) ?></td>
                    <td class="text-end">
                      <!-- <a href="create-events.php?edit=<?= e($ev['id']) ?>" class="btn btn-sm btn-outline-secondary">Edit</a> -->

                      <a href="../public/event-details.php?id=<?= e($ev['id']) ?>" class="btn btn-sm btn-outline-primary ms-1">View</a>

                      <form method="post" action="../backend/events/delete.php" class="d-inline ms-1" onsubmit="return confirm('Delete this event?');">
                        <input type="hidden" name="id" value="<?= e($ev['id']) ?>">
                        <button class="btn btn-sm btn-danger">Delete</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="py-4 text-muted small">Tip: Use the Edit button to update event details, or Delete to remove an event.</div>
  </div>

  <script src="../public/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
