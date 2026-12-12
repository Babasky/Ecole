<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();
$titre = 'Frais scolaires';

$q = trim($_GET['q'] ?? '');
$classe_id = (int) ($_GET['classe_id'] ?? 0);
$statut = $_GET['statut'] ?? '';

$sql = 'SELECT f.*, e.nom, e.prenom, c.nom AS classe,
               COALESCE((SELECT SUM(p.montant) FROM paiements p WHERE p.frais_id = f.id), 0) AS paye
        FROM frais f
        JOIN eleves e ON e.id = f.eleve_id
        LEFT JOIN classes c ON c.id = e.classe_id WHERE 1=1';
$types = '';
$params = [];
if ($q !== '') {
    $sql .= ' AND (e.nom LIKE ? OR e.prenom LIKE ? OR f.libelle LIKE ?)';
    $like = '%' . $q . '%';
    $types .= 'sss';
    array_push($params, $like, $like, $like);
}
if ($classe_id > 0) { $sql .= ' AND e.classe_id = ?'; $types .= 'i'; $params[] = $classe_id; }
if ($statut === 'impaye') $sql .= ' HAVING paye < f.montant_du';
if ($statut === 'solde') $sql .= ' HAVING paye >= f.montant_du';
$sql .= ' ORDER BY f.id DESC LIMIT 500';
$frais = db_select($sql, $types, $params);

$total_du = $total_paye = 0;
foreach ($frais as $f) {
    $total_du += $f['montant_du'];
    $total_paye += $f['paye'];
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Frais scolaires</h1>
    <a href="form.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouveau frais</a>
</div>

<form class="row g-2 mb-3" method="get">
    <div class="col-md-4"><input class="form-control" name="q" placeholder="Élève ou libellé" value="<?= e($q) ?>"></div>
    <div class="col-md-3"><select class="form-select" name="classe_id">
        <option value="0">Toutes les classes</option><?= options(classes_tout(), $classe_id, fn($c) => $c['nom']) ?></select></div>
    <div class="col-md-3"><select class="form-select" name="statut">
        <option value="">Tous les statuts</option>
        <option value="impaye"<?= $statut === 'impaye' ? ' selected' : '' ?>>Non soldés</option>
        <option value="solde"<?= $statut === 'solde' ? ' selected' : '' ?>>Soldés</option></select></div>
    <div class="col-md-2"><button class="btn btn-outline-primary w-100"><i class="bi bi-funnel"></i> Filtrer</button></div>
</form>

<div class="card shadow-sm border-0"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Élève</th><th>Classe</th><th>Libellé</th><th>Échéance</th><th>Dû</th><th>Payé</th><th>Reste</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($frais as $f):
            $reste = max(0, $f['montant_du'] - $f['paye']); ?>
            <tr>
                <td><?= e($f['prenom'] . ' ' . $f['nom']) ?></td>
                <td><?= e($f['classe'] ?? '-') ?></td>
                <td><?= e($f['libelle']) ?></td>
                <td><?= e(date_fr($f['date_echeance'])) ?></td>
                <td><?= e(montant($f['montant_du'])) ?></td>
                <td><?= e(montant($f['paye'])) ?></td>
                <td><span class="badge bg-<?= $reste > 0 ? 'danger' : 'success' ?>"><?= $reste > 0 ? e(montant($reste)) : 'Soldé' ?></span></td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-success" href="paiements.php?frais_id=<?= (int) $f['id'] ?>" title="Paiements"><i class="bi bi-cash"></i></a>
                    <a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= (int) $f['id'] ?>" title="Modifier"><i class="bi bi-pencil"></i></a>
                    <?= formulaire_suppression('modules/frais/supprimer.php', $f['id'], 'Supprimer ce frais et ses paiements ?') ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$frais): ?><tr><td colspan="8" class="text-center text-muted py-4">Aucun frais.</td></tr><?php endif; ?>
        </tbody>
        <?php if ($frais): ?>
            <tfoot class="table-light fw-bold"><tr><td colspan="4">Total affiché</td>
                <td><?= e(montant($total_du)) ?></td><td><?= e(montant($total_paye)) ?></td>
                <td colspan="2"><?= e(montant(max(0, $total_du - $total_paye))) ?></td></tr></tfoot>
        <?php endif; ?>
    </table></div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
