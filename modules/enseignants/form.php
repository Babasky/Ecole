<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$champs = ['nom', 'prenom', 'telephone', 'email', 'specialite'];
$ens = array_fill_keys($champs, '');

if ($id > 0) {
    $existant = db_ligne('SELECT * FROM enseignants WHERE id = ?', 'i', [$id]);
    if (!$existant) {
        flash('danger', 'Enseignant introuvable.');
        redirect('modules/enseignants/index.php');
    }
    $ens = array_intersect_key($existant, $ens);
}

$erreurs = [];
if (est_post()) {
    csrf_verifier();
    foreach ($champs as $c) {
        $ens[$c] = trim($_POST[$c] ?? '');
    }
    if ($ens['nom'] === '') $erreurs[] = 'Le nom est obligatoire.';
    if ($ens['prenom'] === '') $erreurs[] = 'Le prénom est obligatoire.';
    if ($ens['email'] !== '' && !filter_var($ens['email'], FILTER_VALIDATE_EMAIL)) $erreurs[] = 'Adresse e-mail invalide.';

    if (!$erreurs) {
        $tel = $ens['telephone'] ?: null;
        $mail = $ens['email'] ?: null;
        $spec = $ens['specialite'] ?: null;
        if ($id > 0) {
            db_exec('UPDATE enseignants SET nom=?, prenom=?, telephone=?, email=?, specialite=? WHERE id=?',
                'sssssi', [$ens['nom'], $ens['prenom'], $tel, $mail, $spec, $id]);
            flash('success', 'Enseignant modifié.');
        } else {
            db_exec('INSERT INTO enseignants (nom, prenom, telephone, email, specialite) VALUES (?,?,?,?,?)',
                'sssss', [$ens['nom'], $ens['prenom'], $tel, $mail, $spec]);
            flash('success', 'Enseignant ajouté.');
        }
        redirect('modules/enseignants/index.php');
    }
}

$titre = $id > 0 ? 'Modifier un enseignant' : 'Nouvel enseignant';
include __DIR__ . '/../../includes/header.php';
?>
<h1 class="h3 mb-3"><?= e($titre) ?></h1>
<?php foreach ($erreurs as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>

<form method="post" class="card shadow-sm border-0">
    <div class="card-body row g-3">
        <?= csrf_champ() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="col-md-6"><label class="form-label">Nom *</label><input class="form-control" name="nom" value="<?= e($ens['nom']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Prénom *</label><input class="form-control" name="prenom" value="<?= e($ens['prenom']) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Spécialité</label><input class="form-control" name="specialite" value="<?= e($ens['specialite']) ?>"></div>
        <div class="col-md-4"><label class="form-label">Téléphone</label><input class="form-control" name="telephone" value="<?= e($ens['telephone']) ?>"></div>
        <div class="col-md-4"><label class="form-label">E-mail</label><input type="email" class="form-control" name="email" value="<?= e($ens['email']) ?>"></div>
    </div>
    <div class="card-footer bg-white text-end">
        <a href="index.php" class="btn btn-light">Annuler</a>
        <button class="btn btn-primary">Enregistrer</button>
    </div>
</form>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
