<?php
require_once 'db_connect.php';
require_once 'auth.php';

$error = '';
$success = '';

if (is_logged_in()) {
	header('Location: index.php');
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$username = isset($_POST['username']) ? clean_input($_POST['username']) : '';
	$password = isset($_POST['password']) ? $_POST['password'] : '';
	$confirm  = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

	if ($username && $password && $confirm) {
		if ($password !== $confirm) {
			$error = 'Konfirmasi password tidak cocok';
		} else {
			// Cek username sudah ada
			$check = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ? LIMIT 1");
			mysqli_stmt_bind_param($check, "s", $username);
			mysqli_stmt_execute($check);
			$res = mysqli_stmt_get_result($check);
			$exists = mysqli_fetch_assoc($res);
			mysqli_stmt_close($check);

			if ($exists) {
				$error = 'Username sudah digunakan';
			} else {
				$hash = password_hash($password, PASSWORD_BCRYPT);
				$role = 'user';
				$stmt = mysqli_prepare($conn, "INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)");
				mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $role);
				if (mysqli_stmt_execute($stmt)) {
					mysqli_stmt_close($stmt);
					$success = 'Registrasi berhasil. Silakan login.';
				} else {
					mysqli_stmt_close($stmt);
					$error = 'Gagal registrasi. Coba lagi.';
				}
			}
		}
	} else {
		$error = 'Mohon isi semua kolom';
	}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Register - Shuttle Bus</title>
	<link rel="stylesheet" href="assets/css/style.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
	<div class="container">
		<header>
			<div class="logo">
				<i class="fas fa-bus"></i>
				<h1>Register</h1>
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
					<i class="fas fa-user-plus"></i>
					<h2>Buat Akun</h2>
				</div>
				<div class="card-body">
					<?php if (!empty($error)): ?>
						<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
					<?php endif; ?>
					<?php if (!empty($success)): ?>
						<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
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
						<div class="form-group">
							<label for="confirm_password"><i class="fas fa-lock"></i> Konfirmasi Password</label>
							<input type="password" id="confirm_password" name="confirm_password" class="form-control" required placeholder="Ulangi password">
						</div>
						<button type="submit" class="btn btn-primary btn-large">
							<i class="fas fa-user-plus"></i> Daftar
						</button>
					</form>

					<div style="margin-top:12px;">
						Sudah punya akun? <a href="login.php">Login</a>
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

