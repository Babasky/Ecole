<?php
// Saisie des notes d'une classe entière pour une matière, un trimestre et un type d'évaluation.
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();
$titre = 'Saisie des notes';

$source = est_post() ? $_POST : $_GET;
$classe_id = (int) ($source['classe_id'] ?? 0);
$matiere_id = (int) ($source['matiere_id'] ?? 0);
$trimestre = (int) ($source['trimestre'] ?? 1);
$type_eval = $source['type_eval'] ?? 'Devoir';
if (!in_array($type_eval, ['Devoir', 'Composition'], true)) $type_eval = 'Devoir';
if ($trimestre < 1 || $trimestre > 3) $trimestre = 1;

$selection_complete = $classe_id > 0 && $matiere_id > 0;

if (est_post() && $selection_complete) {
    csrf_verifier();
    $erreurs = 0;
    $enregistrees = 0;
    foreach (($_POST['notes'] ?? []) as $eleve_id => $saisie) {
        $eleve_id = (int) $eleve_id;
        $saisie = str_replace(',', '.', trim($saisie));
        // On ne touche qu'aux élèves de la classe choisie.
        if (!db_valeur('SELECT id FROM eleves WHERE id = ? AND classe_id = ?', 'ii', [$eleve_id, $classe_id])) continue;

        if ($saisie === '') {
            db_exec('DELETE FROM notes WHERE eleve_id=? AND matiere_id=? AND trimestre=? AND type_eval=?',
                'iiis', [$eleve_id, $matiere_id, $trimestre, $type_eval]);
        } elseif (is_numeric($saisie) && $saisie >= 0 && $saisie <= 20) {
            db_exec('INSERT INTO notes (eleve_id, matiere_id, trimestre, type_eval, valeur) VALUES (?,?,?,?,?)
                     ON DUPLICATE KEY UPDATE valeur = VALUES(valeur)',
                'iiisd', [$eleve_id, $matiere_id, $trimestre, $type_eval, (float) $saisie]);
            $enregistrees++;
        } else {
            $erreurs++;
        }
    }
    if ($erreurs > 0) {
        flash('warning', $erreurs . ' valeur(s) ignorée(s) : une note doit être comprise entre 0 et 20.');
    }
    flash('success', 'Notes enregistrées (' . $enregistrees . ').');
    redirect('modules/notes/saisie.php?' . http_build_query([
        'classe_id' => $classe_id, 'matiere_id' => $matiere_id, 'trimestre' => $trimestre, 'type_eval' => $type_eval]));
}

$eleves = [];
$existantes = [];
if ($selection_complete) {
    $eleves = db_select('SELECT id, nom, prenom FROM eleves WHERE classe_id = ? ORDER BY nom, prenom', 'i', [$classe_id]);
    $lignes = db_select('SELECT eleve_id, valeur FROM notes WHERE matiere_id=? AND trimestre=? AND type_eval=?',
        'iis', [$matiere_id, $trimestre, $type_eval]);
    foreach ($lignes as $l) {
        $existantes[$l['eleve_id']] = $l['valeur'];
    }
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Saisie des notes</h1>
    <a href="index.php" class="btn btn-light">Retour aux notes</a>
</div>

<form class="card shadow-sm border-0 mb-3" method="get">
    <div class="card-body row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label">Classe</label>
            <select class="form-select" name="classe_id" required><option value="">Choisir...</option>
                <?= options(classes_tout(), $classe_id, fn($c) => $c['nom']) ?></select></div>
        <div class="col-md-3"><label class="form-label">Matière</label>
            <select class="form-select" name="matiere_id" required><option value="">Choisir...</option>
                <?= options(matieres_tout(), $matiere_id, fn($m) => $m['nom']) ?></select></div>
        <div class="col-md-2"><label class="form-label">Trimestre</label>
            <select class="form-select" name="trimestre">
                <?php for ($t = 1; $t <= 3; $t++): ?><option value="<?= $t ?>"<?= $trimestre === $t ? ' selected' : '' ?>><?= $t ?></option><?php endfor; ?>
            </select></div>
        <div class="col-md-2"><label class="form-label">Type</label>
            <select class="form-select" name="type_eval">
                <?php foreach (['Devoir', 'Composition'] as $t): ?><option<?= $type_eval === $t ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
            </select></div>
        <div class="col-md-2"><button class="btn btn-outline-primary w-100">Afficher</button></div>
    </div>
</form>

<?php if ($selection_complete): ?>
    <form method="post" class="card shadow-sm border-0">
        <?= csrf_champ() ?>
        <input type="hidden" name="classe_id" value="<?= $classe_id ?>">
        <input type="hidden" name="matiere_id" value="<?= $matiere_id ?>">
        <input type="hidden" name="trimestre" value="<?= $trimestre ?>">
        <input type="hidden" name="type_eval" value="<?= e($type_eval) ?>">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light"><tr><th>Élève</th><th style="width: 160px;">Note /20</th></tr></thead>
                <tbody>
                <?php foreach ($eleves as $el): ?>
                    <tr>
                        <td><?= e($el['nom'] . ' ' . $el['prenom']) ?></td>
                        <td><input type="number" step="0.25" min="0" max="20" class="form-control"
                                   name="notes[<?= (int) $el['id'] ?>]"
                                   value="<?= isset($existantes[$el['id']]) ? e($existantes[$el['id']] + 0) : '' ?>"></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$eleves): ?><tr><td colspan="2" class="text-muted text-center py-4">Aucun élève dans cette classe.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if ($eleves): ?>
            <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                <small class="text-muted">Laisser une case vide supprime la note.</small>
                <button class="btn btn-primary">Enregistrer les notes</button>
            </div>
        <?php endif; ?>
    </form>
<?php endif; ?>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
