<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_admin();
$titre = 'Utilisateurs';

$utilisateurs = db_select('SELECT id, nom, email, role, cree_le FROM utilisateurs ORDER BY nom');
$moi = utilisateur_courant()['id'];

include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Utilisateurs</h1>
    <a href="form.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvel utilisateur</a>
</div>
<div class="card shadow-sm border-0"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>Créé le</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($utilisateurs as $u): ?>
            <tr>
                <td><?= e($u['nom']) ?><?= (int) $u['id'] === $moi ? ' <span class="badge bg-info">vous</span>' : '' ?></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="badge bg-<?= $u['role'] === 'admin' ? 'primary' : 'secondary' ?>"><?= e($u['role']) ?></span></td>
                <td><?= e(date_fr($u['cree_le'])) ?></td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= (int) $u['id'] ?>"><i class="bi bi-pencil"></i></a>
                    <?php if ((int) $u['id'] !== $moi): ?>
                        <?= formulaire_suppression('modules/utilisateurs/supprimer.php', $u['id'], 'Supprimer ce compte ?') ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
