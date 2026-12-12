<?php
// Création d'un frais pour un élève, ou pour toute une classe d'un coup.
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$frais = ['libelle' => '', 'montant_du' => '', 'date_echeance' => '', 'eleve_id' => '', 'classe_id' => ''];

if ($id > 0) {
    $existant = db_ligne('SELECT f.*, e.nom, e.prenom FROM frais f JOIN eleves e ON e.id = f.eleve_id WHERE f.id = ?', 'i', [$id]);
    if (!$existant) {
        flash('danger', 'Frais introuvable.');
        redirect('modules/frais/index.php');
    }
    $frais = array_merge($frais, array_map(fn($v) => (string) $v, $existant));
    $frais['montant_du'] = (string) (int) $existant['montant_du'];
}

$erreurs = [];
if (est_post()) {
    csrf_verifier();
    foreach (['libelle', 'montant_du', 'date_echeance', 'eleve_id', 'classe_id'] as $c) {
        if ($id > 0 && in_array($c, ['eleve_id', 'classe_id'], true)) continue;
        $frais[$c] = trim($_POST[$c] ?? '');
    }
    $frais['montant_du'] = str_replace([' ', ','], ['', '.'], $frais['montant_du']);

    if ($frais['libelle'] === '') $erreurs[] = 'Le libellé est obligatoire.';
    if (!is_numeric($frais['montant_du']) || $frais['montant_du'] <= 0) $erreurs[] = 'Le montant doit être supérieur à 0.';
    if ($frais['date_echeance'] !== '' && !date_valide($frais['date_echeance'])) $erreurs[] = 'Date d\'échéance invalide.';
    if ($id === 0 && $frais['eleve_id'] === '' && $frais['classe_id'] === '') $erreurs[] = 'Choisissez un élève ou une classe.';

    if (!$erreurs) {
        $montant = (float) $frais['montant_du'];
        $echeance = $frais['date_echeance'] !== '' ? $frais['date_echeance'] : null;

        if ($id > 0) {
            db_exec('UPDATE frais SET libelle=?, montant_du=?, date_echeance=? WHERE id=?', 'sdsi', [$frais['libelle'], $montant, $echeance, $id]);
            flash('success', 'Frais modifié.');
        } else {
            if ($frais['eleve_id'] !== '') {
                $eleves_cibles = [(int) $frais['eleve_id']];
            } else {
                $eleves_cibles = array_column(db_select('SELECT id FROM eleves WHERE classe_id = ?', 'i', [(int) $frais['classe_id']]), 'id');
            }
            foreach ($eleves_cibles as $eleve_id) {
                db_exec('INSERT INTO frais (eleve_id, libelle, montant_du, date_echeance) VALUES (?,?,?,?)',
                    'isds', [$eleve_id, $frais['libelle'], $montant, $echeance]);
            }
            flash('success', count($eleves_cibles) . ' frais créé(s).');
        }
        redirect('modules/frais/index.php');
    }
}

$titre = $id > 0 ? 'Modifier un frais' : 'Nouveau frais';
include __DIR__ . '/../../includes/header.php';
?>
<h1 class="h3 mb-3"><?= e($titre) ?></h1>
<?php foreach ($erreurs as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>

<form method="post" class="card shadow-sm border-0">
    <div class="card-body row g-3">
        <?= csrf_champ() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <?php if ($id > 0): ?>
            <div class="col-12"><strong>Élève :</strong> <?= e(($existant['prenom'] ?? '') . ' ' . ($existant['nom'] ?? '')) ?></div>
        <?php else: ?>
            <div class="col-md-6"><label class="form-label">Un élève</label>
                <select class="form-select" name="eleve_id"><option value="">- Choisir -</option>
                    <?= options(eleves_tout(), $frais['eleve_id'], fn($el) => $el['nom'] . ' ' . $el['prenom'] . ' (' . ($el['classe'] ?? 'sans classe') . ')') ?></select></div>
            <div class="col-md-6"><label class="form-label">ou toute une classe</label>
                <select class="form-select" name="classe_id"><option value="">- Choisir -</option>
                    <?= options(classes_tout(), $frais['classe_id'], fn($c) => $c['nom']) ?></select>
                <div class="form-text">Si un élève est choisi, la classe est ignorée.</div></div>
        <?php endif; ?>
        <div class="col-md-5"><label class="form-label">Libellé *</label>
            <input class="form-control" name="libelle" value="<?= e($frais['libelle']) ?>" placeholder="Scolarité, Inscription, Uniforme..." required></div>
        <div class="col-md-4"><label class="form-label">Montant dû (<?= e(DEVISE) ?>) *</label>
            <input class="form-control" name="montant_du" value="<?= e($frais['montant_du']) ?>" required></div>
        <div class="col-md-3"><label class="form-label">Échéance</label>
            <input type="date" class="form-control" name="date_echeance" value="<?= e($frais['date_echeance']) ?>"></div>
    </div>
    <div class="card-footer bg-white text-end">
        <a href="index.php" class="btn btn-light">Annuler</a>
        <button class="btn btn-primary">Enregistrer</button>
    </div>
</form>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
