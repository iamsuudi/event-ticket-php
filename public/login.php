<?php
session_start();
require "../backend/config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email && $password) {
        $stmt = $conn->prepare(
            "SELECT id, name, password, role 
             FROM users 
             WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_role"] = $user["role"];

            // Redirect based on role
            if ($user["role"] === "admin") {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login – Pulse Events</title>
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

<body class="d-flex align-items-center justify-content-center min-vh-100">

<!-- ================= LOGIN CARD ================= -->
<div class="login-wrapper container">
  <div class="row justify-content-center">
    <div class="col-lg-5 col-md-7">

      <div class="feature-card p-4 p-md-5">

        <div class="text-center mb-4">
          <h2 class="fw-bold mb-1">Welcome Back</h2>
          <p class="text-secondary">
            Login to manage bookings or attend events
          </p>
        </div>

        <?php if ($error): ?>
          <div class="alert alert-danger small">
            <?= e($error) ?>
          </div>
        <?php endif; ?>

        <form method="POST" novalidate>
          <div class="mb-3">
            <label class="form-label fw-medium">Email Address</label>
            <input
              type="email"
              name="email"
              class="form-control"
              placeholder="you@example.com"
              required
            >
          </div>

          <div class="mb-4">
            <label class="form-label fw-medium">Password</label>
            <input
              type="password"
              name="password"
              class="form-control"
              placeholder="••••••••"
              required
            >
          </div>

          <button class="btn btn-admin w-100 cta-btn">
            Sign In
          </button>
        </form>

        <div class="text-center mt-4 small">
          <span class="text-secondary">Don’t have an account?</span>
          <a href="register.php" class="fw-semibold text-decoration-none">
            Create account
          </a>
        </div>

      </div>

      <div class="text-center mt-3 small text-muted">
        © <?= date("Y") ?> Pulse Events
      </div>

    </div>
  </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
