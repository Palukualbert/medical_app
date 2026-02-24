<?php session_start(); include '../config/db.php'; include '../includes/header.php'; include '../includes/sidebar.php'; ?>
<div class="main"><h3>Médecin – Patients</h3>
    <?php $patients=$pdo->query("SELECT * FROM patients")->fetchAll(); ?>
    <table class="table"><tr><th>Nom</th><th>Dossier</th></tr>
        <?php foreach($patients as $p): ?>
            <tr><td><?= $p['nom'] ?></td><td><a href="../patients/show.php?id=<?= $p['id'] ?>">Voir</a></td></tr>
        <?php endforeach; ?></table></div></body></html>