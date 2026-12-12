<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();

$id = (int) ($_GET['id'] ?? 0);
$eleve = db_ligne('SELECT e.*, c.nom AS classe FROM eleves e LEFT JOIN classes c ON c.id = e.classe_id WHERE e.id = ?', 'i', [$id]);
if (!$eleve) {
    flash('danger', 'Élève introuvable.');
    redirect('modules/eleves/index.php');
}

$moyennes = db_select('SELECT n.trimestre, m.nom, m.coefficient, ROUND(AVG(n.valeur), 2) AS moyenne
                       FROM notes n JOIN matieres m ON m.id = n.matiere_id
                       WHERE n.eleve_id = ? GROUP BY n.trimestre, m.id ORDER BY n.trimestre, m.nom', 'i', [$id]);
$frais = db_select('SELECT f.*, COALESCE((SELECT SUM(p.montant) FROM paiements p WHERE p.frais_id = f.id), 0) AS paye
                    FROM frais f WHERE f.eleve_id = ? ORDER BY f.id DESC', 'i', [$id]);
$absences = db_select('SELECT * FROM absences WHERE eleve_id = ? ORDER BY date_absence DESC', 'i', [$id]);

$titre = 'Fiche élève';
include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0"><?= e($eleve['prenom'] . ' ' . $eleve['nom']) ?></h1>
    <div>
        <a href="<?= e(url('modules/notes/bulletin.php?eleve_id=' . $id)) ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-file-earmark-text"></i> Bulletin</a>
        <a href="form.php?id=<?= $id ?>" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i> Modifier</a>
        <a href="index.php" class="btn btn-light btn-sm">Retour</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100"><div class="card-header bg-white fw-semibold">Identité</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Matricule :</strong> <?= e($eleve['matricule']) ?></li>
                <li class="list-group-item"><strong>Classe :</strong> <?= e($eleve['classe'] ?? '-') ?></li>
                <li class="list-group-item"><strong>Sexe :</strong> <?= e($eleve['sexe']) ?></li>
                <li class="list-group-item"><strong>Naissance :</strong> <?= e(date_fr($eleve['date_naissance'])) ?></li>
                <li class="list-group-item"><strong>Tél. parent :</strong> <?= e($eleve['telephone_parent']) ?></li>
                <li class="list-group-item"><strong>Adresse :</strong> <?= e($eleve['adresse']) ?></li>
            </ul></div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-3"><div class="card-header bg-white fw-semibold">Moyennes par matière</div>
            <div class="table-responsive"><table class="table mb-0">
                <thead class="table-light"><tr><th>Trimestre</th><th>Matière</th><th>Coef.</th><th>Moyenne /20</th></tr></thead>
                <tbody>
                <?php foreach ($moyennes as $m): ?>
                    <tr><td>T<?= (int) $m['trimestre'] ?></td><td><?= e($m['nom']) ?></td><td><?= e($m['coefficient'] + 0) ?></td><td><?= e($m['moyenne']) ?></td></tr>
                <?php endforeach; ?>
                <?php if (!$moyennes): ?><tr><td colspan="4" class="text-muted text-center">Aucune note.</td></tr><?php endif; ?>
                </tbody></table></div></div>

        <div class="card border-0 shadow-sm mb-3"><div class="card-header bg-white fw-semibold">Frais scolaires</div>
            <div class="table-responsive"><table class="table mb-0">
                <thead class="table-light"><tr><th>Libellé</th><th>Dû</th><th>Payé</th><th>Reste</th></tr></thead>
                <tbody>
                <?php foreach ($frais as $f): ?>
                    <tr><td><a href="<?= e(url('modules/frais/paiements.php?frais_id=' . (int) $f['id'])) ?>"><?= e($f['libelle']) ?></a></td>
                        <td><?= e(montant($f['montant_du'])) ?></td><td><?= e(montant($f['paye'])) ?></td>
                        <td><?= e(montant(max(0, $f['montant_du'] - $f['paye']))) ?></td></tr>
                <?php endforeach; ?>
                <?php if (!$frais): ?><tr><td colspan="4" class="text-muted text-center">Aucun frais.</td></tr><?php endif; ?>
                </tbody></table></div></div>

        <div class="card border-0 shadow-sm"><div class="card-header bg-white fw-semibold">Absences (<?= count($absences) ?>)</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($absences as $a): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span><?= e(date_fr($a['date_absence'])) ?> <span class="text-muted"><?= e($a['motif']) ?></span></span>
                        <?= $a['justifiee'] ? '<span class="badge bg-success">justifiée</span>' : '<span class="badge bg-danger">non justifiée</span>' ?>
                    </li>
                <?php endforeach; ?>
                <?php if (!$absences): ?><li class="list-group-item text-muted">Aucune absence.</li><?php endif; ?>
            </ul></div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
