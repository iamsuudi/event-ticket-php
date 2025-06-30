<?php
session_start();
require __DIR__ . '/../backend/config/database.php';

// redirect to login if not authenticated
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int)$_SESSION['user_id'];

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf_token'];

// Fetch current user
$user = [ 'id' => $userId, 'name' => '', 'email' => '', 'role' => 'attendee' ];
if ($stmt = $conn->prepare('SELECT id, name, email, role FROM users WHERE id = ? LIMIT 1')) {
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $stmt->bind_result($uid, $uname, $uemail, $urole);
    if ($stmt->fetch()) {
        $user = ['id' => $uid, 'name' => $uname, 'email' => $uemail, 'role' => $urole];
    }
    $stmt->close();
}

function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profile — <?= e($user['name'] ?: $user['email']) ?></title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/custom.css">
   <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

  <style>.profile-avatar{width:84px;height:84px;border-radius:8px;background:#e9ecef;display:inline-block}</style>
</head>
<body class="bg-light">
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="mb-0">Your profile</h4>
      <div>
        <?php if ($user['role'] === 'admin'): ?>
          <a href="../admin/dashboard.php" class="btn btn-outline-primary">Admin Dashboard</a>
        <?php else: ?>
          <a href="dashboard.php" class="btn btn-outline-primary">My Dashboard</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-6">
        <div class="card mb-3 shadow-sm">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <div class="profile-avatar me-3"></div>
              <div>
                <div class="h5 mb-0"><?= e($user['name'] ?: 'Unnamed user') ?></div>
                <div class="small text-muted"><?= e($user['email']) ?></div>
                <div class="small text-muted">Role: <?= e($user['role']) ?></div>
              </div>
            </div>

            <form method="post" action="../backend/auth/update_profile.php">
              <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
              <div class="mb-3">
                <label class="form-label">Full name</label>
                <input name="name" class="form-control" required value="<?= e($user['name']) ?>">
              </div>
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" required value="<?= e($user['email']) ?>">
              </div>
              <div class="d-flex justify-content-end">
                <button class="btn btn-primary">Save changes</button>
              </div>
            </form>
          </div>
        </div>

        <div class="card shadow-sm mb-3">
          <div class="card-body">
            <h6 class="mb-3">Change password</h6>
            <form method="post" action="../backend/auth/change_password.php">
              <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
              <div class="mb-3">
                <label class="form-label">Current password</label>
                <input name="current_password" type="password" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">New password</label>
                <input name="new_password" type="password" class="form-control" required>
              </div>
              <div class="d-flex justify-content-end">
                <button class="btn btn-outline-secondary">Change password</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <?php if ($user['role'] === 'admin'): ?>
          <div class="card shadow-sm mb-3">
            <div class="card-body">
              <h6 class="mb-3">User management</h6>
              <div class="small text-muted mb-2">Quick list of registered users</div>
              <?php
              $users = [];
              if ($q = $conn->prepare('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 25')) {
                  $q->execute();
                  $res = $q->get_result();
                  $users = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
                  $q->close();
              }
              ?>
              <?php if (empty($users)): ?>
                <div class="text-muted">No users found.</div>
              <?php else: ?>
                <div class="list-group">
                  <?php foreach ($users as $u): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                      <div>
                        <div class="fw-semibold"><?= e($u['name'] ?: $u['email']) ?></div>
                        <div class="small text-muted"><?= e($u['email']) ?> · <?= e($u['role']) ?></div>
                      </div>
                      <div>
                        <a href="../admin/create-events.php?user=<?= e($u['id']) ?>" class="btn btn-sm btn-outline-secondary">Profile</a>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        <?php else: ?>
          <div class="card shadow-sm mb-3">
            <div class="card-body">
              <h6 class="mb-3">Your bookings</h6>
              <?php
                  $bookings = [];
                  if ($b = $conn->prepare('SELECT b.id, e.id AS event_id, e.title, e.event_date, b.ticket_id, b.quantity, b.booked_at FROM bookings b JOIN tickets t ON b.ticket_id = t.id JOIN events e ON t.event_id = e.id WHERE b.user_id = ? ORDER BY b.booked_at DESC')) {
                    $b->bind_param('i', $userId);
                    $b->execute();
                    $bres = $b->get_result();
                    $bookings = $bres ? $bres->fetch_all(MYSQLI_ASSOC) : [];
                    $b->close();
                  }
              ?>
              <?php if (empty($bookings)): ?>
                <div class="text-muted">You have no bookings yet. Browse events to book tickets.</div>
              <?php else: ?>
                <div class="list-group">
                  <?php foreach ($bookings as $bk): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                      <div>
                        <div class="fw-semibold"><?= e($bk['title']) ?></div>
                        <div class="small text-muted"><?= date('M d, Y', strtotime($bk['event_date'])) ?> · Booked on <?= date('M d, Y', strtotime($bk['booked_at'])) ?></div>
                      </div>
                      <div>
                        <a href="event-details.php?id=<?= e($bk['event_id']) ?>" class="btn btn-sm btn-outline-primary">View</a>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="text-center text-muted small mt-4">© <?= date('Y') ?> Pulse Events</div>
  </div>

  <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
