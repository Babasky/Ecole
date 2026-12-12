<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$absence = ['eleve_id' => (string) ($_GET['eleve_id'] ?? ''), 'date_absence' => date('Y-m-d'), 'justifiee' => '0', 'motif' => ''];

if ($id > 0) {
    $existant = db_ligne('SELECT eleve_id, date_absence, justifiee, motif FROM absences WHERE id = ?', 'i', [$id]);
    if (!$existant) {
        flash('danger', 'Absence introuvable.');
        redirect('modules/absences/index.php');
    }
    $absence = array_map(fn($v) => (string) $v, $existant);
}

$erreurs = [];
if (est_post()) {
    csrf_verifier();
    $absence['eleve_id'] = trim($_POST['eleve_id'] ?? '');
    $absence['date_absence'] = trim($_POST['date_absence'] ?? '');
    $absence['justifiee'] = isset($_POST['justifiee']) ? '1' : '0';
    $absence['motif'] = trim($_POST['motif'] ?? '');

    if ($absence['eleve_id'] === '' || !db_valeur('SELECT id FROM eleves WHERE id = ?', 'i', [(int) $absence['eleve_id']])) $erreurs[] = 'Choisissez un élève.';
    if (!date_valide($absence['date_absence'])) $erreurs[] = 'Date invalide.';

    if (!$erreurs) {
        $motif = $absence['motif'] !== '' ? $absence['motif'] : null;
        if ($id > 0) {
            db_exec('UPDATE absences SET eleve_id=?, date_absence=?, justifiee=?, motif=? WHERE id=?',
                'isisi', [(int) $absence['eleve_id'], $absence['date_absence'], (int) $absence['justifiee'], $motif, $id]);
            flash('success', 'Absence modifiée.');
        } else {
            db_exec('INSERT INTO absences (eleve_id, date_absence, justifiee, motif) VALUES (?,?,?,?)',
                'isis', [(int) $absence['eleve_id'], $absence['date_absence'], (int) $absence['justifiee'], $motif]);
            flash('success', 'Absence enregistrée.');
        }
        redirect('modules/absences/index.php');
    }
}

$titre = $id > 0 ? 'Modifier une absence' : 'Nouvelle absence';
include __DIR__ . '/../../includes/header.php';
?>
<h1 class="h3 mb-3"><?= e($titre) ?></h1>
<?php foreach ($erreurs as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>

<form method="post" class="card shadow-sm border-0">
    <div class="card-body row g-3">
        <?= csrf_champ() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="col-md-6"><label class="form-label">Élève *</label>
            <select class="form-select" name="eleve_id" required><option value="">- Choisir -</option>
                <?= options(eleves_tout(), $absence['eleve_id'], fn($el) => $el['nom'] . ' ' . $el['prenom'] . ' (' . ($el['classe'] ?? 'sans classe') . ')') ?></select></div>
        <div class="col-md-3"><label class="form-label">Date *</label>
            <input type="date" class="form-control" name="date_absence" value="<?= e($absence['date_absence']) ?>" required></div>
        <div class="col-md-3 d-flex align-items-end"><div class="form-check">
            <input class="form-check-input" type="checkbox" name="justifiee" id="justifiee"<?= $absence['justifiee'] === '1' ? ' checked' : '' ?>>
            <label class="form-check-label" for="justifiee">Absence justifiée</label></div></div>
        <div class="col-12"><label class="form-label">Motif</label>
            <input class="form-control" name="motif" value="<?= e($absence['motif']) ?>"></div>
    </div>
    <div class="card-footer bg-white text-end">
        <a href="index.php" class="btn btn-light">Annuler</a>
        <button class="btn btn-primary">Enregistrer</button>
    </div>
</form>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
