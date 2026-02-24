<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

// STATISTIQUES CLÉS
$totalPatients   = $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn();
$totalMedecins   = $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role='medecin'")->fetchColumn();
$totalInfirmiers = $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role='infirmier'")->fetchColumn();
$totalReception  = $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role='reception'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | Medical System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }

        .sidebar {
            width: 250px;
            background: #020617;
            min-height: 100vh;
            position: fixed;
            color: #fff;
        }

        .sidebar h5 {
            color: #0ea5e9;
            font-weight: 700;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: background .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(14,165,233,.15);
            color: #fff;
        }

        .content {
            margin-left: 250px;
            padding: 2rem;
        }

        .card-stat {
            border: none;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(2,6,23,.08);
        }

        .card-stat h6 {
            color: #64748b;
            font-size: .9rem;
            margin-bottom: .5rem;
        }

        .card-stat h3 {
            font-weight: 700;
            color: #020617;
        }

        .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: #fff;
        }

        .bg-patient { background: #0ea5e9; }
        .bg-medecin { background: #10b981; }
        .bg-infirmier { background: #6366f1; }
        .bg-reception { background: #f59e0b; }

        .header {
            margin-bottom: 2rem;
        }
    </style>
    </head>
