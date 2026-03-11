<?php
$base_url = '../../';
require_once __DIR__ . '/../../includes/require_admin.php';
require_once __DIR__ . '/../../config/db.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id) {
    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ? AND role = 'staff'");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    if (mysqli_stmt_execute($stmt) && mysqli_affected_rows($conn) > 0) {
        $_SESSION['admin_msg'] = 'Staff account deleted.';
    }
}
header('Location: index.php');
exit;
