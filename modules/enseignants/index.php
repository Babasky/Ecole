<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();
$titre = 'Enseignants';

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $like = '%' . $q . '%';
    $enseignants = db_select('SELECT * FROM enseignants WHERE nom LIKE ? OR prenom LIKE ? OR specialite LIKE ? ORDER BY nom, prenom',
        'sss', [$like, $like, $like]);
} else {
    $enseignants = db_select('SELECT * FROM enseignants ORDER BY nom, prenom');
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Enseignants <span class="badge bg-secondary"><?= count($enseignants) ?></span></h1>
    <a href="form.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvel enseignant</a>
</div>

<form class="row g-2 mb-3" method="get">
    <div class="col-md-9"><input class="form-control" name="q" placeholder="Nom, prénom ou spécialité" value="<?= e($q) ?>"></div>
    <div class="col-md-3"><button class="btn btn-outline-primary w-100"><i class="bi bi-search"></i> Rechercher</button></div>
</form>

<div class="card shadow-sm border-0"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Nom</th><th>Prénom</th><th>Spécialité</th><th>Téléphone</th><th>E-mail</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($enseignants as $en): ?>
            <tr>
                <td><?= e($en['nom']) ?></td><td><?= e($en['prenom']) ?></td><td><?= e($en['specialite']) ?></td>
                <td><?= e($en['telephone']) ?></td><td><?= e($en['email']) ?></td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= (int) $en['id'] ?>"><i class="bi bi-pencil"></i></a>
                    <?= formulaire_suppression('modules/enseignants/supprimer.php', $en['id'], 'Supprimer cet enseignant ?') ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$enseignants): ?><tr><td colspan="6" class="text-center text-muted py-4">Aucun enseignant.</td></tr><?php endif; ?>
        </tbody>
    </table></div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
