<?php
// Création du tout premier compte (administrateur). Fermée dès qu'un compte existe.
require_once __DIR__ . '/includes/init.php';

if (nombre_utilisateurs() > 0) {
    redirect('login.php');
}

$titre = 'Création du compte administrateur';
$nom = $email = '';
$erreurs = [];

if (est_post()) {
    csrf_verifier();
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    if ($nom === '') $erreurs[] = 'Le nom est obligatoire.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = 'Adresse e-mail invalide.';
    if (strlen($mdp) < 8) $erreurs[] = 'Le mot de passe doit faire au moins 8 caractères.';
    if ($mdp !== $confirmation) $erreurs[] = 'Les deux mots de passe ne correspondent pas.';

    if (!$erreurs) {
        db_exec('INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, "admin")',
            'sss', [$nom, $email, password_hash($mdp, PASSWORD_DEFAULT)]);
        flash('success', 'Compte administrateur créé. Vous pouvez vous connecter.');
        redirect('login.php');
    }
}

include __DIR__ . '/includes/head.php';
?>
<main class="container py-5" style="max-width: 460px;">
    <h1 class="h4 text-center mb-3"><i class="bi bi-bank"></i> <?= e(NOM_ECOLE) ?></h1>
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h5">Premier démarrage</h2>
            <p class="text-muted small">Aucun compte n'existe encore. Créez le compte administrateur.</p>
            <?php foreach ($erreurs as $err): ?>
                <div class="alert alert-danger py-2"><?= e($err) ?></div>
            <?php endforeach; ?>
            <form method="post">
                <?= csrf_champ() ?>
                <div class="mb-3"><label class="form-label">Nom complet</label>
                    <input class="form-control" name="nom" value="<?= e($nom) ?>" required></div>
                <div class="mb-3"><label class="form-label">E-mail</label>
                    <input type="email" class="form-control" name="email" value="<?= e($email) ?>" required></div>
                <div class="mb-3"><label class="form-label">Mot de passe (8 caractères minimum)</label>
                    <input type="password" class="form-control" name="mot_de_passe" required></div>
                <div class="mb-3"><label class="form-label">Confirmer le mot de passe</label>
                    <input type="password" class="form-control" name="confirmation" required></div>
                <button class="btn btn-primary w-100">Créer le compte</button>
            </form>
        </div>
    </div>
</main>
<?php include __DIR__ . '/includes/scripts.php'; ?>
