<?php
session_start();
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/require_admin.php';

// Verify client ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Client ID required']);
    exit;
}

$client_id = (int)$_GET['id'];

// Fetch client appointments
$query = "SELECT service, appointment_date as date, appointment_time as time, status, notes, 
          is_for_dependent, dependent_name, dependent_relation, dependent_age 
          FROM appointments WHERE client_id = ? ORDER BY appointment_date DESC";
$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
    exit;
}

mysqli_stmt_bind_param($stmt, 'i', $client_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$appointments = [];
while ($row = mysqli_fetch_assoc($result)) {
    $for = 'Myself';
    if (!empty($row['is_for_dependent'])) {
        $for = htmlspecialchars($row['dependent_name']) . ' (' . htmlspecialchars($row['dependent_relation']) . ', ' . htmlspecialchars($row['dependent_age']) . ')';
    }
    $appointments[] = [
        'for' => $for,
        'service' => htmlspecialchars($row['service']),
        'date' => date('M j, Y', strtotime($row['date'])),
        'time' => $row['time'] ? date('h:i A', strtotime($row['time'])) : 'TBD',
        'status' => htmlspecialchars($row['status']),
        'notes' => $row['notes'] ? htmlspecialchars($row['notes']) : ''
    ];
}

mysqli_stmt_close($stmt);

// Return JSON response
header('Content-Type: application/json');
echo json_encode(['appointments' => $appointments]);
?>
