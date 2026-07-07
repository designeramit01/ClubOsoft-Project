<?php
// Error dekhne ke liye (Testing ke baad inko hata denge)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// index.php
require_once 'config/db.php';

// Determine which page to load (default to 'dashboard')
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Whitelist allowed pages for security
// index.php mein is line ko update karein:
// index.php
$allowed_pages = ['dashboard', 'members', 'events', 'add-member', 'member-details', 'edit-member', 'delete-member'];
if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>ClubOsoft - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="assets/css/main.css" />
    <!-- Include other CSS files here if they are not merged -->
    <!-- index.php ke <head> tag ke andar -->
    <link rel="stylesheet" href="assets/css/base.css" />
    <link rel="stylesheet" href="assets/css/components.css" />
    <link rel="stylesheet" href="assets/css/sidebar.css" />
    <link rel="stylesheet" href="assets/css/header.css" />
    <link rel="stylesheet" href="assets/css/dashboard.css" />
    <link rel="stylesheet" href="assets/css/main.css" />
</head>

<body class="club-body">

    <!-- Include Sidebar directly via PHP -->
    <?php include 'includes/sidebar.php'; ?>

    <div class="club-layout">
        <!-- Include Header directly via PHP -->
        <?php include 'includes/header.php'; ?>

        <!-- Main Page Content loads dynamically here -->
        <main class="club-main" id="page-container">
            <?php include "pages/{$page}.php"; ?>
        </main>
    </div>

    <script src="js/main.js"></script>
</body>

</html>