<?php
function esc($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Register — Pulse Events</title>
		<link rel="stylesheet" href="assets/css/bootstrap.min.css">
		<link rel="stylesheet" href="assets/css/custom.css">
		<style>
			body { background: linear-gradient(180deg,#f8fbff 0%, #fff 100%); }
			.card-register { max-width: 820px; margin: 48px auto; border-radius: 12px; overflow: hidden; }
			.form-label { font-weight: 600; }
		</style>
        <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

	</head>
	<body>
		<nav class="navbar navbar-light bg-white shadow-sm">
			<div class="container">
				<a class="navbar-brand" href="index.php">Pulse Events</a>
				<div>
					<a class="btn btn-outline-dark" href="login.php">Sign in</a>
				</div>
			</div>
		</nav>

		<main class="container">
			<div class="card card-register shadow-sm">
				<div class="row g-0">
					<div class="col-md-5 d-none d-md-block bg-primary text-white p-5">
						<h3 class="mb-3">Create your account</h3>
						<p class="small">Join Pulse Events to book tickets quickly and manage your bookings.</p>
						<ul class="small">
							<li>Secure profiles</li>
							<li>Save payment &amp; preferences</li>
							<li>Order history</li>
						</ul>
					</div>
					<div class="col-md-7 p-4">
						<div class="p-3">
							<h4 class="mb-3">Sign up</h4>
							<?php if ($msg): ?>
								<div class="alert alert-success"><?= esc($msg) ?></div>
							<?php endif; ?>
							<?php if ($error): ?>
								<div class="alert alert-danger"><?= esc($error) ?></div>
							<?php endif; ?>

							<form id="registerForm" action="../backend/auth/register.php" method="post">
								<div class="row g-3">
									<input type="hidden" name="name" id="full_name">
									<div class="col-sm-6">
										<label class="form-label">First name</label>
										<input name="first_name" type="text" class="form-control" required>
									</div>
									<div class="col-sm-6">
										<label class="form-label">Last name</label>
										<input name="last_name" type="text" class="form-control" required>
									</div>

									<div class="col-12">
										<label class="form-label">Email</label>
										<input name="email" type="email" class="form-control" required>
									</div>

									<div class="col-md-6">
										<label class="form-label">Password</label>
										<input name="password" type="password" class="form-control" required>
									</div>
									<div class="col-md-6">
										<label class="form-label">Confirm password</label>
										<input name="confirm_password" type="password" class="form-control" required>
									</div>

									<div class="col-12">
										<label class="form-label">Phone (optional)</label>
										<input name="phone" type="tel" class="form-control">
									</div>

									<div class="col-12">
										<div class="form-check">
											<input class="form-check-input" type="checkbox" name="terms" id="terms" required>
											<label class="form-check-label small" for="terms">I agree to the Terms of Service</label>
										</div>
									</div>

									<div class="col-12">
										<button class="btn btn-primary w-100">Create account</button>
									</div>
								</div>
							</form>

							<div class="text-center mt-3 small text-secondary">Already have an account? <a href="login.php">Sign in</a></div>
						</div>
					</div>
				</div>
			</div>
		</main>

		<script src="assets/js/bootstrap.bundle.min.js"></script>
					<script>
					  // combine first and last name into hidden `name` field before submit
					  document.getElementById('registerForm').addEventListener('submit', function(e){
					    var f = this.querySelector('input[name="first_name"]').value.trim();
					    var l = this.querySelector('input[name="last_name"]').value.trim();
					    document.getElementById('full_name').value = (f + (l ? ' ' + l : '')).trim();
					  });
					</script>
	</body>
</html>
