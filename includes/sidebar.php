<?php
if (!isset($_SESSION)) session_start();
$role = $_SESSION['user']['role'] ?? null;
?>

<style>
    /* ---------- SIDEBAR ---------- */
    .sidebar {
        width: 250px;
        min-height: 100vh;
        background: #020617;
        color: #cbd5e1;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
        transition: transform .3s ease;
    }

    .sidebar .brand {
        padding: 1.8rem;
        font-weight: 700;
        font-size: 1.2rem;
        color: #0ea5e9;
        border-bottom: 1px solid rgba(255,255,255,.05);
    }

    .sidebar small {
        color: #64748b;
    }

    .sidebar a {
        display: block;
        padding: 12px 20px;
        color: #cbd5e1;
        text-decoration: none;
        font-size: .95rem;
        transition: all .2s ease;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: rgba(14,165,233,.15);
        color: #ffffff;
    }

    .sidebar .section {
        margin-top: 1rem;
    }

    .sidebar .section-title {
        padding: 10px 20px;
        font-size: .75rem;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: .05em;
    }

    /* ---------- CONTENT ---------- */
    .content {
        margin-left: 250px;
        padding: 2rem;
    }

    /* ---------- MOBILE ---------- */
    @media (max-width: 991px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.show {
            transform: translateX(0);
        }

        .content {
            margin-left: 0;
            padding: 1.5rem;
        }

        .mobile-header {
            display: flex;
        }
    }

    /* ---------- OVERLAY ---------- */
    .sidebar-overlay {
        position: fixed;
        inset: 0;
        background: rgba(2,6,23,.65);
        z-index: 900;
        display: none;
    }

    .sidebar-overlay.show {
        display: block;
    }
</style>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="brand">
        🩺 Medical System
    </div>

    <?php if ($role === 'admin'): ?>
        <div class="section">
            <div class="section-title">Administration</div>
            <a href="/medical-app/admin/dashboard.php">📊 Dashboard</a>
            <a href="/medical-app/admin/users.php">👥 Utilisateurs</a>
            <a href="/medical-app/admin/stats.php">📈 Statistiques</a>
        </div>
    <?php endif; ?>

    <?php if ($role === 'reception'): ?>
        <div class="section">
            <div class="section-title">Accueil</div>
            <a href="/medical-app/reception/patients.php">➕ Enregistrer patient</a>
            <a href="/medical-app/reception/patients_list.php">📋 Tous les patients</a>
        </div>
    <?php endif; ?>

    <?php if ($role === 'infirmier'): ?>
        <div class="section">
            <div class="section-title">Triage</div>
            <a href="/medical-app/infirmier/patients.php">💉 Patients en attente</a>
        </div>
    <?php endif; ?>

    <?php if ($role === 'medecin'): ?>
        <div class="section">
            <div class="section-title">Consultation</div>
            <a href="/medical-app/medecin/dashboard.php">🩺 Dashboard</a>
            <a href="/medical-app/medecin/patients.php">📋 Patients triés</a>
        </div>
    <?php endif; ?>

    <div class="section">
        <div class="section-title">Compte</div>
        <a href="/medical-app/auth/logout.php">🚪 Déconnexion</a>
    </div>
</div>

<!-- OVERLAY -->
<div id="sidebarOverlay" class="sidebar-overlay" onclick="toggleSidebar()"></div>
