<?php
$base_url = '../../';
require_once __DIR__ . '/../../includes/require_client.php';
require_once __DIR__ . '/../../config/db.php';

$page_title = 'Update Profile';
$client_id = (int) $_SESSION['user_id'];

$error = '';
$success = '';

// Load current profile
$stmt = mysqli_prepare($conn, "SELECT username, full_name, email, contact, barangay FROM client WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $client_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($res);
if (!$user) {
    header('Location: index.php');
    exit;
}

// Parse full_name into first, middle, last
$name_parts = explode(' ', trim($user['full_name']));
$user['first_name'] = $name_parts[0] ?? '';
$user['middle_name'] = (count($name_parts) > 2) ? $name_parts[1] : '';
$user['last_name'] = (count($name_parts) > 2) ? $name_parts[2] : ((count($name_parts) > 1) ? $name_parts[1] : '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $error = 'Invalid request. Please try again.';
    } else {
        $first_name = trim($_POST['first_name'] ?? '');
        $middle_name = trim($_POST['middle_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        $full_name = trim($first_name . ' ' . $middle_name . ' ' . $last_name);
        // Email is fixed and cannot be changed - use existing value from database
        $email     = $user['email'];
        $contact   = trim($_POST['contact'] ?? '');
        $barangay  = trim($_POST['barangay'] ?? '');
        $current_password = $_POST['current_password'] ?? '';
        $new_password     = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (empty($first_name) || empty($last_name)) {
            $error = 'First name and last name are required.';
        } else {
            // Check email not taken by another user (excluding self)
            $check = mysqli_prepare($conn, "SELECT id FROM client WHERE email = ? AND id != ?");
            mysqli_stmt_bind_param($check, 'si', $email, $client_id);
            mysqli_stmt_execute($check);
            $r = mysqli_stmt_get_result($check);
            if (mysqli_num_rows($r) > 0) {
                $error = 'Email is already used by another account.';
            } else {
                $change_password = false;
                if (!empty($new_password)) {
                    if (strlen($new_password) < 6) {
                        $error = 'New password must be at least 6 characters.';
                    } elseif ($new_password !== $confirm_password) {
                        $error = 'New passwords do not match.';
                    } else {
                        $verify = mysqli_prepare($conn, "SELECT password FROM client WHERE id = ?");
                        mysqli_stmt_bind_param($verify, 'i', $client_id);
                        mysqli_stmt_execute($verify);
                        $vres = mysqli_stmt_get_result($verify);
                        $row = mysqli_fetch_assoc($vres);
                        if (!$row || !password_verify($current_password, $row['password'])) {
                            $error = 'Current password is incorrect.';
                        } else {
                            $change_password = true;
                        }
                    }
                }

                if (empty($error)) {
                    if ($change_password) {
                        $hash = password_hash($new_password, PASSWORD_DEFAULT);
                        $stmt = mysqli_prepare($conn, "UPDATE client SET full_name = ?, email = ?, contact = ?, barangay = ?, password = ? WHERE id = ?");
                        mysqli_stmt_bind_param($stmt, 'sssssi', $full_name, $email, $contact, $barangay, $hash, $client_id);
                    } else {
                        $stmt = mysqli_prepare($conn, "UPDATE client SET full_name = ?, email = ?, contact = ?, barangay = ? WHERE id = ?");
                        mysqli_stmt_bind_param($stmt, 'ssssi', $full_name, $email, $contact, $barangay, $client_id);
                    }
                    if (mysqli_stmt_execute($stmt)) {
                        $_SESSION['full_name'] = $full_name;
                        $success = 'Profile updated successfully.';
                        $user['full_name'] = $full_name;
                        $user['first_name'] = $first_name;
                        $user['middle_name'] = $middle_name;
                        $user['last_name'] = $last_name;
                        $user['email'] = $email;
                        $user['contact'] = $contact;
                        $user['barangay'] = $barangay;
                    } else {
                        $error = 'Update failed. Please try again.';
                    }
                }
            }
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="container">
    <h1 style="margin-bottom:20px;">Update Profile</h1>
    <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <div class="card">
        <h2>Personal Information</h2>
        <form method="post" action="">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generate_csrf_token()); ?>">
            <div class="form-group">
                <label>Email *</label>
                <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="background:#f1f5f9; color:#64748b;">
                <small style="color:#64748b;">Email cannot be changed.</small>
            </div>
            <div class="form-group">
                <label>First Name *</label>
                <input type="text" name="first_name" required value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Middle Name</label>
                <input type="text" name="middle_name" value="<?php echo htmlspecialchars($user['middle_name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Last Name *</label>
                <input type="text" name="last_name" required value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="contact" value="<?php echo htmlspecialchars($user['contact'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Barangay</label>
                <select name="barangay" class="form-control">
                    <option value="">Select Barangay</option>
                    <option value="Bensican" <?php echo (($user['barangay'] ?? '') === 'Bensican') ? 'selected' : ''; ?>>Bensican</option>
                    <option value="Cabitnongan" <?php echo (($user['barangay'] ?? '') === 'Cabitnongan') ? 'selected' : ''; ?>>Cabitnongan</option>
                    <option value="Cabuloan" <?php echo (($user['barangay'] ?? '') === 'Cabuloan') ? 'selected' : ''; ?>>Cabuloan</option>
                    <option value="Cacabugaoan" <?php echo (($user['barangay'] ?? '') === 'Cacabugaoan') ? 'selected' : ''; ?>>Cacabugaoan</option>
                    <option value="Calanutian" <?php echo (($user['barangay'] ?? '') === 'Calanutian') ? 'selected' : ''; ?>>Calanutian</option>
                    <option value="Calaocan" <?php echo (($user['barangay'] ?? '') === 'Calaocan') ? 'selected' : ''; ?>>Calaocan</option>
                    <option value="Camangaan" <?php echo (($user['barangay'] ?? '') === 'Camangaan') ? 'selected' : ''; ?>>Camangaan</option>
                    <option value="Camindoroan" <?php echo (($user['barangay'] ?? '') === 'Camindoroan') ? 'selected' : ''; ?>>Camindoroan</option>
                    <option value="Casaratan" <?php echo (($user['barangay'] ?? '') === 'Casaratan') ? 'selected' : ''; ?>>Casaratan</option>
                    <option value="Dalumpinas" <?php echo (($user['barangay'] ?? '') === 'Dalumpinas') ? 'selected' : ''; ?>>Dalumpinas</option>
                    <option value="Fianza" <?php echo (($user['barangay'] ?? '') === 'Fianza') ? 'selected' : ''; ?>>Fianza</option>
                    <option value="Lungao" <?php echo (($user['barangay'] ?? '') === 'Lungao') ? 'selected' : ''; ?>>Lungao</option>
                    <option value="Malico" <?php echo (($user['barangay'] ?? '') === 'Malico') ? 'selected' : ''; ?>>Malico</option>
                    <option value="Malilion" <?php echo (($user['barangay'] ?? '') === 'Malilion') ? 'selected' : ''; ?>>Malilion</option>
                    <option value="Nagkaysa" <?php echo (($user['barangay'] ?? '') === 'Nagkaysa') ? 'selected' : ''; ?>>Nagkaysa</option>
                    <option value="Nining" <?php echo (($user['barangay'] ?? '') === 'Nining') ? 'selected' : ''; ?>>Nining</option>
                    <option value="Poblacion East" <?php echo (($user['barangay'] ?? '') === 'Poblacion East') ? 'selected' : ''; ?>>Poblacion East</option>
                    <option value="Poblacion West" <?php echo (($user['barangay'] ?? '') === 'Poblacion West') ? 'selected' : ''; ?>>Poblacion West</option>
                    <option value="Salingcob" <?php echo (($user['barangay'] ?? '') === 'Salingcob') ? 'selected' : ''; ?>>Salingcob</option>
                    <option value="San Agustin" <?php echo (($user['barangay'] ?? '') === 'San Agustin') ? 'selected' : ''; ?>>San Agustin</option>
                    <option value="San Baltazar" <?php echo (($user['barangay'] ?? '') === 'San Baltazar') ? 'selected' : ''; ?>>San Baltazar</option>
                    <option value="San Bartolome" <?php echo (($user['barangay'] ?? '') === 'San Bartolome') ? 'selected' : ''; ?>>San Bartolome</option>
                    <option value="San Cayetano" <?php echo (($user['barangay'] ?? '') === 'San Cayetano') ? 'selected' : ''; ?>>San Cayetano</option>
                    <option value="San Eugenio" <?php echo (($user['barangay'] ?? '') === 'San Eugenio') ? 'selected' : ''; ?>>San Eugenio</option>
                    <option value="San Fernando" <?php echo (($user['barangay'] ?? '') === 'San Fernando') ? 'selected' : ''; ?>>San Fernando</option>
                    <option value="San Francisco" <?php echo (($user['barangay'] ?? '') === 'San Francisco') ? 'selected' : ''; ?>>San Francisco</option>
                    <option value="San Gregorio" <?php echo (($user['barangay'] ?? '') === 'San Gregorio') ? 'selected' : ''; ?>>San Gregorio</option>
                    <option value="San Guillermo" <?php echo (($user['barangay'] ?? '') === 'San Guillermo') ? 'selected' : ''; ?>>San Guillermo</option>
                    <option value="San Ildefonso" <?php echo (($user['barangay'] ?? '') === 'San Ildefonso') ? 'selected' : ''; ?>>San Ildefonso</option>
                    <option value="San Jose" <?php echo (($user['barangay'] ?? '') === 'San Jose') ? 'selected' : ''; ?>>San Jose</option>
                    <option value="San Lucas" <?php echo (($user['barangay'] ?? '') === 'San Lucas') ? 'selected' : ''; ?>>San Lucas</option>
                    <option value="San Marcos" <?php echo (($user['barangay'] ?? '') === 'San Marcos') ? 'selected' : ''; ?>>San Marcos</option>
                    <option value="San Miguel" <?php echo (($user['barangay'] ?? '') === 'San Miguel') ? 'selected' : ''; ?>>San Miguel</option>
                </select>
            </div>

            <h3 style="margin:24px 0 12px; font-size:1.1rem; color:#1e40af;">Change Password (optional)</h3>
            <p style="margin-bottom:12px; color:#64748b; font-size:0.9rem;">Leave blank to keep your current password.</p>
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" name="current_password" placeholder="Required only if changing password">
            </div>
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="new_password" placeholder="Min 6 characters">
            </div>
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" placeholder="Repeat new password">
            </div>

            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="index.php" class="btn" style="margin-left:8px; background:#e2e8f0; color:#475569;">Cancel</a>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
