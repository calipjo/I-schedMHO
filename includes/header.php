<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$base_url = isset($base_url) ? $base_url : '';

// Get current page for active highlighting
$current_page = basename($_SERVER['PHP_SELF']);
$current_page = str_replace('.php', '', $current_page);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'MHO'; ?> - IschedMHO</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        // Check for saved theme preference or default to dark
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.add('light-mode');
        }
    </script>
</head>
<body>
    <?php if (!isset($_SESSION['user_id'])): ?>
    <!-- Public Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="<?php echo $base_url; ?>index.php" class="nav-brand">
                <img src="<?php echo $base_url; ?>img/356401446_261586229802751_7507493151558727178_n-removebg-preview.png" alt="MHO Logo" class="nav-logo">
                <span class="brand-text">I-schedMHO</span>
            </a>
            
            <div class="nav-actions-mobile">
                <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
                    <i class="fas fa-moon"></i>
                </button>
                <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </button>
            </div>
            
            <ul class="nav-menu" id="navMenu">
                <li><button class="theme-toggle-btn" id="themeToggleNav" aria-label="Toggle theme"><i class="fas fa-moon"></i></button></li>
                <li><a href="<?php echo $base_url; ?>index.php" class="nav-link <?php echo $current_page === 'index' ? 'active' : ''; ?>"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="<?php echo $base_url; ?>index.php#about" class="nav-link"><i class="fas fa-info-circle"></i> About</a></li>
                <li><a href="<?php echo $base_url; ?>index.php#what-we-offer" class="nav-link"><i class="fas fa-hand-holding-heart"></i> Services</a></li>
                <li><a href="<?php echo $base_url; ?>index.php#features" class="nav-link"><i class="fas fa-star"></i> Features</a></li>
                <li><a href="<?php echo $base_url; ?>index.php#contact" class="nav-link"><i class="fas fa-envelope"></i> Contact</a></li>
            </ul>
        </div>
    </nav>
    <?php else: ?>
    <!-- Logged-in Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="<?php echo $base_url; ?>index.php" class="nav-brand">
                <img src="<?php echo $base_url; ?>img/356401446_261586229802751_7507493151558727178_n-removebg-preview.png" alt="MHO Logo" class="nav-logo">
                <span class="brand-text">IschedMHO</span>
            </a>
            
            <div class="nav-actions-mobile">
                <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
                    <i class="fas fa-moon"></i>
                </button>
                <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </button>
            </div>
            
            <ul class="nav-menu" id="navMenu">
                <li class="user-info">Hello, <strong><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong></li>
                <li><button class="theme-toggle-btn" id="themeToggleNav" aria-label="Toggle theme"><i class="fas fa-moon"></i></button></li>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'client'): ?>
                <li><a href="<?php echo $base_url; ?>dashboard/client/index.php" class="nav-link <?php echo $current_page === 'index' ? 'active' : ''; ?>"><i class="fas fa-calendar-check"></i> Appointments</a></li>
                <li><a href="<?php echo $base_url; ?>dashboard/client/profile.php" class="nav-link <?php echo $current_page === 'profile' ? 'active' : ''; ?>"><i class="fas fa-user-circle"></i> Profile</a></li>
                <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'staff'): ?>
                <li><a href="<?php echo $base_url; ?>dashboard/staff/" class="nav-link <?php echo in_array($current_page, ['index', '']) ? 'active' : ''; ?>"><i class="fas fa-calendar-alt"></i> Appointments</a></li>
                <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li><a href="<?php echo $base_url; ?>dashboard/admin/" class="nav-link <?php echo in_array($current_page, ['index', '']) ? 'active' : ''; ?>"><i class="fas fa-user-cog"></i> Manage</a></li>
                <?php endif; ?>
                <li><a href="<?php echo $base_url; ?>auth/logout.php" class="nav-link logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
    </nav>
    <?php endif; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const themeToggle = document.getElementById('themeToggle');
            const themeToggleNav = document.getElementById('themeToggleNav');
            const menuToggle = document.getElementById('menuToggle');
            const navMenu = document.getElementById('navMenu');
            
            // Function to update all theme toggle icons
            function updateThemeIcons(isLight) {
                const allToggles = [themeToggle, themeToggleNav];
                allToggles.forEach(toggle => {
                    if (toggle) {
                        const icon = toggle.querySelector('i');
                        if (isLight) {
                            icon.classList.remove('fa-moon');
                            icon.classList.add('fa-sun');
                        } else {
                            icon.classList.remove('fa-sun');
                            icon.classList.add('fa-moon');
                        }
                    }
                });
            }
            
            // Set initial icon based on current theme
            if (document.documentElement.classList.contains('light-mode')) {
                updateThemeIcons(true);
            }
            
            // Theme toggle function
            function toggleTheme() {
                const isNowLight = document.documentElement.classList.toggle('light-mode');
                updateThemeIcons(isNowLight);
                localStorage.setItem('theme', isNowLight ? 'light' : 'dark');
            }
            
            // Add event listeners to both theme toggles
            if (themeToggle) {
                themeToggle.addEventListener('click', toggleTheme);
            }
            if (themeToggleNav) {
                themeToggleNav.addEventListener('click', toggleTheme);
            }
            
            // Menu Toggle
            if (menuToggle && navMenu) {
                menuToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    menuToggle.classList.toggle('active');
                    navMenu.classList.toggle('active');
                });
                
                // Close when clicking outside
                document.addEventListener('click', function(e) {
                    if (!menuToggle.contains(e.target) && !navMenu.contains(e.target) && 
                        !(themeToggle && themeToggle.contains(e.target)) && 
                        !(themeToggleNav && themeToggleNav.contains(e.target))) {
                        menuToggle.classList.remove('active');
                        navMenu.classList.remove('active');
                    }
                });
                
                // Close when clicking a link
                navMenu.querySelectorAll('a').forEach(link => {
                    link.addEventListener('click', function() {
                        menuToggle.classList.remove('active');
                        navMenu.classList.remove('active');
                    });
                });
            }
        });
    </script>
</body>
</html>

