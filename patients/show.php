<?php session_start(); include '../config/db.php'; include '../includes/header.php'; include '../includes/sidebar.php';
$id=$_GET['id']; $p=$pdo->query("SELECT * FROM patients WHERE id=$id")->fetch(); ?>
<div class="main"><h3><?= $p['nom'] ?></h3>
    <p><?= $p['sexe'] ?> | <?= $p['date_naissance'] ?></p>
</div></body></html>