<?php
session_start();
// Only allow admin users
if (empty($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}

require __DIR__ . '/../backend/config/database.php';

// Counts
$totalEvents = $conn->query('SELECT COUNT(*) AS c FROM events')->fetch_assoc()['c'] ?? 0;
$totalUsers = $conn->query('SELECT COUNT(*) AS c FROM users')->fetch_assoc()['c'] ?? 0;

// Upcoming events
$eventsRes = $conn->query("SELECT id, title, event_date, venue FROM events ORDER BY event_date ASC LIMIT 8");
$upcoming = $eventsRes ? $eventsRes->fetch_all(MYSQLI_ASSOC) : [];

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function fmt($d) { return $d ? date('M d, Y', strtotime($d)) : ''; }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard — Pulse Events</title>
  <link rel="stylesheet" href="../public/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../public/assets/css/custom.css">
   <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

  <style>
    .sidebar { min-height: 100vh; border-right: 1px solid rgba(0,0,0,.05); }
    .admin-cta { background: #0f172a; color: #fff; }
  </style>
</head>
<body class="bg-light">
  <div class="d-flex">
    <aside class="sidebar bg-white p-3 col-12 col-md-3 col-lg-2">
      <a class="d-block mb-4 h5 text-decoration-none" href="../public/index.php">Pulse Events</a>
      <nav class="nav flex-column">
        <a class="nav-link" href="dashboard.php">Dashboard</a>
        <a class="nav-link" href="manage-events.php">Manage Events</a>
        <a class="nav-link" href="add-tickets.php">Tickets</a>
        <a class="nav-link" href="../public/profile.php">Profiles</a>
        <a class="nav-link text-danger" href="../public/login.php">Logout</a>
      </nav>
    </aside>

    <main class="flex-grow-1 p-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Admin Dashboard</h3>
        <div>
          <a href="create-events.php" class="btn admin-cta px-3 py-2">Create Event</a>
        </div>
      </div>

      <div class="row mb-4">
        <div class="col-md-6 col-lg-3 mb-3">
          <div class="card shadow-sm">
            <div class="card-body text-center">
              <div class="text-muted small">Total events</div>
              <div class="h3 mb-0"><?= (int)$totalEvents ?></div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
          <div class="card shadow-sm">
            <div class="card-body text-center">
              <div class="text-muted small">Total users</div>
              <div class="h3 mb-0"><?= (int)$totalUsers ?></div>
            </div>
          </div>
        </div>
      </div>

      <div class="card shadow-sm mb-4">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Upcoming events</h5>
            <small class="text-muted">Next scheduled events</small>
          </div>

          <?php if (empty($upcoming)): ?>
            <div class="text-center py-4 text-muted">No upcoming events.</div>
          <?php else: ?>
            <div class="list-group">
              <?php foreach ($upcoming as $ev): ?>
                <div class="list-group-item d-flex justify-content-between align-items-start">
                  <div>
                    <div class="fw-semibold"><?= e($ev['title']) ?></div>
                    <div class="small text-muted"><?= e($ev['venue'] ?: 'TBA') ?> · <?= fmt($ev['event_date']) ?></div>
                  </div>
                  <div class="btn-group">
                    <a href="create-events.php?edit=<?= e($ev['id']) ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                    <a href="add-tickets.php?event=<?= e($ev['id']) ?>" class="btn btn-sm btn-outline-primary">Tickets</a>
                    <a href="../backend/events/delete.php?id=<?= e($ev['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this event?');">Delete</a>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <footer class="text-muted small">© <?= date('Y') ?> Pulse Events — Admin</footer>
    </main>
  </div>

  <script src="../public/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
