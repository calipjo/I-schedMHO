<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $error = 'Invalid request. Please try again.';
    } else {
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $first_name = trim($_POST['first_name'] ?? '');
        $middle_initial = trim($_POST['middle_initial'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        
        // Build full name properly, avoiding double spaces
        $middle_part = !empty($middle_initial) ? ' ' . $middle_initial : '';
        $full_name = trim($first_name . $middle_part . ' ' . $last_name);
        
        $email = trim($_POST['email'] ?? '');
        $contact = trim($_POST['contact'] ?? '');
        $barangay = trim($_POST['barangay'] ?? '');

        // Validate email is gmail.com only
        $email_domain = strtolower(substr($email, strpos($email, '@') + 1));
        
        if (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters.';
        } elseif ($password !== $confirm) {
            $error = 'Passwords do not match.';
        } elseif (empty($first_name) || empty($last_name) || empty($email)) {
            $error = 'First name, last name, and email are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif ($email_domain !== 'gmail.com') {
            $error = 'Only Gmail addresses (@gmail.com) are allowed.';
        } elseif (!preg_match('/^09[0-9]{9}$/', $contact)) {
            $error = 'Contact number must be 11 digits starting with 09 (e.g., 09123456789).';
        } else {
            $stmt = mysqli_prepare($conn, "SELECT id FROM client WHERE email = ?");
            mysqli_stmt_bind_param($stmt, 's', $email);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            if (mysqli_num_rows($res) > 0) {
                $error = 'Email already registered.';
            } else {
                // Check if username already exists
                $stmt_user = mysqli_prepare($conn, "SELECT id FROM client WHERE username = ?");
                mysqli_stmt_bind_param($stmt_user, 's', $email);
                mysqli_stmt_execute($stmt_user);
                $res_user = mysqli_stmt_get_result($stmt_user);
                if (mysqli_num_rows($res_user) > 0) {
                    $error = 'Username already taken. Please use a different email.';
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $ins = mysqli_prepare($conn, "INSERT INTO client (username, password, full_name, email, contact, barangay) VALUES (?, ?, ?, ?, ?, ?)");
                    mysqli_stmt_bind_param($ins, 'ssssss', $email, $hash, $full_name, $email, $contact, $barangay);
                    if (mysqli_stmt_execute($ins)) {
                        $success = 'Registration successful. You can now log in.';
                        $_POST = [];
                    } else {
                        $error = 'Registration failed. Please try again.';
                    }
                }
            }
        }
    }
}

$page_title = 'Client Registration';
$base_url = '../';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="container auth-box">
    <div class="card">
        <img src="../img/356401446_261586229802751_7507493151558727178_n-removebg-preview.png" alt="MHO Logo" class="auth-logo">
        <h1>Registration Form</h1>
        <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
        <form method="post" action="">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generate_csrf_token()); ?>">
            
            <div class="form-row cols-3">
                <div class="form-group">
                    <label>First Name *</label>
                    <input type="text" name="first_name" required placeholder="Enter first name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Middle Initial</label>
                    <input type="text" name="middle_initial" maxlength="1" pattern="[A-Za-z]" placeholder="M.I." value="<?php echo htmlspecialchars($_POST['middle_initial'] ?? ''); ?>" oninput="this.value = this.value.replace(/[^A-Za-z]/g, '').toUpperCase();">
                </div>
                <div class="form-group">
                    <label>Last Name *</label>
                    <input type="text" name="last_name" required placeholder="Enter last name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row cols-2">
                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" required placeholder="Enter email address" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Contact Number *</label>
                    <input type="text" name="contact" required placeholder="Enter contact number" value="<?php echo htmlspecialchars($_POST['contact'] ?? ''); ?>" maxlength="11">
                </div>
            </div>

<div class="form-group">
                <label>Barangay</label>
                <select name="barangay">
                    <option value="">Select Barangay</option>
                    <option value="Bensican" <?php echo (($_POST['barangay'] ?? '') === 'Bensican') ? 'selected' : ''; ?>>Bensican</option>
                    <option value="Cabitnongan" <?php echo (($_POST['barangay'] ?? '') === 'Cabitnongan') ? 'selected' : ''; ?>>Cabitnongan</option>
                    <option value="Cabuloan" <?php echo (($_POST['barangay'] ?? '') === 'Cabuloan') ? 'selected' : ''; ?>>Cabuloan</option>
                    <option value="Cacabugaoan" <?php echo (($_POST['barangay'] ?? '') === 'Cacabugaoan') ? 'selected' : ''; ?>>Cacabugaoan</option>
                    <option value="Calanutian" <?php echo (($_POST['barangay'] ?? '') === 'Calanutian') ? 'selected' : ''; ?>>Calanutian</option>
                    <option value="Calaocan" <?php echo (($_POST['barangay'] ?? '') === 'Calaocan') ? 'selected' : ''; ?>>Calaocan</option>
                    <option value="Camangaan" <?php echo (($_POST['barangay'] ?? '') === 'Camangaan') ? 'selected' : ''; ?>>Camangaan</option>
                    <option value="Camindoroan" <?php echo (($_POST['barangay'] ?? '') === 'Camindoroan') ? 'selected' : ''; ?>>Camindoroan</option>
                    <option value="Casaratan" <?php echo (($_POST['barangay'] ?? '') === 'Casaratan') ? 'selected' : ''; ?>>Casaratan</option>
                    <option value="Dalumpinas" <?php echo (($_POST['barangay'] ?? '') === 'Dalumpinas') ? 'selected' : ''; ?>>Dalumpinas</option>
                    <option value="Fianza" <?php echo (($_POST['barangay'] ?? '') === 'Fianza') ? 'selected' : ''; ?>>Fianza</option>
                    <option value="Lungao" <?php echo (($_POST['barangay'] ?? '') === 'Lungao') ? 'selected' : ''; ?>>Lungao</option>
                    <option value="Malico" <?php echo (($_POST['barangay'] ?? '') === 'Malico') ? 'selected' : ''; ?>>Malico</option>
                    <option value="Malilion" <?php echo (($_POST['barangay'] ?? '') === 'Malilion') ? 'selected' : ''; ?>>Malilion</option>
                    <option value="Nagkaysa" <?php echo (($_POST['barangay'] ?? '') === 'Nagkaysa') ? 'selected' : ''; ?>>Nagkaysa</option>
                    <option value="Nining" <?php echo (($_POST['barangay'] ?? '') === 'Nining') ? 'selected' : ''; ?>>Nining</option>
                    <option value="Poblacion East" <?php echo (($_POST['barangay'] ?? '') === 'Poblacion East') ? 'selected' : ''; ?>>Poblacion East</option>
                    <option value="Poblacion West" <?php echo (($_POST['barangay'] ?? '') === 'Poblacion West') ? 'selected' : ''; ?>>Poblacion West</option>
                    <option value="Salingcob" <?php echo (($_POST['barangay'] ?? '') === 'Salingcob') ? 'selected' : ''; ?>>Salingcob</option>
                    <option value="San Agustin" <?php echo (($_POST['barangay'] ?? '') === 'San Agustin') ? 'selected' : ''; ?>>San Agustin</option>
                    <option value="San Baltazar" <?php echo (($_POST['barangay'] ?? '') === 'San Baltazar') ? 'selected' : ''; ?>>San Baltazar</option>
                    <option value="San Bartolome" <?php echo (($_POST['barangay'] ?? '') === 'San Bartolome') ? 'selected' : ''; ?>>San Bartolome</option>
                    <option value="San Cayetano" <?php echo (($_POST['barangay'] ?? '') === 'San Cayetano') ? 'selected' : ''; ?>>San Cayetano</option>
                    <option value="San Eugenio" <?php echo (($_POST['barangay'] ?? '') === 'San Eugenio') ? 'selected' : ''; ?>>San Eugenio</option>
                    <option value="San Fernando" <?php echo (($_POST['barangay'] ?? '') === 'San Fernando') ? 'selected' : ''; ?>>San Fernando</option>
                    <option value="San Francisco" <?php echo (($_POST['barangay'] ?? '') === 'San Francisco') ? 'selected' : ''; ?>>San Francisco</option>
                    <option value="San Gregorio" <?php echo (($_POST['barangay'] ?? '') === 'San Gregorio') ? 'selected' : ''; ?>>San Gregorio</option>
                    <option value="San Guillermo" <?php echo (($_POST['barangay'] ?? '') === 'San Guillermo') ? 'selected' : ''; ?>>San Guillermo</option>
                    <option value="San Ildefonso" <?php echo (($_POST['barangay'] ?? '') === 'San Ildefonso') ? 'selected' : ''; ?>>San Ildefonso</option>
                    <option value="San Jose" <?php echo (($_POST['barangay'] ?? '') === 'San Jose') ? 'selected' : ''; ?>>San Jose</option>
                    <option value="San Lucas" <?php echo (($_POST['barangay'] ?? '') === 'San Lucas') ? 'selected' : ''; ?>>San Lucas</option>
                    <option value="San Marcos" <?php echo (($_POST['barangay'] ?? '') === 'San Marcos') ? 'selected' : ''; ?>>San Marcos</option>
                    <option value="San Miguel" <?php echo (($_POST['barangay'] ?? '') === 'San Miguel') ? 'selected' : ''; ?>>San Miguel</option>
                </select>
            </div>

            <div class="form-row cols-2">
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" required placeholder="Enter password" minlength="6">
                </div>
                <div class="form-group">
                    <label>Confirm Password *</label>
                    <input type="password" name="confirm_password" required placeholder="Enter confirm password" minlength="6">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
        <p class="auth-link">Already have an account? <a href="login.php">Log in</a></p>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
