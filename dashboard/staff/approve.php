<?php
$base_url = '../../';
require_once __DIR__ . '/../../includes/require_staff.php';
require_once __DIR__ . '/../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token']))) {
    $_SESSION['staff_msg'] = 'Invalid request. Please try again.';
    header('Location: index.php');
    exit;
}

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$status = $_GET['status'] ?? $_POST['status'] ?? '';

if ($id && in_array($status, ['approved', 'rejected'])) {
    $stmt = mysqli_prepare($conn, "UPDATE appointments SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'si', $status, $id);
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['staff_msg'] = 'Appointment ' . $status . ' successfully.';
    }
}
header('Location: index.php');
exit;
