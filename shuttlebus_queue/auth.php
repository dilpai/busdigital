<?php
/**
 * AUTH HELPER - Session management and role guards
 */

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

function auth_login($userId, $username, $role) {
	$_SESSION['user_id'] = $userId;
	$_SESSION['username'] = $username;
	$_SESSION['role'] = $role;
}

function auth_logout() {
	$_SESSION = [];
	if (ini_get('session.use_cookies')) {
		$params = session_get_cookie_params();
		setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
	}
	session_destroy();
}

function is_logged_in() {
	return isset($_SESSION['user_id']);
}

function current_username() {
	return isset($_SESSION['username']) ? $_SESSION['username'] : null;
}

function current_role() {
	return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}

function require_login() {
	if (!is_logged_in()) {
		header('Location: login.php');
		exit;
	}
}

function require_role($role) {
	require_login();
	if (current_role() !== $role) {
		header('HTTP/1.1 403 Forbidden');
		echo 'Akses ditolak';
		exit;
	}
}

function require_admin() {
	require_role('admin');
}

?>

