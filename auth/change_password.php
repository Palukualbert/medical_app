<?php
session_start();
include '../config/db.php';

/**
 * Sécurité de base
 */
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user']['id'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Vérifications
    if (strlen($new_password) < 6) {
        $error = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas.";
    } else {

        // Récupérer l'utilisateur
        $stmt = $pdo->prepare("SELECT password FROM utilisateurs WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();

        // Vérifier ancien mot de passe
        if (!$user || !password_verify($old_password, $user['password'])) {
            $error = "Ancien mot de passe incorrect.";
        } else {

            // Mettre à jour le mot de passe
            $new_hash = password_hash($new_password, PASSWORD_DEFAULT);

            $update = $pdo->prepare("
                UPDATE utilisateurs 
                SET password = ?, premiere_connexion = 0 
                WHERE id = ?
            ");
            $update->execute([$new_hash, $user_id]);

            // Sécurité : forcer reconnexion
            session_destroy();
            header('Location: login.php?password_changed=1');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Changer le mot de passe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center justify-content-center" style="height:100vh">

<div class="card shadow p-4" style="width:380px">
    <h4 class="text-center mb-3">🔐 Changer le mot de passe</h4>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Ancien mot de passe</label>
            <input type="password" name="old_password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nouveau mot de passe</label>
            <input type="password" name="new_password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Confirmer le nouveau mot de passe</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100">Mettre à jour</button>
    </form>

    <p class="text-muted text-center mt-3" style="font-size:13px">
        Pour votre sécurité, vous serez déconnecté après modification.
    </p>
</div>

</body>
</html>
