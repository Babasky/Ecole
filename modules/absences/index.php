<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();
$titre = 'Absences';

$q = trim($_GET['q'] ?? '');
$classe_id = (int) ($_GET['classe_id'] ?? 0);
$date = trim($_GET['date'] ?? '');

$sql = 'SELECT a.*, e.nom, e.prenom, c.nom AS classe
        FROM absences a JOIN eleves e ON e.id = a.eleve_id
        LEFT JOIN classes c ON c.id = e.classe_id WHERE 1=1';
$types = '';
$params = [];
if ($q !== '') {
    $sql .= ' AND (e.nom LIKE ? OR e.prenom LIKE ?)';
    $like = '%' . $q . '%';
    $types .= 'ss';
    array_push($params, $like, $like);
}
if ($classe_id > 0) { $sql .= ' AND e.classe_id = ?'; $types .= 'i'; $params[] = $classe_id; }
if ($date !== '' && date_valide($date)) { $sql .= ' AND a.date_absence = ?'; $types .= 's'; $params[] = $date; }
$sql .= ' ORDER BY a.date_absence DESC, a.id DESC LIMIT 500';
$absences = db_select($sql, $types, $params);

include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Absences <span class="badge bg-secondary"><?= count($absences) ?></span></h1>
    <a href="form.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvelle absence</a>
</div>

<form class="row g-2 mb-3" method="get">
    <div class="col-md-4"><input class="form-control" name="q" placeholder="Nom ou prénom" value="<?= e($q) ?>"></div>
    <div class="col-md-3"><select class="form-select" name="classe_id">
        <option value="0">Toutes les classes</option><?= options(classes_tout(), $classe_id, fn($c) => $c['nom']) ?></select></div>
    <div class="col-md-3"><input type="date" class="form-control" name="date" value="<?= e($date) ?>"></div>
    <div class="col-md-2"><button class="btn btn-outline-primary w-100"><i class="bi bi-funnel"></i> Filtrer</button></div>
</form>

<div class="card shadow-sm border-0"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Date</th><th>Élève</th><th>Classe</th><th>Statut</th><th>Motif</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($absences as $a): ?>
            <tr>
                <td><?= e(date_fr($a['date_absence'])) ?></td>
                <td><?= e($a['prenom'] . ' ' . $a['nom']) ?></td>
                <td><?= e($a['classe'] ?? '-') ?></td>
                <td><?= $a['justifiee'] ? '<span class="badge bg-success">Justifiée</span>' : '<span class="badge bg-danger">Non justifiée</span>' ?></td>
                <td><?= e($a['motif']) ?></td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= (int) $a['id'] ?>"><i class="bi bi-pencil"></i></a>
                    <?= formulaire_suppression('modules/absences/supprimer.php', $a['id'], 'Supprimer cette absence ?') ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$absences): ?><tr><td colspan="6" class="text-center text-muted py-4">Aucune absence.</td></tr><?php endif; ?>
        </tbody>
    </table></div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
