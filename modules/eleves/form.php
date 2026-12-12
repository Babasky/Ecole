<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$champs = ['nom', 'prenom', 'date_naissance', 'sexe', 'classe_id', 'telephone_parent', 'adresse'];
$eleve = array_fill_keys($champs, '');
$eleve['sexe'] = 'M';

if ($id > 0) {
    $existant = db_ligne('SELECT * FROM eleves WHERE id = ?', 'i', [$id]);
    if (!$existant) {
        flash('danger', 'Élève introuvable.');
        redirect('modules/eleves/index.php');
    }
    $eleve = array_intersect_key($existant, $eleve);
}

$erreurs = [];
if (est_post()) {
    csrf_verifier();
    foreach ($champs as $c) {
        $eleve[$c] = trim($_POST[$c] ?? '');
    }
    if ($eleve['nom'] === '') $erreurs[] = 'Le nom est obligatoire.';
    if ($eleve['prenom'] === '') $erreurs[] = 'Le prénom est obligatoire.';
    if (!in_array($eleve['sexe'], ['M', 'F'], true)) $erreurs[] = 'Sexe invalide.';
    if ($eleve['date_naissance'] !== '' && !date_valide($eleve['date_naissance'])) $erreurs[] = 'Date de naissance invalide.';

    if (!$erreurs) {
        $date = $eleve['date_naissance'] !== '' ? $eleve['date_naissance'] : null;
        $classe = $eleve['classe_id'] !== '' ? (int) $eleve['classe_id'] : null;
        $tel = $eleve['telephone_parent'] !== '' ? $eleve['telephone_parent'] : null;
        $adresse = $eleve['adresse'] !== '' ? $eleve['adresse'] : null;

        if ($id > 0) {
            db_exec('UPDATE eleves SET nom=?, prenom=?, date_naissance=?, sexe=?, classe_id=?, telephone_parent=?, adresse=? WHERE id=?',
                'ssssissi', [$eleve['nom'], $eleve['prenom'], $date, $eleve['sexe'], $classe, $tel, $adresse, $id]);
            flash('success', 'Élève modifié.');
        } else {
            db_exec('INSERT INTO eleves (nom, prenom, date_naissance, sexe, classe_id, telephone_parent, adresse) VALUES (?,?,?,?,?,?,?)',
                'ssssiss', [$eleve['nom'], $eleve['prenom'], $date, $eleve['sexe'], $classe, $tel, $adresse]);
            $nouveau_id = db_dernier_id();
            $matricule = 'EL' . date('Y') . str_pad($nouveau_id, 4, '0', STR_PAD_LEFT);
            db_exec('UPDATE eleves SET matricule = ? WHERE id = ?', 'si', [$matricule, $nouveau_id]);
            flash('success', 'Élève ajouté (matricule ' . $matricule . ').');
        }
        redirect('modules/eleves/index.php');
    }
}

$titre = $id > 0 ? 'Modifier un élève' : 'Nouvel élève';
$classes = classes_tout();
include __DIR__ . '/../../includes/header.php';
?>
<h1 class="h3 mb-3"><?= e($titre) ?></h1>
<?php foreach ($erreurs as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>

<form method="post" class="card shadow-sm border-0">
    <div class="card-body row g-3">
        <?= csrf_champ() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="col-md-6"><label class="form-label">Nom *</label>
            <input class="form-control" name="nom" value="<?= e($eleve['nom']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Prénom *</label>
            <input class="form-control" name="prenom" value="<?= e($eleve['prenom']) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Date de naissance</label>
            <input type="date" class="form-control" name="date_naissance" value="<?= e($eleve['date_naissance']) ?>"></div>
        <div class="col-md-4"><label class="form-label">Sexe</label>
            <select class="form-select" name="sexe">
                <option value="M"<?= $eleve['sexe'] === 'M' ? ' selected' : '' ?>>Masculin</option>
                <option value="F"<?= $eleve['sexe'] === 'F' ? ' selected' : '' ?>>Féminin</option>
            </select></div>
        <div class="col-md-4"><label class="form-label">Classe</label>
            <select class="form-select" name="classe_id">
                <option value="">- Aucune -</option>
                <?= options($classes, $eleve['classe_id'], fn($c) => $c['nom']) ?>
            </select></div>
        <div class="col-md-6"><label class="form-label">Téléphone du parent</label>
            <input class="form-control" name="telephone_parent" value="<?= e($eleve['telephone_parent']) ?>"></div>
        <div class="col-md-6"><label class="form-label">Adresse</label>
            <input class="form-control" name="adresse" value="<?= e($eleve['adresse']) ?>"></div>
    </div>
    <div class="card-footer bg-white text-end">
        <a href="index.php" class="btn btn-light">Annuler</a>
        <button class="btn btn-primary">Enregistrer</button>
    </div>
</form>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
