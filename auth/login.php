<?php
session_start();
require_once '../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE nom_utilisateur = ?");
    $stmt->execute([$_POST['username']]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    // MOT DE PASSE EN CLAIR (TEMPORAIRE)
    if ($u && $_POST['password'] === $u['password']) {

        $_SESSION['user'] = $u;

        // REDIRECTION SELON LE RÔLE
        switch ($u['role']) {
            case 'admin':
                header('Location: ../admin/dashboard.php');
                break;

            case 'reception':
                header('Location: ../reception/patients.php');
                break;

            case 'infirmier':
                header('Location: ../infirmier/patients.php');
                break;

            case 'medecin':
                header('Location: ../medecin/dashboard.php');
                break;

            default:
                header('Location: ../index.php');
        }
        exit;

    } else {
        $error = "Nom d'utilisateur ou mot de passe incorrect";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion | Medical System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a, #020617);
            min-height: 100vh;
        }

        .login-card {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(2, 6, 23, 0.45);
            border: none;
        }

        .login-left {
            background: #ffffff;
            padding: 3rem;
        }

        .login-right {
            background:
                    linear-gradient(
                            160deg,
                            rgba(15, 23, 42, 0.85),
                            rgba(2, 6, 23, 0.95)
                    ),
                    url('https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
        }


        .brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #0ea5e9;
            letter-spacing: .3px;
        }

        h4 {
            color: #020617;
            font-weight: 600;
        }

        p {
            color: #64748b;
            font-size: .95rem;
        }

        .form-label {
            font-weight: 500;
            color: #020617;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #cbd5f5;
            transition: all .2s ease;
        }

        .form-control:focus {
            border-color: #0ea5e9;
            box-shadow: 0 0 0 .15rem rgba(14,165,233,.25);
        }

        .btn-primary {
            background-color: #0ea5e9;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: background-color .2s ease;
        }

        .btn-primary:hover {
            background-color: #0284c7;
        }

        .alert-danger {
            border-radius: 10px;
            font-size: .9rem;
        }

        small {
            color: #94a3b8;
        }
    </style>

</head>
<body class="d-flex align-items-center justify-content-center">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card login-card">
                <div class="row g-0">

                    <!-- GAUCHE -->
                    <div class="col-md-6 login-left">
                        <div class="brand mb-4">🩺 Medical System</div>

                        <p class="text-muted mb-4">
                            Accès réservé au personnel médical autorisé
                        </p>

                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Nom utilisateur</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Mot de passe</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <button class="btn btn-primary w-100">
                                Se connecter
                            </button>
                        </form>

                        <small class="text-muted d-block mt-4">
                            © <?= date('Y') ?> Medical System · Tous droits réservés
                        </small>
                    </div>

                    <!-- DROITE -->
                    <div class="col-md-6 d-none d-md-block login-right"></div>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
