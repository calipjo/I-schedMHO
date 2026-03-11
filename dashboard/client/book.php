<?php
$base_url = '../../';
require_once __DIR__ . '/../../includes/require_client.php';
require_once __DIR__ . '/../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    $_SESSION['book_error'] = 'Invalid request. Please try again.';
    header('Location: index.php');
    exit;
}

$client_id = (int) $_SESSION['user_id'];
$appointment_for = $_POST['appointment_for'] ?? 'self';
$date = $_POST['appointment_date'] ?? '';
$time = $_POST['appointment_time'] ?? '';
$service = trim($_POST['service'] ?? '');
$purpose = trim($_POST['purpose'] ?? '');

// Dependent fields
$is_for_dependent = 0;
$dependent_name = null;
$dependent_relation = null;
$dependent_age = null;

if ($appointment_for === 'dependent') {
    $is_for_dependent = 1;
    $dependent_name = trim($_POST['dependent_name'] ?? '');
    $dependent_relation = $_POST['dependent_relation'] ?? '';
    $dependent_age = trim($_POST['dependent_age'] ?? '');
    
    if (empty($dependent_name) || empty($dependent_relation) || empty($dependent_age)) {
        $_SESSION['book_error'] = 'Please fill in all family member details.';
        header('Location: index.php?date=' . urlencode($date));
        exit;
    }
}

// Basic validations
if (empty($date)) {
    $_SESSION['book_error'] = 'Date is required.';
    header('Location: index.php');
    exit;
}

// Prevent booking for past dates
$today = new DateTime('today');
$selected_date_obj = new DateTime($date);
if ($selected_date_obj < $today) {
    $_SESSION['book_error'] = 'You cannot book an appointment for a past date. Please select today or a future date.';
    header('Location: index.php');
    exit;
}
if (empty($service)) {
    $_SESSION['book_error'] = 'Please select a service.';
    header('Location: index.php');
    exit;
}
if (empty($time)) {
    $_SESSION['book_error'] = 'Please select a time slot.';
    header('Location: index.php?date=' . urlencode($date));
    exit;
}

// Enforce Monday–Friday only (Philippine MHO/RHU schedule)
$dt = DateTime::createFromFormat('Y-m-d', $date);
if (!$dt || (int)$dt->format('N') >= 6) {
    $_SESSION['book_error'] = 'Appointments are only available Monday to Friday (8:00 AM – 5:00 PM).';
    header('Location: index.php?date=' . urlencode($date));
    exit;
}

// Ensure time is one of the 4 allowed 2-hour blocks
$allowed_slots = ['08:00:00', '10:00:00', '13:00:00', '15:00:00'];
if (!in_array($time, $allowed_slots, true)) {
    $_SESSION['book_error'] = 'Invalid time slot selected.';
    header('Location: index.php?date=' . urlencode($date));
    exit;
}

// Check if selected slot is already booked (pending or approved)
$check = mysqli_prepare($conn, "SELECT id FROM appointments WHERE appointment_date = ? AND appointment_time = ? AND status IN ('pending', 'approved')");
mysqli_stmt_bind_param($check, 'ss', $date, $time);
mysqli_stmt_execute($check);
$res_check = mysqli_stmt_get_result($check);
if (mysqli_num_rows($res_check) > 0) {
    $_SESSION['book_error'] = 'This time slot has already been booked by another client. Please select a different time.';
    header('Location: index.php?date=' . urlencode($date));
    exit;
}

// Insert new appointment with dependent fields
$stmt = mysqli_prepare($conn, "INSERT INTO appointments (client_id, appointment_date, appointment_time, service, purpose, status, is_for_dependent, dependent_name, dependent_relation, dependent_age) VALUES (?, ?, ?, ?, ?, 'pending', ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'isssssiss', $client_id, $date, $time, $service, $purpose, $is_for_dependent, $dependent_name, $dependent_relation, $dependent_age);
if (mysqli_stmt_execute($stmt)) {
    $_SESSION['book_success'] = 'Appointment request submitted. Wait for staff approval.';
} else {
    $_SESSION['book_error'] = 'Failed to submit. Please try again.';
}
header('Location: index.php?date=' . urlencode($date));
exit;
