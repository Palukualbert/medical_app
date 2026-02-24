<?php
session_start();
require_once '../config/db.php';

if ($_SESSION['user']['role'] !== 'reception') {
    die('Accès refusé');
}

$patients = $pdo->query("SELECT * FROM patients ORDER BY date_enregistrement DESC")->fetchAll();
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>📋 Patients enregistrés</h4>
        <a href="patients.php" class="btn btn-primary">➕ Nouveau patient</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Sexe</th>
                    <th>Téléphone</th>
                    <th>Date</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($patients as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= htmlspecialchars($p['nom']) ?></td>
                        <td><?= $p['sexe'] ?></td>
                        <td><?= $p['telephone'] ?></td>
                        <td><?= date('d/m/Y', strtotime($p['date_enregistrement'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="/medical-app/assets/js/app.js"></script>
<?php include '../includes/footer.php'; ?>
