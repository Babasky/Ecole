<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$classe = ['nom' => '', 'niveau' => ''];

if ($id > 0) {
    $existant = db_ligne('SELECT nom, niveau FROM classes WHERE id = ?', 'i', [$id]);
    if (!$existant) {
        flash('danger', 'Classe introuvable.');
        redirect('modules/classes/index.php');
    }
    $classe = array_map(fn($v) => (string) $v, $existant);
}

$erreurs = [];
if (est_post()) {
    csrf_verifier();
    $classe['nom'] = trim($_POST['nom'] ?? '');
    $classe['niveau'] = trim($_POST['niveau'] ?? '');
    if ($classe['nom'] === '') $erreurs[] = 'Le nom de la classe est obligatoire.';

    if (!$erreurs) {
        $niveau = $classe['niveau'] ?: null;
        if ($id > 0) {
            $ok = db_exec('UPDATE classes SET nom=?, niveau=? WHERE id=?', 'ssi', [$classe['nom'], $niveau, $id]);
        } else {
            $ok = db_exec('INSERT INTO classes (nom, niveau) VALUES (?, ?)', 'ss', [$classe['nom'], $niveau]);
        }
        if ($ok === false && db_errno() === 1062) {
            $erreurs[] = 'Une classe porte déjà ce nom.';
        } else {
            flash('success', $id > 0 ? 'Classe modifiée.' : 'Classe ajoutée.');
            redirect('modules/classes/index.php');
        }
    }
}

$titre = $id > 0 ? 'Modifier une classe' : 'Nouvelle classe';
include __DIR__ . '/../../includes/header.php';
?>
<h1 class="h3 mb-3"><?= e($titre) ?></h1>
<?php foreach ($erreurs as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>

<form method="post" class="card shadow-sm border-0">
    <div class="card-body row g-3">
        <?= csrf_champ() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="col-md-6"><label class="form-label">Nom *</label><input class="form-control" name="nom" value="<?= e($classe['nom']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Niveau</label><input class="form-control" name="niveau" value="<?= e($classe['niveau']) ?>" placeholder="Primaire, Collège, Lycée..."></div>
    </div>
    <div class="card-footer bg-white text-end">
        <a href="index.php" class="btn btn-light">Annuler</a>
        <button class="btn btn-primary">Enregistrer</button>
    </div>
</form>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
