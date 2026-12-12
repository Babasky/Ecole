<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();
$titre = 'Matières';

$matieres = db_select('SELECT m.*, CONCAT(en.prenom, " ", en.nom) AS enseignant
                       FROM matieres m LEFT JOIN enseignants en ON en.id = m.enseignant_id
                       ORDER BY m.nom');

include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Matières</h1>
    <a href="form.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvelle matière</a>
</div>
<div class="card shadow-sm border-0"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Matière</th><th>Coefficient</th><th>Enseignant</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($matieres as $m): ?>
            <tr>
                <td><?= e($m['nom']) ?></td><td><?= e($m['coefficient'] + 0) ?></td><td><?= e($m['enseignant'] ?? '-') ?></td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= (int) $m['id'] ?>"><i class="bi bi-pencil"></i></a>
                    <?= formulaire_suppression('modules/matieres/supprimer.php', $m['id'], 'Supprimer cette matière et toutes ses notes ?') ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$matieres): ?><tr><td colspan="4" class="text-center text-muted py-4">Aucune matière.</td></tr><?php endif; ?>
        </tbody>
    </table></div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
