<?php
$base_url = '../../';
require_once __DIR__ . '/../../includes/require_client.php';
require_once __DIR__ . '/../../config/db.php';

$page_title = 'Client Dashboard';
$client_id = (int) $_SESSION['user_id'];

// Services MHO offers (dropdown options)
$mho_services = [
    'Medical Certificate',
    'Health Consultation',
    'Vaccination',
    'Laboratory / Blood Test',
    'Dental',
    'Prenatal / Child Health',
    'Sanitary Permit',
    'Death Certificate',
    'Other'
];

// Define standard time slots for appointments (4 fixed 2-hour blocks)
$time_slots = [
    '08:00:00' => '8:00 AM – 10:00 AM',
    '10:00:00' => '10:00 AM – 12:00 PM',
    '13:00:00' => '1:00 PM – 3:00 PM',
    '15:00:00' => '3:00 PM – 5:00 PM'
];

// Selected date for showing available slots
$today = date('Y-m-d');
$selected_date = isset($_GET['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['date'])
    ? $_GET['date']
    : $today;

// Prevent loading page with past dates in URL - redirect to today
$selected_dt = null;
try {
    $selected_dt = new DateTime($selected_date);
} catch (Exception $e) {
    $selected_date = $today;
}

if ($selected_dt !== null) {
    $today_obj = new DateTime($today);
    if ($selected_dt < $today_obj) {
        // Redirect to today if a past date is in the URL
        header('Location: index.php');
        exit;
    }
}

// Determine if selected date falls on a weekend (Saturday/Sunday)
$is_weekend = false;
try {
    $selected_dt = new DateTime($selected_date);
    $day_of_week = (int) $selected_dt->format('N'); // 1 (Mon) .. 7 (Sun)
    if ($day_of_week >= 6) {
        $is_weekend = true;
    }
} catch (Exception $e) {
    $is_weekend = false;
}

// Fetch booked times for the selected date (pending or approved) – only for weekdays
$booked_times = [];
if (!$is_weekend) {
    $stmt_slots = mysqli_prepare($conn, "SELECT appointment_time FROM appointments WHERE appointment_date = ? AND appointment_time IS NOT NULL AND status IN ('pending', 'approved')");
    mysqli_stmt_bind_param($stmt_slots, 's', $selected_date);
    mysqli_stmt_execute($stmt_slots);
    $res_slots = mysqli_stmt_get_result($stmt_slots);
    while ($row = mysqli_fetch_assoc($res_slots)) {
        if (!empty($row['appointment_time'])) {
            $booked_times[] = $row['appointment_time'];
        }
    }
}

$appointments = [];
$stmt_app = mysqli_prepare($conn, "SELECT id, appointment_date, appointment_time, service, purpose, status, created_at, is_for_dependent, dependent_name, dependent_relation, dependent_age FROM appointments WHERE client_id = ? ORDER BY appointment_date DESC, appointment_time DESC");
mysqli_stmt_bind_param($stmt_app, 'i', $client_id);
mysqli_stmt_execute($stmt_app);
$q_res = mysqli_stmt_get_result($stmt_app);
while ($row = mysqli_fetch_assoc($q_res)) {
    $appointments[] = $row;
}

$pending_count = 0;
$approved_count = 0;
foreach ($appointments as $a) {
    if ($a['status'] === 'pending') $pending_count++;
    if ($a['status'] === 'approved') $approved_count++;
}

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="container">
    <h1 class="dashboard-title">Client Dashboard</h1>
    <?php if (!empty($_SESSION['book_success'])): ?><div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['book_success']); unset($_SESSION['book_success']); ?></div><?php endif; ?>
    <?php if (!empty($_SESSION['book_error'])): ?><div class="alert alert-error"><?php echo htmlspecialchars($_SESSION['book_error']); unset($_SESSION['book_error']); ?></div><?php endif; ?>
    <p class="alert alert-info">Book an appointment and track your requests here.</p>

    <div class="dash-cards">
        <div class="dash-card">
            <h3>My Appointments</h3>
            <span class="num"><?php echo count($appointments); ?></span>
        </div>
        <div class="dash-card">
            <h3>Pending</h3>
            <span class="num"><?php echo $pending_count; ?></span>
        </div>
        <div class="dash-card">
            <h3>Approved</h3>
            <span class="num"><?php echo $approved_count; ?></span>
        </div>
    </div>

    <div class="card">
        <h2>Book New Appointment</h2>
        <form method="post" action="book.php">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generate_csrf_token()); ?>">
            
            <div class="form-group">
                <label>Appointment For *</label>
                <select name="appointment_for" id="appointment_for" required onchange="toggleDependentFields()">
                    <option value="self">Myself</option>
                    <option value="dependent">Family Member / Dependent</option>
                </select>
            </div>
            
            <!-- Dependent Fields (hidden by default) -->
            <div id="dependent_fields" style="display: none;">
                <div class="form-group">
                    <label>Family Member's Name *</label>
                    <input type="text" name="dependent_name" id="dependent_name" placeholder="Full name of family member">
                </div>
                <div class="form-group">
                    <label>Relationship *</label>
                    <select name="dependent_relation" id="dependent_relation">
                        <option value="">-- Select relationship --</option>
                        <option value="Son">Son</option>
                        <option value="Daughter">Daughter</option>
                        <option value="Father">Father</option>
                        <option value="Mother">Mother</option>
                        <option value="Grandson">Grandson</option>
                        <option value="Granddaughter">Granddaughter</option>
                        <option value="Grandfather">Grandfather</option>
                        <option value="Grandmother">Grandmother</option>
                        <option value="Spouse">Spouse</option>
                        <option value="Sibling">Sibling</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Age *</label>
                    <input type="text" name="dependent_age" id="dependent_age" placeholder="e.g. 5 years old, 75 years old">
                </div>
            </div>
            
            <div class="form-group">
                <label>Service *</label>
                <select name="service" required>
                    <option value="">-- Select service --</option>
                    <?php foreach ($mho_services as $svc): ?>
                        <option value="<?php echo htmlspecialchars($svc); ?>"><?php echo htmlspecialchars($svc); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Preferred Date *</label>
                <input type="date" id="appointment_date" name="appointment_date" required min="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($selected_date); ?>" onchange="validateWeekday(this);">
            </div>
            <div class="form-group">
                <label>Available Time Slots *</label>
                <?php
                $has_available = false;
                if (!$is_weekend) {
                    foreach (array_keys($time_slots) as $slot_time) {
                        if (!in_array($slot_time, $booked_times, true)) {
                            $has_available = true;
                            break;
                        }
                    }
                }
                ?>
                <?php if ($is_weekend): ?>
                    <p class="no-slots-msg">IschedMHO is closed on Saturdays and Sundays. Please choose a weekday (Monday–Friday).</p>
                <?php elseif ($has_available): ?>
                    <div class="time-slots">
                        <?php foreach ($time_slots as $slot_time => $display_time):
                            $is_booked_slot = in_array($slot_time, $booked_times, true);
                            $slot_id = 'slot_' . str_replace(':', '', $slot_time);
                        ?>
                            <div class="time-slot-wrapper <?php echo $is_booked_slot ? 'slot-booked' : ''; ?>">
                                <input type="radio" id="<?php echo $slot_id; ?>" name="appointment_time" value="<?php echo htmlspecialchars($slot_time); ?>" <?php echo $is_booked_slot ? 'disabled' : ''; ?> <?php echo !$is_booked_slot ? 'required' : ''; ?>>
                                <label for="<?php echo $slot_id; ?>" class="time-slot-button <?php echo $is_booked_slot ? 'booked' : 'available'; ?>" <?php echo $is_booked_slot ? 'title="This slot is already booked. Please choose another time."' : ''; ?>>
                                    <?php if ($is_booked_slot): ?>
                                        <span style="text-decoration: line-through;"><?php echo $display_time; ?></span>
                                        <span style="display:block; font-size:0.75rem; margin-top:2px;">(Booked)</span>
                                    <?php else: ?>
                                        <?php echo $display_time; ?>
                                    <?php endif; ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <small style="display: block; margin-top: 8px; color: #64748b;">
                        <span style="color: #059669; font-weight: 600;">● Green slots</span> = Available for you
                        &nbsp;&nbsp;&nbsp;
                        <span style="color: #94a3b8; font-weight: 600;">● Gray slots (✕)</span> = Already booked - Not available
                    </small>
                <?php else: ?>
                    <p class="no-slots-msg">No available time slots for this date. Please choose another weekday.</p>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Purpose / Reason (optional)</label>
                <input type="text" name="purpose" placeholder="e.g. Additional notes">
            </div>
            <button type="submit" class="btn btn-primary">Submit Appointment Request</button>
        </form>
    </div>

    <div class="card">
        <h2>My Appointments</h2>
        <?php if (empty($appointments)): ?>
            <p>No appointments yet. Book one above.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>For</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Service</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th>Requested On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $a): ?>
                    <tr>
                        <td>
                            <?php if (!empty($a['is_for_dependent'])): ?>
                                <span title="<?php echo htmlspecialchars($a['dependent_name']); ?> (<?php echo htmlspecialchars($a['dependent_relation']); ?>, <?php echo htmlspecialchars($a['dependent_age']); ?>)">
                                    <strong><?php echo htmlspecialchars($a['dependent_name']); ?></strong><br>
                                    <small style="color: #f97316;">(<?php echo htmlspecialchars($a['dependent_relation']); ?>)</small>
                                </span>
                            <?php else: ?>
                                <span>Myself</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($a['appointment_date']); ?></td>
                        <td><?php echo !empty($a['appointment_time']) ? date('h:i A', strtotime($a['appointment_time'])) : '<em>To be set</em>'; ?></td>
                        <td><?php echo htmlspecialchars($a['service'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($a['purpose'] ?? '-'); ?></td>
                        <td><span class="badge badge-<?php echo $a['status']; ?>"><?php echo ucfirst($a['status']); ?></span></td>
                        <td><?php echo date('M j, Y', strtotime($a['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>System Features</h2>
        <p style="margin-bottom:16px; color: var(--mho-text-muted);">Comprehensive scheduling system with the following capabilities:</p>
        <ul style="margin-left:20px; line-height:1.8; color: var(--mho-text);">
            <li><strong>Easy Appointment Booking</strong> – Request appointments by selecting your preferred date and time slot from available options.</li>
            <li><strong>Service Selection</strong> – Choose from multiple MHO services (Medical Certificate, Health Consultation, Vaccination, etc.) so staff can prepare appropriately.</li>
            <li><strong>Real-time Status Tracking</strong> – Monitor your appointment status with three clear states: Pending (awaiting approval), Approved (confirmed with time), or Rejected (with reason).</li>
            <li><strong>Appointment History</strong> – View all your past and upcoming appointments in one place for easy reference.</li>
            <li><strong>Profile Management</strong> – Update your personal information including name, email, contact number, and barangay whenever needed.</li>
            <li><strong>Secure Authentication</strong> – Role-based login system ensuring data privacy with separate dashboards for Clients, Staff, and Administrators.</li>
            <li><strong>Professional Dark Theme Design</strong> – Modern, clean interface with orange accents for better user experience and reduced eye strain.</li>
            <li><strong>Staff Appointment Management</strong> – Staff can view, approve, and assign time slots to pending appointments efficiently.</li>
            <li><strong>Admin Account Management</strong> – Administrators can create and manage staff accounts and view comprehensive client records.</li>
            <li><strong>Responsive Design</strong> – Fully functional on desktop, tablet, and mobile devices for convenient access anytime, anywhere.</li>
            <li><strong>Business Hours Validation</strong> – System automatically prevents bookings outside business hours (Monday-Friday, closed weekends).</li>
            <li><strong>Improved Accessibility</strong> – Intuitive navigation with clear visual feedback and protective features to prevent invalid data entry.</li>
        </ul>
    </div>
</div>

<script>
function toggleDependentFields() {
    const appointmentFor = document.getElementById('appointment_for').value;
    const dependentFields = document.getElementById('dependent_fields');
    const dependentName = document.getElementById('dependent_name');
    const dependentRelation = document.getElementById('dependent_relation');
    const dependentAge = document.getElementById('dependent_age');
    
    if (appointmentFor === 'dependent') {
        dependentFields.style.display = 'block';
        dependentName.required = true;
        dependentRelation.required = true;
        dependentAge.required = true;
    } else {
        dependentFields.style.display = 'none';
        dependentName.required = false;
        dependentRelation.required = false;
        dependentAge.required = false;
        dependentName.value = '';
        dependentRelation.value = '';
        dependentAge.value = '';
    }
}

// Set minimum date to today on page load
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('appointment_date');
    if (dateInput) {
        // Get today's date in local time
        const today = new Date();
        const year = today.getFullYear();
        const month = String(today.getMonth() + 1).padStart(2, '0');
        const day = String(today.getDate()).padStart(2, '0');
        const todayString = `${year}-${month}-${day}`;
        
        // Set the min attribute to today (this disables past dates in the date picker)
        dateInput.min = todayString;
        
        // If the current value is in the past, reset to today
        if (dateInput.value && dateInput.value < todayString) {
            dateInput.value = todayString;
            // Redirect to refresh with today
            window.location.href = 'index.php?date=' + todayString;
        }
    }
});

function validateWeekday(input) {
    const selectedDate = new Date(input.value + 'T00:00:00');
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const dayOfWeek = selectedDate.getDay(); // 0 = Sunday, 6 = Saturday
    
    // Check if date is in the past
    if (selectedDate < today) {
        alert('You cannot select a past date. Please select today or a future date.');
        // Reset to today
        const dateString = today.toISOString().split('T')[0];
        input.value = dateString;
        document.location = 'index.php?date=' + dateString;
        return;
    }
    
    if (dayOfWeek === 0 || dayOfWeek === 6) {
        alert('Please select a weekday (Monday – Friday). Saturdays and Sundays are closed.');
        // Find the next weekday
        let nextDate = new Date(today);
        nextDate.setDate(nextDate.getDate() + 1);
        while (nextDate.getDay() === 0 || nextDate.getDay() === 6) {
            nextDate.setDate(nextDate.getDate() + 1);
        }
        const dateString = nextDate.toISOString().split('T')[0];
        input.value = dateString;
        // Redirect to show available times for the next weekday
        document.location = 'index.php?date=' + dateString;
    } else {
        // Valid weekday, load the page with available times
        document.location = 'index.php?date=' + input.value;
    }
}
</script>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
