<?php session_start(); include '../config/db.php'; include '../includes/header.php'; include '../includes/sidebar.php'; ?>
<div class="main"><h3>Utilisateurs</h3>
    <?php $u=$pdo->query("SELECT nom_complet,role FROM utilisateurs")->fetchAll(); ?>
    <table class="table"><tr><th>Nom</th><th>Rôle</th></tr>
        <?php foreach($u as $x): ?><tr><td><?= $x['nom_utilisateur'] ?></td><td><?= $x['role'] ?></td></tr><?php endforeach; ?>
    </table></div></body></html>