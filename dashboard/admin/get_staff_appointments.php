<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$staff_id = (int)($_GET['id'] ?? 0);

if ($staff_id === 0) {
    echo json_encode(['error' => 'Invalid staff ID']);
    exit;
}

// Get staff appointments
$stmt = mysqli_prepare($conn, "SELECT a.service_type, a.appointment_date, a.scheduled_time, a.status, a.notes, c.full_name as client_name FROM appointments a LEFT JOIN users c ON a.client_id = c.id WHERE a.staff_id = ? ORDER BY a.appointment_date DESC");
mysqli_stmt_bind_param($stmt, 'i', $staff_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$appointments = [];
while ($row = mysqli_fetch_assoc($result)) {
    $appointments[] = $row;
}

echo json_encode(['appointments' => $appointments, 'count' => count($appointments)]);
?>
