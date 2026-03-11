<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header('Location: ' . (isset($base_url) ? $base_url : '') . '../auth/login.php');
    exit;
}
