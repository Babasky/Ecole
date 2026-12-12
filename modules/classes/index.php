<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();
$titre = 'Classes';

$classes = db_select('SELECT c.*, COUNT(e.id) AS effectif
                      FROM classes c LEFT JOIN eleves e ON e.classe_id = c.id
                      GROUP BY c.id ORDER BY c.nom');

include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Classes</h1>
    <a href="form.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvelle classe</a>
</div>
<div class="card shadow-sm border-0"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Classe</th><th>Niveau</th><th>Effectif</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($classes as $c): ?>
            <tr>
                <td><?= e($c['nom']) ?></td><td><?= e($c['niveau']) ?></td>
                <td><a href="<?= e(url('modules/eleves/index.php?classe_id=' . (int) $c['id'])) ?>"><?= (int) $c['effectif'] ?> élève(s)</a></td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= (int) $c['id'] ?>"><i class="bi bi-pencil"></i></a>
                    <?= formulaire_suppression('modules/classes/supprimer.php', $c['id'], 'Supprimer cette classe ? Ses élèves resteront enregistrés, sans classe.') ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$classes): ?><tr><td colspan="4" class="text-center text-muted py-4">Aucune classe.</td></tr><?php endif; ?>
        </tbody>
    </table></div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
