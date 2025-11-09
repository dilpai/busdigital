<?php
require_once 'db_connect.php';
require_once 'auth.php';

$error = '';

if (is_logged_in()) {
	$role = current_role();
	if ($role === 'admin') {
		header('Location: admin.php');
		exit;
	}
	header('Location: index.php');
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$username = isset($_POST['username']) ? clean_input($_POST['username']) : '';
	$password = isset($_POST['password']) ? $_POST['password'] : '';

	if ($username && $password) {
		$query = "SELECT id, username, password_hash, role FROM users WHERE username = ? LIMIT 1";
		$stmt = mysqli_prepare($conn, $query);
		mysqli_stmt_bind_param($stmt, "s", $username);
		mysqli_stmt_execute($stmt);
		$result = mysqli_stmt_get_result($stmt);
		$user = mysqli_fetch_assoc($result);
		mysqli_stmt_close($stmt);

		if ($user && password_verify($password, $user['password_hash'])) {
			auth_login($user['id'], $user['username'], $user['role']);
			if ($user['role'] === 'admin') {
				header('Location: admin.php');
				exit;
			}
			header('Location: index.php');
			exit;
		} else {
			$error = 'Username atau password salah';
		}
	} else {
		$error = 'Mohon isi username dan password';
	}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login - Shuttle Bus</title>
	<link rel="stylesheet" href="assets/css/style.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
	<div class="container">
		<header>
			<div class="logo">
				<i class="fas fa-bus"></i>
				<h1>Login</h1>
			</div>
			<nav>
				<a href="index.php">Ambil Nomor</a>
				<a href="status.php">Status Antrian</a>
				<a href="admin.php">Admin</a>
			</nav>
		</header>

		<main class="content">
			<div class="card" style="max-width:480px;margin:0 auto;">
				<div class="card-header">
					<i class="fas fa-right-to-bracket"></i>
					<h2>Masuk</h2>
				</div>
				<div class="card-body">
					<?php if (!empty($error)): ?>
						<div class="alert alert-danger">
							<i class="fas fa-exclamation-circle"></i>
							<?php echo $error; ?>
						</div>
					<?php endif; ?>

					<form method="POST" action="" class="queue-form">
						<div class="form-group">
							<label for="username"><i class="fas fa-user"></i> Username</label>
							<input type="text" id="username" name="username" class="form-control" required placeholder="Masukkan username">
						</div>
						<div class="form-group">
							<label for="password"><i class="fas fa-lock"></i> Password</label>
							<input type="password" id="password" name="password" class="form-control" required placeholder="Masukkan password">
						</div>
						<button type="submit" class="btn btn-primary btn-large">
							<i class="fas fa-right-to-bracket"></i> Login
						</button>
					</form>
					<div style="margin-top:12px;">
						Belum punya akun? <a href="register.php">Register</a>
					</div>
				</div>
			</div>
		</main>

		<footer>
			<p>&copy; 2024 Sistem Antrian Shuttle Bus. All rights reserved.</p>
		</footer>
	</div>
</body>
</html>

