<?php
$base_url = '../../';
require_once __DIR__ . '/../../includes/require_admin.php';
require_once __DIR__ . '/../../config/db.php';

$page_title = 'Admin Dashboard';

// All clients (records)
$clients = [];
$q = mysqli_query($conn, "SELECT id, username, full_name, email, contact, barangay, created_at FROM client ORDER BY full_name");
while ($row = mysqli_fetch_assoc($q)) {
    $clients[] = $row;
}

// All staff
$staff_list = [];
$q2 = mysqli_query($conn, "SELECT id, username, full_name, email, created_at FROM staff ORDER BY full_name");
while ($row = mysqli_fetch_assoc($q2)) {
    $staff_list[] = $row;
}

$admin_msg = $_SESSION['admin_msg'] ?? '';
unset($_SESSION['admin_msg']);

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="container">
    <h1 class="dashboard-title">Admin Dashboard</h1>
    <?php if ($admin_msg): ?><div class="alert alert-success"><?php echo htmlspecialchars($admin_msg); ?></div><?php endif; ?>

    <div class="dash-cards">
        <div class="dash-card" id="clients-card" style="cursor: pointer;" onclick="toggleClientsModal()">
            <h3>Total Clients</h3>
            <span class="num"><?php echo count($clients); ?></span>
            <p style="font-size: 0.8rem; color: var(--mho-text-muted); margin-top: 12px;">Click to view all clients</p>
        </div>
        <div class="dash-card" id="staff-card" style="cursor: pointer;" onclick="toggleStaffModal()">
            <h3>Staff Accounts</h3>
            <span class="num"><?php echo count($staff_list); ?></span>
            <p style="font-size: 0.8rem; color: var(--mho-text-muted); margin-top: 12px;">Click to view all staff</p>
        </div>
    </div>

    <!-- Clients Modal -->
    <div id="clients-modal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>All Clients</h2>
                <button class="modal-close" onclick="toggleClientsModal()">&times;</button>
            </div>
            <div class="modal-body">
                <?php if (empty($clients)): ?>
                    <p>No clients registered yet.</p>
                <?php else: ?>
                    <div class="clients-list">
                        <?php foreach ($clients as $client): ?>
                        <div class="client-item" onclick="showClientAppointments(<?php echo (int)$client['id']; ?>, '<?php echo htmlspecialchars($client['full_name']); ?>')">
                            <div class="client-info">
                                <h4><?php echo htmlspecialchars($client['full_name']); ?></h4>
                                <p class="muted"><strong>Username:</strong> <?php echo htmlspecialchars($client['username']); ?></p>
                                <p class="muted"><strong>Email:</strong> <?php echo htmlspecialchars($client['email']); ?></p>
                                <p class="muted"><strong>Contact:</strong> <?php echo htmlspecialchars($client['contact'] ?? 'N/A'); ?></p>
                                <p class="muted"><strong>Registered:</strong> <?php echo date('M j, Y', strtotime($client['created_at'])); ?></p>
                            </div>
                            <div class="client-action">
                                <span class="view-btn">View Appointments →</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Appointments Modal -->
    <div id="appointments-modal" class="modal" style="display: none;">
        <div class="modal-content modal-lg">
            <div class="modal-header">
                <h2>Appointments - <span id="client-name"></span></h2>
                <button class="modal-close" onclick="closeAppointmentsModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div id="appointments-container"></div>
            </div>
        </div>
    </div>

    <!-- Staff Modal -->
    <div id="staff-modal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>All Staff Members</h2>
                <button class="modal-close" onclick="toggleStaffModal()">&times;</button>
            </div>
            <div class="modal-body">
                <?php if (empty($staff_list)): ?>
                    <p>No staff accounts created yet.</p>
                <?php else: ?>
                    <div class="clients-list">
                        <?php foreach ($staff_list as $staff): ?>
                        <div class="client-item" onclick="showStaffActivity(<?php echo (int)$staff['id']; ?>, '<?php echo htmlspecialchars($staff['full_name']); ?>')">
                            <div class="client-info">
                                <h4><?php echo htmlspecialchars($staff['full_name']); ?></h4>
                                <p class="muted"><strong>Username:</strong> <?php echo htmlspecialchars($staff['username']); ?></p>
                                <p class="muted"><strong>Email:</strong> <?php echo htmlspecialchars($staff['email'] ?? 'N/A'); ?></p>
                                <p class="muted"><strong>Created:</strong> <?php echo date('M j, Y', strtotime($staff['created_at'])); ?></p>
                            </div>
                            <div class="client-action">
                                <span class="view-btn">View Activity →</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Staff Activity Modal -->
    <div id="staff-activity-modal" class="modal" style="display: none;">
        <div class="modal-content modal-lg">
            <div class="modal-header">
                <h2>Activity - <span id="staff-name"></span></h2>
                <button class="modal-close" onclick="closeStaffActivityModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div id="staff-activity-container"></div>
            </div>
        </div>
    </div>

    <!-- All Client Records section hidden initially -->
    <div id="records-section" style="display: none;">
        <div class="card">
            <h2>All Client Records</h2>
            <?php if (empty($clients)): ?>
                <p>No client registrations yet.</p>
            <?php else: ?>
<table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Registered On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $i => $c): ?>
                        <tr>
                            <td><?php echo $i + 1; ?></td>
                            <td><?php echo htmlspecialchars($c['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($c['username']); ?></td>
                            <td><?php echo htmlspecialchars($c['email']); ?></td>
                            <td><?php echo htmlspecialchars($c['contact'] ?? '-'); ?></td>
                            <td><?php echo date('M j, Y', strtotime($c['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <h2>Create Staff Account (temporary username & password)</h2>
        <form method="post" action="create_staff.php">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generate_csrf_token()); ?>">
            <div class="form-group">
                <label>Username *</label>
                <input type="text" name="username" required placeholder="Temporary username for staff">
            </div>
            <div class="form-group">
                <label>Password *</label>
                <input type="password" name="password" required placeholder="Temporary password">
            </div>
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="full_name" required placeholder="Staff full name">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="staff@mho.gov">
            </div>
            <button type="submit" class="btn btn-primary">Create Staff Account</button>
        </form>
    </div>

    <div class="card">
        <h2>Staff Accounts (delete if needed)</h2>
        <?php if (empty($staff_list)): ?>
            <p>No staff accounts. Create one above.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($staff_list as $s): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($s['username']); ?></td>
                        <td><?php echo htmlspecialchars($s['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($s['email'] ?? '-'); ?></td>
                        <td><?php echo date('M j, Y', strtotime($s['created_at'])); ?></td>
                        <td>
                            <a href="delete_staff.php?id=<?php echo (int)$s['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this staff account?');">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<script>
function toggleClientsModal() {
    const modal = document.getElementById('clients-modal');
    modal.style.display = modal.style.display === 'none' ? 'flex' : 'none';
}

function toggleStaffModal() {
    const modal = document.getElementById('staff-modal');
    modal.style.display = modal.style.display === 'none' ? 'flex' : 'none';
}

function closeAppointmentsModal() {
    document.getElementById('appointments-modal').style.display = 'none';
    document.getElementById('clients-modal').style.display = 'flex';
}

function closeStaffActivityModal() {
    document.getElementById('staff-activity-modal').style.display = 'none';
    document.getElementById('staff-modal').style.display = 'flex';
}

function showClientAppointments(clientId, clientName) {
    document.getElementById('client-name').textContent = clientName;
    document.getElementById('appointments-container').innerHTML = '<p>Loading...</p>';
    document.getElementById('appointments-modal').style.display = 'flex';
    
    fetch('get_client_appointments.php?id=' + clientId)
        .then(response => response.json())
        .then(data => {
            if (data.appointments && data.appointments.length > 0) {
                let html = '<table><thead><tr><th>For</th><th>Service</th><th>Date</th><th>Time</th><th>Status</th><th>Notes</th></tr></thead><tbody>';
                data.appointments.forEach(apt => {
                    html += '<tr><td>' + apt.for + '</td><td>' + apt.service + '</td><td>' + apt.date + '</td><td>' + apt.time + '</td><td><span class="badge badge-' + apt.status.toLowerCase() + '">' + apt.status + '</span></td><td>' + (apt.notes || '-') + '</td></tr>';
                });
                html += '</tbody></table>';
                document.getElementById('appointments-container').innerHTML = html;
            } else {
                document.getElementById('appointments-container').innerHTML = '<p>No appointments found for this client.</p>';
            }
        })
        .catch(error => {
            document.getElementById('appointments-container').innerHTML = '<p>Error loading appointments.</p>';
        });
}

function showStaffActivity(staffId, staffName) {
    document.getElementById('staff-name').textContent = staffName;
    document.getElementById('staff-activity-container').innerHTML = '<p>Loading...</p>';
    document.getElementById('staff-activity-modal').style.display = 'flex';
    
    fetch('get_staff_activity.php?id=' + staffId)
        .then(response => response.json())
        .then(data => {
            if (data.activity && data.activity.length > 0) {
                let html = '<table><thead><tr><th>Client</th><th>Service</th><th>Date</th><th>Status</th><th>Approved Time</th><th>Notes</th></tr></thead><tbody>';
                data.activity.forEach(item => {
                    html += '<tr><td>' + item.client_name + '</td><td>' + item.service + '</td><td>' + item.date + '</td><td><span class="badge badge-' + item.status.toLowerCase() + '">' + item.status + '</span></td><td>' + (item.time || '-') + '</td><td>' + (item.notes || '-') + '</td></tr>';
                });
                html += '</tbody></table>';
                document.getElementById('staff-activity-container').innerHTML = html;
            } else {
                document.getElementById('staff-activity-container').innerHTML = '<p>No appointment activity found for this staff member.</p>';
            }
        })
        .catch(error => {
            document.getElementById('staff-activity-container').innerHTML = '<p>Error loading activity.</p>';
        });
}

// Close modals when clicking outside
window.onclick = function(event) {
    const clientsModal = document.getElementById('clients-modal');
    const staffModal = document.getElementById('staff-modal');
    const appointmentsModal = document.getElementById('appointments-modal');
    const staffActivityModal = document.getElementById('staff-activity-modal');
    if (event.target === clientsModal) {
        clientsModal.style.display = 'none';
    }
    if (event.target === staffModal) {
        staffModal.style.display = 'none';
    }
    if (event.target === appointmentsModal) {
        closeAppointmentsModal();
    }
    if (event.target === staffActivityModal) {
        closeStaffActivityModal();
    }
}
</script>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
