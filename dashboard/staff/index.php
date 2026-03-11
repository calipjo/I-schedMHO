<?php
$base_url = '../../';
require_once __DIR__ . '/../../includes/require_staff.php';
require_once __DIR__ . '/../../config/db.php';

$page_title = 'Staff Dashboard';

// Fetch all appointments with client names
$appointments = [];
$stmt_apt = mysqli_prepare($conn, "
    SELECT a.id, a.appointment_date, a.appointment_time, a.service, a.purpose, a.status, a.created_at,
           a.is_for_dependent, a.dependent_name, a.dependent_relation, a.dependent_age,
           c.full_name AS client_name, c.email AS client_email, c.contact AS client_contact
    FROM appointments a
    JOIN client c ON c.id = a.client_id
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
mysqli_stmt_execute($stmt_apt);
$q_result = mysqli_stmt_get_result($stmt_apt);
while ($row = mysqli_fetch_assoc($q_result)) {
    $appointments[] = $row;
}

$pending = array_filter($appointments, function ($a) { return $a['status'] === 'pending'; });
$approved = array_filter($appointments, function ($a) { return $a['status'] === 'approved'; });

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="container">
    <h1 class="dashboard-title">Staff Dashboard</h1>
    <?php if (!empty($_SESSION['staff_msg'])): ?><div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['staff_msg']); unset($_SESSION['staff_msg']); ?></div><?php endif; ?>

    <div class="dash-cards">
        <div class="dash-card">
            <h3>Total Appointments</h3>
            <span class="num"><?php echo count($appointments); ?></span>
        </div>
        <div class="dash-card">
            <h3>Pending Approval</h3>
            <span class="num"><?php echo count($pending); ?></span>
        </div>
        <div class="dash-card">
            <h3>Approved</h3>
            <span class="num"><?php echo count($approved); ?></span>
        </div>
    </div>

    <div class="card">
        <h2>Appointments (approve or reject)</h2>
        <?php if (empty($appointments)): ?>
            <p>No appointments yet.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Client Name</th>
                        <th>For</th>
                        <th>Contact</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Service</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $a): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($a['client_name']); ?></td>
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
                        <td><?php echo htmlspecialchars($a['client_contact'] ?: $a['client_email']); ?></td>
                        <td><?php echo htmlspecialchars($a['appointment_date']); ?></td>
                        <td><?php echo !empty($a['appointment_time']) ? date('h:i A', strtotime($a['appointment_time'])) : '<em>To be set</em>'; ?></td>
                        <td><?php echo htmlspecialchars($a['service'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($a['purpose'] ?? '-'); ?></td>
                        <td><span class="badge badge-<?php echo $a['status']; ?>"><?php echo ucfirst($a['status']); ?></span></td>
                        <td class="table-actions">
                            <?php if ($a['status'] === 'pending'): ?>
                                <form method="post" action="approve.php" style="display:inline;">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generate_csrf_token()); ?>">
                                    <input type="hidden" name="id" value="<?php echo (int)$a['id']; ?>">
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                </form>
                                <form method="post" action="approve.php" style="display:inline; margin-left:6px;">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generate_csrf_token()); ?>">
                                    <input type="hidden" name="id" value="<?php echo (int)$a['id']; ?>">
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Confirm rejection?');">Reject</button>
                                </form>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
