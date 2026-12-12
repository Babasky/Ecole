<?php
require_once __DIR__ . '/includes/init.php';
exiger_connexion();
$titre = 'Tableau de bord';

$nb_eleves = (int) db_valeur('SELECT COUNT(*) FROM eleves');
$nb_enseignants = (int) db_valeur('SELECT COUNT(*) FROM enseignants');
$nb_classes = (int) db_valeur('SELECT COUNT(*) FROM classes');
$nb_absences_jour = (int) db_valeur('SELECT COUNT(*) FROM absences WHERE date_absence = CURDATE()');
$total_du = (float) db_valeur('SELECT COALESCE(SUM(montant_du), 0) FROM frais');
$total_paye = (float) db_valeur('SELECT COALESCE(SUM(montant), 0) FROM paiements');

$effectifs = db_select('SELECT c.nom, COUNT(e.id) AS effectif
                        FROM classes c LEFT JOIN eleves e ON e.classe_id = c.id
                        GROUP BY c.id ORDER BY c.nom');
$dernieres_absences = db_select('SELECT a.date_absence, a.justifiee, e.nom, e.prenom
                                 FROM absences a JOIN eleves e ON e.id = a.eleve_id
                                 ORDER BY a.date_absence DESC, a.id DESC LIMIT 5');
$taux = $total_du > 0 ? round($total_paye / $total_du * 100) : 0;

include __DIR__ . '/includes/header.php';

$cartes = [
    ['Élèves', $nb_eleves, 'bi-mortarboard', 'primary', 'modules/eleves/index.php'],
    ['Enseignants', $nb_enseignants, 'bi-person-workspace', 'success', 'modules/enseignants/index.php'],
    ['Classes', $nb_classes, 'bi-building', 'info', 'modules/classes/index.php'],
    ['Absences aujourd\'hui', $nb_absences_jour, 'bi-calendar-x', 'warning', 'modules/absences/index.php'],
];
?>
<h1 class="h3 mb-4">Tableau de bord</h1>

<div class="row g-3 mb-4">
    <?php foreach ($cartes as $c): ?>
        <div class="col-6 col-lg-3">
            <a href="<?= e(url($c[4])) ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi <?= e($c[2]) ?> fs-1 text-<?= e($c[3]) ?> me-3"></i>
                        <div>
                            <div class="fs-3 fw-bold text-dark"><?= (int) $c[1] ?></div>
                            <div class="text-muted"><?= e($c[0]) ?></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Frais scolaires</div>
            <div class="card-body">
                <div class="d-flex justify-content-between"><span>Total dû</span><strong><?= e(montant($total_du)) ?></strong></div>
                <div class="d-flex justify-content-between"><span>Encaissé</span><strong class="text-success"><?= e(montant($total_paye)) ?></strong></div>
                <div class="d-flex justify-content-between mb-3"><span>Reste</span><strong class="text-danger"><?= e(montant(max(0, $total_du - $total_paye))) ?></strong></div>
                <div class="progress" role="progressbar"><div class="progress-bar" style="width: <?= (int) $taux ?>%"><?= (int) $taux ?>%</div></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Effectif par classe</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($effectifs as $ef): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <?= e($ef['nom']) ?><span class="badge bg-primary rounded-pill"><?= (int) $ef['effectif'] ?></span>
                    </li>
                <?php endforeach; ?>
                <?php if (!$effectifs): ?><li class="list-group-item text-muted">Aucune classe.</li><?php endif; ?>
            </ul>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Dernières absences</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($dernieres_absences as $a): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span><?= e($a['prenom'] . ' ' . $a['nom']) ?></span>
                        <span class="text-muted small"><?= e(date_fr($a['date_absence'])) ?>
                            <?= $a['justifiee'] ? '<span class="badge bg-success">justifiée</span>' : '<span class="badge bg-danger">non justifiée</span>' ?></span>
                    </li>
                <?php endforeach; ?>
                <?php if (!$dernieres_absences): ?><li class="list-group-item text-muted">Aucune absence.</li><?php endif; ?>
            </ul>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
