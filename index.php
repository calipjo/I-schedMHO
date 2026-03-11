<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// If already logged in, redirect to role dashboard
if (isset($_SESSION['user_id'], $_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: dashboard/admin/');
        exit;
    }
    if ($_SESSION['role'] === 'staff') {
        header('Location: dashboard/staff/');
        exit;
    }
    if ($_SESSION['role'] === 'client') {
        header('Location: dashboard/client/');
        exit;
    }
}

$page_title = 'Home';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <!-- Hero Section -->
    <div class="hero">
        <img src="img/356401446_261586229802751_7507493151558727178_n-removebg-preview.png" alt="MHO Logo" class="hero-logo">
        <h1>IschedMHO</h1>
        <p>Scheduling System – Request appointments and manage your visits.</p>
        <div class="hero-btns">
            <a href="auth/login.php" class="btn">Login</a>
            <a href="auth/register.php" class="btn">Client Registration</a>
        </div>
    </div>

    <!-- About Us -->
    <div class="section-card" id="about">
        <h2>About Us</h2>
        <p class="section-desc">IschedMHO is a comprehensive health office scheduling system with three user roles:</p>
        <ul class="about-list">
            <li><strong>Clients</strong> – Register for a free account, log in to book appointments for various health services, select preferred dates and times, track appointment status in real-time, and manage your personal profile. Clients can view their appointment history and schedule future visits with ease.</li>
            <li><strong>Staff Members</strong> – Log in with admin-provided credentials to view pending appointment requests, review client information, approve or reject appointments with detailed notes, assign specific time slots, and manage daily schedules efficiently.</li>
            <li><strong>Administrators</strong> – Manage the entire system, view all client records and appointment data, create and manage staff accounts with role assignments, monitor system activity, and ensure smooth operations of the health office scheduling process.</li>
        </ul>
        <p class="section-note"><strong>Key Benefits:</strong> Reduces wait times, prevents double-bookings, improves patient experience, and streamlines health office operations with an intuitive modern interface.</p>
    </div>

    <!-- What We Offer -->
    <div class="section-card" id="what-we-offer">
        <h2>What We Offer</h2>
        <p class="section-desc">I-schedMHO provides comprehensive scheduling solutions for Municipal Health Office (MHO) services:</p>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">📋</div>
                <h3>Medical Certificates</h3>
                <p>Request and process medical certificates for employment, school, travel, and other official purposes.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🩺</div>
                <h3>Health Consultation</h3>
                <p>Book appointments for general health consultations with our qualified medical professionals.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">💉</div>
                <h3>Vaccination</h3>
                <p>Schedule vaccination appointments including routine immunizations and special vaccination drives.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🧪</div>
                <h3>Laboratory Services</h3>
                <p>Book laboratory tests and blood work appointments with convenient time slots.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🦷</div>
                <h3>Dental Services</h3>
                <p>Schedule dental checkups, cleanings, and other oral health services.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">👶</div>
                <h3>Prenatal & Child Health</h3>
                <p>Access prenatal care appointments and child health monitoring services.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📜</div>
                <h3>Sanitary Permits</h3>
                <p>Apply for sanitary permits for businesses and food handlers.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📄</div>
                <h3>Death Certificates</h3>
                <p>Process and request death certificate services for bereaved families.</p>
            </div>
        </div>
    </div>

    <!-- Features -->
    <div class="section-card" id="features">
        <h2>System Features</h2>
        <p class="section-desc">Discover all the powerful capabilities of IschedMHO:</p>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">📅</div>
                <h3>Easy Appointment Booking</h3>
                <p>Request appointments by selecting your preferred date and time slot from available options with just a few clicks.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🏥</div>
                <h3>Service Selection</h3>
                <p>Choose from multiple health office services including Medical Certificates, Health Consultations, Vaccinations, and more.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📊</div>
                <h3>Real-time Status Tracking</h3>
                <p>Monitor your appointment status with three clear states: Pending, Approved, or Rejected with detailed information.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📋</div>
                <h3>Appointment History</h3>
                <p>View all your past and upcoming appointments in one convenient place for easy reference and management.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">👤</div>
                <h3>Profile Management</h3>
                <p>Update your personal information including name, email, contact number, barangay, and password anytime.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🔐</div>
                <h3>Secure Authentication</h3>
                <p>Role-based login system with separate dashboards for Clients, Staff, and Administrators ensuring data privacy.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🎨</div>
                <h3>Modern Design</h3>
                <p>Professional dark theme interface with orange accents designed for better user experience and reduced eye strain.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">⚙️</div>
                <h3>Staff Management</h3>
                <p>View pending requests, approve appointments, assign time slots, and manage schedules with intuitive controls.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">👨‍💼</div>
                <h3>Admin Controls</h3>
                <p>Manage staff accounts, view all client records, monitor system activity, and ensure smooth operations.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📱</div>
                <h3>Responsive Design</h3>
                <p>Fully functional on desktop, tablet, and mobile devices for convenient access anytime, anywhere.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">⏰</div>
                <h3>Business Hours Validation</h3>
                <p>System automatically prevents bookings outside business hours - open Monday-Friday, closed weekends.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">♿</div>
                <h3>Improved Accessibility</h3>
                <p>Intuitive navigation with clear visual feedback and protective features to prevent invalid data entry.</p>
            </div>
        </div>
    </div>

    <!-- Contact -->
    <div class="section-card" id="contact">
        <h2>Contact Us</h2>
        <p class="section-desc">Get in touch with us for any inquiries or assistance:</p>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">📧</div>
                <h3>Email</h3>
                <p><a href="mailto:mhosannicolas@gmail.com">mhosannicolas@gmail.com</a></p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📱</div>
                <h3>Mobile</h3>
                <p><a href="tel:09123456789">09123456789</a></p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📘</div>
                <h3>Facebook</h3>
                <p><a href="https://facebook.com/MHOSanNicolas" target="_blank">MHO San Nicolas</a></p>
            </div>
        </div>
        <div class="social-icons">
            <a href="mailto:mhosannicolas@gmail.com" class="social-icon" title="Email">✉️</a>
            <a href="tel:09123456789" class="social-icon" title="Call Us">📞</a>
            <a href="https://facebook.com/MHOSanNicolas" target="_blank" class="social-icon" title="Facebook">📘</a>
            <a href="https://messenger.com" target="_blank" class="social-icon" title="Messenger">💬</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

