<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'reception') {
    die('Accès refusé');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1️⃣ Enregistrement patient
    $stmt = $pdo->prepare("
        INSERT INTO patients 
        (nom, sexe, date_naissance, telephone, adresse, date_enregistrement)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([
        $_POST['nom'],
        $_POST['sexe'],
        $_POST['date_naissance'],
        $_POST['telephone'],
        $_POST['adresse']
    ]);

    $patient_id = $pdo->lastInsertId();

    // 2️⃣ Enregistrement réception
    $stmt = $pdo->prepare("
        INSERT INTO receptions
        (patient_id, motif_consultation, statut, date_reception)
        VALUES (?, ?, 'En attente', NOW())
    ");
    $stmt->execute([
        $patient_id,
        $_POST['motif']
    ]);

    header('Location: patients_list.php');
    exit;
}
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="content">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8 col-xl-6">

            <h4 class="mb-4">➕ Enregistrer un patient</h4>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form method="post" class="row g-3">

                        <div class="col-12">
                            <label class="form-label">Nom complet</label>
                            <input type="text" name="nom" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Sexe</label>
                            <select name="sexe" class="form-select" required>
                                <option value="">---</option>
                                <option>M</option>
                                <option>F</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Date de naissance</label>
                            <input type="date" name="date_naissance" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="telephone" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Adresse</label>
                            <input type="text" name="adresse" class="form-control">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Motif de consultation</label>
                            <textarea name="motif" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary w-100 py-2">
                                Enregistrer le patient
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
<script src="/medical-app/assets/js/app.js"></script>
