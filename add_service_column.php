<?php
/**
 * Run this ONCE to add the 'service' column to appointments table.
 * Delete this file after running.
 */
require_once __DIR__ . '/config/db.php';

$check = mysqli_query($conn, "SHOW COLUMNS FROM appointments LIKE 'service'");
if ($check && mysqli_num_rows($check) > 0) {
    echo "<p>Column 'service' already exists. Nothing to do.</p>";
} else {
    if (mysqli_query($conn, "ALTER TABLE appointments ADD COLUMN service VARCHAR(100) NULL AFTER appointment_time")) {
        echo "<p style='color:green;'><strong>Success!</strong> Column 'service' added to appointments table.</p>";
    } else {
        echo "<p style='color:red;'>Error: " . htmlspecialchars(mysqli_error($conn)) . "</p>";
    }
}
echo "<p><a href='dashboard/client/'>Go to Client Dashboard</a></p>";
echo "<p style='color:#666;'>Delete this file (add_service_column.php) after running.</p>";
