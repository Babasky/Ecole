<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_admin();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$util = ['nom' => '', 'email' => '', 'role' => 'secretaire'];

if ($id > 0) {
    $existant = db_ligne('SELECT nom, email, role FROM utilisateurs WHERE id = ?', 'i', [$id]);
    if (!$existant) {
        flash('danger', 'Utilisateur introuvable.');
        redirect('modules/utilisateurs/index.php');
    }
    $util = $existant;
}

$erreurs = [];
if (est_post()) {
    csrf_verifier();
    $util['nom'] = trim($_POST['nom'] ?? '');
    $util['email'] = trim($_POST['email'] ?? '');
    $util['role'] = $_POST['role'] ?? 'secretaire';
    $mdp = $_POST['mot_de_passe'] ?? '';

    if ($util['nom'] === '') $erreurs[] = 'Le nom est obligatoire.';
    if (!filter_var($util['email'], FILTER_VALIDATE_EMAIL)) $erreurs[] = 'Adresse e-mail invalide.';
    if (!in_array($util['role'], ['admin', 'secretaire'], true)) $erreurs[] = 'Rôle invalide.';
    if ($id === 0 && strlen($mdp) < 8) $erreurs[] = 'Le mot de passe doit faire au moins 8 caractères.';
    if ($id > 0 && $mdp !== '' && strlen($mdp) < 8) $erreurs[] = 'Le nouveau mot de passe doit faire au moins 8 caractères.';
    // On évite qu'un administrateur se retire lui-même ses droits.
    if ($id === utilisateur_courant()['id'] && $util['role'] !== 'admin') $erreurs[] = 'Vous ne pouvez pas retirer votre propre rôle d\'administrateur.';

    if (!$erreurs) {
        if ($id > 0) {
            $ok = db_exec('UPDATE utilisateurs SET nom=?, email=?, role=? WHERE id=?', 'sssi', [$util['nom'], $util['email'], $util['role'], $id]);
            if ($ok !== false && $mdp !== '') {
                db_exec('UPDATE utilisateurs SET mot_de_passe=? WHERE id=?', 'si', [password_hash($mdp, PASSWORD_DEFAULT), $id]);
            }
        } else {
            $ok = db_exec('INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?,?,?,?)',
                'ssss', [$util['nom'], $util['email'], password_hash($mdp, PASSWORD_DEFAULT), $util['role']]);
        }
        if ($ok === false && db_errno() === 1062) {
            $erreurs[] = 'Cette adresse e-mail est déjà utilisée.';
        } else {
            flash('success', $id > 0 ? 'Utilisateur modifié.' : 'Utilisateur créé.');
            redirect('modules/utilisateurs/index.php');
        }
    }
}

$titre = $id > 0 ? 'Modifier un utilisateur' : 'Nouvel utilisateur';
include __DIR__ . '/../../includes/header.php';
?>
<h1 class="h3 mb-3"><?= e($titre) ?></h1>
<?php foreach ($erreurs as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>

<form method="post" class="card shadow-sm border-0">
    <div class="card-body row g-3">
        <?= csrf_champ() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="col-md-6"><label class="form-label">Nom *</label><input class="form-control" name="nom" value="<?= e($util['nom']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">E-mail *</label><input type="email" class="form-control" name="email" value="<?= e($util['email']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Mot de passe<?= $id > 0 ? ' (laisser vide pour ne pas changer)' : ' *' ?></label>
            <input type="password" class="form-control" name="mot_de_passe"<?= $id > 0 ? '' : ' required' ?>></div>
        <div class="col-md-6"><label class="form-label">Rôle</label>
            <select class="form-select" name="role">
                <option value="secretaire"<?= $util['role'] === 'secretaire' ? ' selected' : '' ?>>Secrétaire (gestion scolaire)</option>
                <option value="admin"<?= $util['role'] === 'admin' ? ' selected' : '' ?>>Administrateur (+ gestion des comptes)</option>
            </select></div>
    </div>
    <div class="card-footer bg-white text-end">
        <a href="index.php" class="btn btn-light">Annuler</a>
        <button class="btn btn-primary">Enregistrer</button>
    </div>
</form>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
