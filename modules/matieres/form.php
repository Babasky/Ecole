<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$matiere = ['nom' => '', 'coefficient' => '1', 'enseignant_id' => ''];

if ($id > 0) {
    $existant = db_ligne('SELECT nom, coefficient, enseignant_id FROM matieres WHERE id = ?', 'i', [$id]);
    if (!$existant) {
        flash('danger', 'Matière introuvable.');
        redirect('modules/matieres/index.php');
    }
    $matiere = array_map(fn($v) => (string) $v, $existant);
    $matiere['coefficient'] = (string) ($existant['coefficient'] + 0);
}

$erreurs = [];
if (est_post()) {
    csrf_verifier();
    $matiere['nom'] = trim($_POST['nom'] ?? '');
    $matiere['coefficient'] = str_replace(',', '.', trim($_POST['coefficient'] ?? ''));
    $matiere['enseignant_id'] = trim($_POST['enseignant_id'] ?? '');

    if ($matiere['nom'] === '') $erreurs[] = 'Le nom est obligatoire.';
    if (!is_numeric($matiere['coefficient']) || $matiere['coefficient'] <= 0 || $matiere['coefficient'] > 20) {
        $erreurs[] = 'Le coefficient doit être un nombre entre 0 et 20.';
    }

    if (!$erreurs) {
        $coef = (float) $matiere['coefficient'];
        $ens = $matiere['enseignant_id'] !== '' ? (int) $matiere['enseignant_id'] : null;
        if ($id > 0) {
            $ok = db_exec('UPDATE matieres SET nom=?, coefficient=?, enseignant_id=? WHERE id=?', 'sdii', [$matiere['nom'], $coef, $ens, $id]);
        } else {
            $ok = db_exec('INSERT INTO matieres (nom, coefficient, enseignant_id) VALUES (?,?,?)', 'sdi', [$matiere['nom'], $coef, $ens]);
        }
        if ($ok === false && db_errno() === 1062) {
            $erreurs[] = 'Une matière porte déjà ce nom.';
        } else {
            flash('success', $id > 0 ? 'Matière modifiée.' : 'Matière ajoutée.');
            redirect('modules/matieres/index.php');
        }
    }
}

$titre = $id > 0 ? 'Modifier une matière' : 'Nouvelle matière';
$enseignants = enseignants_tout();
include __DIR__ . '/../../includes/header.php';
?>
<h1 class="h3 mb-3"><?= e($titre) ?></h1>
<?php foreach ($erreurs as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>

<form method="post" class="card shadow-sm border-0">
    <div class="card-body row g-3">
        <?= csrf_champ() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="col-md-5"><label class="form-label">Nom *</label><input class="form-control" name="nom" value="<?= e($matiere['nom']) ?>" required></div>
        <div class="col-md-3"><label class="form-label">Coefficient *</label><input class="form-control" name="coefficient" value="<?= e($matiere['coefficient']) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Enseignant</label>
            <select class="form-select" name="enseignant_id">
                <option value="">- Aucun -</option>
                <?= options($enseignants, $matiere['enseignant_id'], fn($en) => $en['prenom'] . ' ' . $en['nom']) ?>
            </select></div>
    </div>
    <div class="card-footer bg-white text-end">
        <a href="index.php" class="btn btn-light">Annuler</a>
        <button class="btn btn-primary">Enregistrer</button>
    </div>
</form>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
