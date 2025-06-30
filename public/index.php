<?php
require "../backend/config/database.php";

/* Fetch events */
$sql = "SELECT id, title, venue, event_date FROM events ORDER BY event_date ASC";
$result = $conn->query($sql);
$events = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

/* Helpers */
function e($value)
{
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function formatDate($date)
{
  return date("M d, Y", strtotime($date));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Pulse Events – Book Events Effortlessly</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- CSS -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/custom.css">

  <!-- bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>

</head>

<body>

  <!-- ================= NAVBAR ================= -->
  <nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#">Pulse<span class="text-primary">Events</span></a>

      <div class="d-flex gap-2">
        <a class="btn btn-outline-dark cta-btn" href="login.php">Customer Login</a>
        <a class="btn btn-admin cta-btn" href="../admin/manage-events.php">Admin Portal</a>
      </div>
    </div>
  </nav>

  <!-- ================= HERO ================= -->
  <section class="container my-5">
    <div class="hero">
      <div class="row align-items-center g-5">
        <div class="col-lg-7">
          <span class="badge badge-soft mb-3">Smart Event Booking Platform</span>
          <h1 class="display-5 fw-bold mb-3">
            Discover events.<br> Book tickets in seconds.
          </h1>
          <p class="lead text-secondary mb-4">
            Pulse Events lets customers book tickets instantly while organizers
            manage capacity, attendees, and sales in real time.
          </p>

          <div class="d-flex flex-wrap gap-3">
            <a href="register.php" class="btn btn-customer cta-btn">
              Browse Events
            </a>
            <a href="../admin/create-events.php" class="btn btn-admin cta-btn">
              Create an Event
            </a>
          </div>

          <div class="d-flex gap-4 mt-4 text-secondary small">
            <div>
              <strong class="text-dark">Live tracking</strong><br>
              Real-time ticket sales
            </div>
            <div>
              <strong class="text-dark">Secure</strong><br>
              Role-based access
            </div>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="feature-card p-4">
            <div class="d-flex align-items-center mb-3">

              <div>
                <h6 class="mb-0 fw-semibold">Fast Checkout</h6>
                <small class="text-muted">No friction, instant booking</small>
              </div>
            </div>

            <p class="text-secondary mb-3">
              Optimize attendance with live availability insights
              and seamless customer booking.
            </p>

            <div class="progress" style="height: 10px;">
              <div class="progress-bar bg-info" style="width: 82%"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= EVENTS ================= -->
  <section class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h2 class="h4 mb-1">Upcoming Events</h2>
        <p class="text-secondary mb-0">Reserve your spot before tickets run out.</p>
      </div>
      <a href="dashboard.php" class="btn btn-outline-secondary">
        Customer Dashboard
      </a>
    </div>

    <?php if (empty($events)): ?>
      <div class="feature-card p-5 text-center">
        <h5 class="fw-semibold mb-2">No events available</h5>
        <p class="text-secondary mb-3">
          Events will appear here once published by administrators.
        </p>
        <a href="../admin/create-events.php" class="btn btn-admin">
          Create First Event
        </a>
      </div>
    <?php else: ?>
      <div class="events-grid">
        <?php foreach ($events as $event): ?>
          <article class="event-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <h3 class="h6 mb-0"><?= e($event['title']) ?></h3>
              <span class="event-date"><?= formatDate($event['event_date']) ?></span>
            </div>

            <p class="text-secondary small mb-3">
              📍 <?= e($event['venue'] ?: 'To be announced') ?>
            </p>

            <div class="d-flex gap-2">
              <a href="event-details.php?id=<?= e($event['id']) ?>" class="btn btn-sm btn-outline-dark">
                View Details
              </a>
              <a href="book-ticket.php?id=<?= e($event['id']) ?>" class="btn btn-sm btn-customer">
                Book Ticket
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- ================= FOOTER ================= -->
  <footer class="py-4 text-center small">
    © <?= date("Y") ?> Pulse Events · Built for modern event teams
  </footer>

  <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>