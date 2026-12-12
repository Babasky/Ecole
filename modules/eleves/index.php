<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();
$titre = 'Élèves';

$q = trim($_GET['q'] ?? '');
$classe_id = (int) ($_GET['classe_id'] ?? 0);

$sql = 'SELECT e.*, c.nom AS classe FROM eleves e LEFT JOIN classes c ON c.id = e.classe_id WHERE 1=1';
$types = '';
$params = [];
if ($q !== '') {
    $sql .= ' AND (e.nom LIKE ? OR e.prenom LIKE ? OR e.matricule LIKE ?)';
    $like = '%' . $q . '%';
    $types .= 'sss';
    array_push($params, $like, $like, $like);
}
if ($classe_id > 0) {
    $sql .= ' AND e.classe_id = ?';
    $types .= 'i';
    $params[] = $classe_id;
}
$sql .= ' ORDER BY e.nom, e.prenom';
$eleves = db_select($sql, $types, $params);
$classes = classes_tout();

include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Élèves <span class="badge bg-secondary"><?= count($eleves) ?></span></h1>
    <a href="form.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvel élève</a>
</div>

<form class="row g-2 mb-3" method="get">
    <div class="col-md-5"><input class="form-control" name="q" placeholder="Nom, prénom ou matricule" value="<?= e($q) ?>"></div>
    <div class="col-md-4">
        <select class="form-select" name="classe_id">
            <option value="0">Toutes les classes</option>
            <?= options($classes, $classe_id, fn($c) => $c['nom']) ?>
        </select>
    </div>
    <div class="col-md-3"><button class="btn btn-outline-primary w-100"><i class="bi bi-search"></i> Filtrer</button></div>
</form>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Matricule</th><th>Nom</th><th>Prénom</th><th>Sexe</th><th>Classe</th><th>Tél. parent</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($eleves as $el): ?>
                    <tr>
                        <td><?= e($el['matricule']) ?></td>
                        <td><?= e($el['nom']) ?></td>
                        <td><?= e($el['prenom']) ?></td>
                        <td><?= e($el['sexe']) ?></td>
                        <td><?= e($el['classe'] ?? '-') ?></td>
                        <td><?= e($el['telephone_parent']) ?></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-secondary" href="fiche.php?id=<?= (int) $el['id'] ?>" title="Fiche"><i class="bi bi-eye"></i></a>
                            <a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= (int) $el['id'] ?>" title="Modifier"><i class="bi bi-pencil"></i></a>
                            <?= formulaire_suppression('modules/eleves/supprimer.php', $el['id'], 'Supprimer cet élève et tout son historique (notes, frais, absences) ?') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$eleves): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Aucun élève trouvé.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
