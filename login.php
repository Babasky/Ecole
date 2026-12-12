<?php
require_once __DIR__ . '/includes/init.php';

if (utilisateur_courant()) {
    redirect('index.php');
}
if (nombre_utilisateurs() === 0) {
    redirect('register.php');
}

$titre = 'Connexion';
$email = '';
$erreur = '';

if (est_post()) {
    csrf_verifier();
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mot_de_passe'] ?? '';

    $utilisateur = db_ligne('SELECT * FROM utilisateurs WHERE email = ?', 's', [$email]);
    if ($utilisateur && password_verify($mdp, $utilisateur['mot_de_passe'])) {
        connecter($utilisateur);
        redirect('index.php');
    }
    // Même message dans les deux cas pour ne pas révéler quels e-mails existent.
    $erreur = 'E-mail ou mot de passe incorrect.';
}

include __DIR__ . '/includes/head.php';
?>
<main class="container py-5" style="max-width: 420px;">
    <h1 class="h4 text-center mb-3"><i class="bi bi-bank"></i> <?= e(NOM_ECOLE) ?></h1>
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h5 mb-3">Connexion</h2>
            <?php flash_afficher(); ?>
            <?php if ($erreur): ?>
                <div class="alert alert-danger py-2"><?= e($erreur) ?></div>
            <?php endif; ?>
            <form method="post">
                <?= csrf_champ() ?>
                <div class="mb-3"><label class="form-label">E-mail</label>
                    <input type="email" class="form-control" name="email" value="<?= e($email) ?>" required autofocus></div>
                <div class="mb-3"><label class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" name="mot_de_passe" required></div>
                <button class="btn btn-primary w-100">Se connecter</button>
            </form>
        </div>
    </div>
</main>
<?php include __DIR__ . '/includes/scripts.php'; ?>
