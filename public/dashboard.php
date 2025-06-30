<?php
session_start();
require __DIR__ . '/../backend/config/database.php';

// Auth guard
if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
}

/* Fetch events */
$sql = "SELECT id, title, venue, event_date FROM events ORDER BY event_date ASC";
$result = $conn->query($sql);
$events = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

/* Helpers */
function e($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function fmt($date) {
        return date('M d, Y', strtotime($date));
}

$userName = $_SESSION['user_name'] ?? $_SESSION['email'] ?? 'Guest';
$isAdmin = !empty($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — Pulse Events</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
     <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">Pulse Events</a>
            <div class="d-flex align-items-center ms-auto">
                <span class="me-3 small text-muted">Hello, <strong><?= e($userName) ?></strong></span>
                <a href="profile.php" class="btn btn-outline-secondary btn-sm me-2">Profile</a>
                <a href="login.php" class="btn btn-admin btn-sm">Sign out</a>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-1">Overview</h5>
                        <p class="text-muted">Quick summary of your activity and upcoming events.</p>

                        <div class="row text-center mt-4">
                            <div class="col-md-4 mb-3">
                                <div class="p-3 bg-white rounded border h-100">
                                    <div class="text-muted small">Upcoming events</div>
                                    <div class="h4 mb-0"><?= count($events) ?></div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="p-3 bg-white rounded border h-100">
                                    <div class="text-muted small">Account</div>
                                    <div class="h5 mb-0"><?= e($userName) ?></div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="p-3 bg-white rounded border h-100">
                                    <div class="text-muted small">Role</div>
                                    <div class="h5 mb-0"><?= $isAdmin ? 'Admin' : 'Customer' ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="mb-3">Actions</h6>
                        <div class="d-grid gap-2">
                            <a href="index.php" class="btn btn-outline-secondary btn-sm">Browse events</a>
                            <?php if ($isAdmin): ?>
                                <a href="../admin/create-events.php" class="btn btn-admin btn-sm">Create event</a>
                                <a href="../admin/manage-events.php" class="btn btn-outline-secondary btn-sm">Manage events</a>
                            <?php else: ?>
                                <a href="profile.php" class="btn btn-outline-secondary btn-sm">Edit profile</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Upcoming events</h5>
                    <small class="text-muted">Manage your bookings and see event details</small>
                </div>

                <?php if (empty($events)): ?>
                    <div class="text-center py-4 text-muted">No upcoming events. Check back later or create one.</div>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($events as $ev): ?>
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="card-title mb-1"><?= e($ev['title']) ?></h6>
                                                <div class="text-muted small">📍 <?= e($ev['venue'] ?: 'TBA') ?></div>
                                            </div>
                                            <div class="text-primary small fw-semibold"><?= fmt($ev['event_date']) ?></div>
                                        </div>
                                        <div class="mt-3 d-flex gap-2">
                                            <a href="event-details.php?id=<?= e($ev['id']) ?>" class="btn btn-sm btn-outline-dark">View</a>
                                            <a href="book-ticket.php?id=<?= e($ev['id']) ?>" class="btn btn-sm btn-customer">Book</a>
                                            <?php if ($isAdmin): ?>
                                                <a href="../admin/create-events.php?edit=<?= e($ev['id']) ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer class="py-4 text-center small text-muted">© <?= date('Y') ?> Pulse Events</footer>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>