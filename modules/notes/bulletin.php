<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();
$titre = 'Bulletin';

$eleve_id = (int) ($_GET['eleve_id'] ?? 0);
$trimestre = (int) ($_GET['trimestre'] ?? 1);
if ($trimestre < 1 || $trimestre > 3) $trimestre = 1;

$eleve = null;
$lignes = [];
$moyenne_generale = null;

if ($eleve_id > 0) {
    $eleve = db_ligne('SELECT e.*, c.nom AS classe FROM eleves e LEFT JOIN classes c ON c.id = e.classe_id WHERE e.id = ?', 'i', [$eleve_id]);
    if ($eleve) {
        $lignes = db_select('SELECT m.nom, m.coefficient, ROUND(AVG(n.valeur), 2) AS moyenne
                             FROM notes n JOIN matieres m ON m.id = n.matiere_id
                             WHERE n.eleve_id = ? AND n.trimestre = ?
                             GROUP BY m.id ORDER BY m.nom', 'ii', [$eleve_id, $trimestre]);
        $somme = 0;
        $coefs = 0;
        foreach ($lignes as $l) {
            $somme += $l['moyenne'] * $l['coefficient'];
            $coefs += $l['coefficient'];
        }
        $moyenne_generale = $coefs > 0 ? round($somme / $coefs, 2) : null;
    }
}

function appreciation($m)
{
    if ($m >= 16) return 'Excellent';
    if ($m >= 14) return 'Très bien';
    if ($m >= 12) return 'Bien';
    if ($m >= 10) return 'Passable';
    return 'Insuffisant';
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3 d-print-none">
    <h1 class="h3 mb-0">Bulletin de notes</h1>
    <a href="index.php" class="btn btn-light">Retour aux notes</a>
</div>

<form class="card shadow-sm border-0 mb-3 d-print-none" method="get">
    <div class="card-body row g-2 align-items-end">
        <div class="col-md-6"><label class="form-label">Élève</label>
            <select class="form-select" name="eleve_id" required><option value="">Choisir...</option>
                <?= options(eleves_tout(), $eleve_id, fn($el) => $el['nom'] . ' ' . $el['prenom'] . ' (' . ($el['classe'] ?? 'sans classe') . ')') ?></select></div>
        <div class="col-md-3"><label class="form-label">Trimestre</label>
            <select class="form-select" name="trimestre">
                <?php for ($t = 1; $t <= 3; $t++): ?><option value="<?= $t ?>"<?= $trimestre === $t ? ' selected' : '' ?>>Trimestre <?= $t ?></option><?php endfor; ?>
            </select></div>
        <div class="col-md-3"><button class="btn btn-outline-primary w-100">Afficher</button></div>
    </div>
</form>

<?php if ($eleve): ?>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="text-center mb-4">
                <h2 class="h4 mb-0"><?= e(NOM_ECOLE) ?></h2>
                <div class="text-muted">Bulletin du trimestre <?= $trimestre ?></div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6"><strong>Élève :</strong> <?= e($eleve['prenom'] . ' ' . $eleve['nom']) ?></div>
                <div class="col-md-3"><strong>Matricule :</strong> <?= e($eleve['matricule']) ?></div>
                <div class="col-md-3"><strong>Classe :</strong> <?= e($eleve['classe'] ?? '-') ?></div>
            </div>
            <table class="table table-bordered">
                <thead class="table-light"><tr><th>Matière</th><th>Coef.</th><th>Moyenne /20</th><th>Points</th></tr></thead>
                <tbody>
                <?php foreach ($lignes as $l): ?>
                    <tr><td><?= e($l['nom']) ?></td><td><?= e($l['coefficient'] + 0) ?></td>
                        <td><?= e(number_format((float) $l['moyenne'], 2, ',', '')) ?></td>
                        <td><?= e(number_format($l['moyenne'] * $l['coefficient'], 2, ',', '')) ?></td></tr>
                <?php endforeach; ?>
                <?php if (!$lignes): ?><tr><td colspan="4" class="text-center text-muted">Aucune note pour ce trimestre.</td></tr><?php endif; ?>
                </tbody>
                <?php if ($moyenne_generale !== null): ?>
                    <tfoot><tr class="fw-bold"><td colspan="2">Moyenne générale</td>
                        <td colspan="2"><?= e(number_format($moyenne_generale, 2, ',', '')) ?> / 20 - <?= e(appreciation($moyenne_generale)) ?></td></tr></tfoot>
                <?php endif; ?>
            </table>
            <button class="btn btn-outline-secondary d-print-none" onclick="window.print()"><i class="bi bi-printer"></i> Imprimer</button>
        </div>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
