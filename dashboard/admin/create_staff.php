<?php
$base_url = '../../';
require_once __DIR__ . '/../../includes/require_admin.php';
require_once __DIR__ . '/../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    $_SESSION['admin_msg'] = 'Invalid request. Please try again.';
    header('Location: index.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');

if (strlen($username) < 3 || strlen($password) < 6 || empty($full_name)) {
    $_SESSION['admin_msg'] = 'Username (min 3), password (min 6), and full name are required.';
    header('Location: index.php');
    exit;
}

$check = mysqli_prepare($conn, "SELECT id FROM staff WHERE username = ?");
mysqli_stmt_bind_param($check, 's', $username);
mysqli_stmt_execute($check);
$res = mysqli_stmt_get_result($check);
if (mysqli_num_rows($res) > 0) {
    $_SESSION['admin_msg'] = 'Username already exists.';
    header('Location: index.php');
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($conn, "INSERT INTO staff (username, password, full_name, email) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'ssss', $username, $hash, $full_name, $email);
if (mysqli_stmt_execute($stmt)) {
    $_SESSION['admin_msg'] = "Staff account created successfully. Username: $username. Please share the credentials securely with the staff member.";
} else {
    $_SESSION['admin_msg'] = 'Failed to create staff account.';
}
header('Location: index.php');
exit;

