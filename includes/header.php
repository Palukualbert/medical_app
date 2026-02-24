<?php if (!isset($_SESSION['user'])) {
    header('Location: /medical-app/auth/login.php');
    exit;
} ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Medical System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Global Style -->
    <link rel="stylesheet" href="/medical-app/assets/css/style.css">
</head>
<body>
<div class="mobile-header d-lg-none align-items-center px-3 py-2 shadow-sm bg-white">
    <button class="btn btn-outline-primary me-2" onclick="toggleSidebar()">☰</button>
    <strong class="text-primary">Medical System</strong>
</div>

<div id="sidebarOverlay" class="sidebar-overlay" onclick="toggleSidebar()"></div>

