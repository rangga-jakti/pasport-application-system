<?php
// ===================================
// INDEX.PHP
// Main entry point of the application
// ===================================

require_once __DIR__ . '/helpers/security.php';
start_secure_session();

// Protection: login required
if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}

// Main layout
require 'base/header.php';

// Dashboard content
require 'helpers/dashboard.php';

// Footer
require 'base/footer.php';
