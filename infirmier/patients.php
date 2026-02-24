<?php
session_start();
require_once '../config/db.php';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SESSION['user']['role'] !== 'infirmier') {
    die('Accès refusé');
}

// Récupère les patients
$patients = $pdo->query("SELECT * FROM patients ORDER BY nom ASC")->fetchAll();
?>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>💉 Patients en attente</h4>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Sexe</th>
                        <th>Téléphone</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach($patients as $index => $p): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($p['nom']) ?></td>
                            <td><?= $p['sexe'] ?></td>
                            <td><?= $p['telephone'] ?></td>
                            <td>
                                <a href="../patients/show.php?id=<?= $p['id'] ?>" class="btn btn-success btn-sm">
                                    Trier
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if(count($patients) === 0): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">Aucun patient trouvé.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<script src="/medical-app/assets/js/app.js"></script>
<?php include '../includes/footer.php'; ?>
