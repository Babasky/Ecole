<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();
$titre = 'Notes';

$classe_id = (int) ($_GET['classe_id'] ?? 0);
$matiere_id = (int) ($_GET['matiere_id'] ?? 0);
$trimestre = (int) ($_GET['trimestre'] ?? 0);

$sql = 'SELECT n.*, e.nom, e.prenom, c.nom AS classe, m.nom AS matiere
        FROM notes n
        JOIN eleves e ON e.id = n.eleve_id
        LEFT JOIN classes c ON c.id = e.classe_id
        JOIN matieres m ON m.id = n.matiere_id WHERE 1=1';
$types = '';
$params = [];
if ($classe_id > 0) { $sql .= ' AND e.classe_id = ?'; $types .= 'i'; $params[] = $classe_id; }
if ($matiere_id > 0) { $sql .= ' AND n.matiere_id = ?'; $types .= 'i'; $params[] = $matiere_id; }
if ($trimestre > 0) { $sql .= ' AND n.trimestre = ?'; $types .= 'i'; $params[] = $trimestre; }
$sql .= ' ORDER BY n.trimestre, m.nom, e.nom, e.prenom LIMIT 500';
$notes = db_select($sql, $types, $params);

include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h1 class="h3 mb-0">Notes</h1>
    <div>
        <a href="bulletin.php" class="btn btn-outline-primary"><i class="bi bi-file-earmark-text"></i> Bulletin</a>
        <a href="saisie.php" class="btn btn-primary"><i class="bi bi-pencil-square"></i> Saisir des notes</a>
    </div>
</div>

<form class="row g-2 mb-3" method="get">
    <div class="col-md-3"><select class="form-select" name="classe_id">
        <option value="0">Toutes les classes</option><?= options(classes_tout(), $classe_id, fn($c) => $c['nom']) ?></select></div>
    <div class="col-md-3"><select class="form-select" name="matiere_id">
        <option value="0">Toutes les matières</option><?= options(matieres_tout(), $matiere_id, fn($m) => $m['nom']) ?></select></div>
    <div class="col-md-3"><select class="form-select" name="trimestre">
        <option value="0">Tous les trimestres</option>
        <?php for ($t = 1; $t <= 3; $t++): ?><option value="<?= $t ?>"<?= $trimestre === $t ? ' selected' : '' ?>>Trimestre <?= $t ?></option><?php endfor; ?>
    </select></div>
    <div class="col-md-3"><button class="btn btn-outline-primary w-100"><i class="bi bi-funnel"></i> Filtrer</button></div>
</form>

<div class="card shadow-sm border-0"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Trim.</th><th>Élève</th><th>Classe</th><th>Matière</th><th>Type</th><th>Note /20</th></tr></thead>
        <tbody>
        <?php foreach ($notes as $n): ?>
            <tr>
                <td>T<?= (int) $n['trimestre'] ?></td>
                <td><?= e($n['prenom'] . ' ' . $n['nom']) ?></td>
                <td><?= e($n['classe'] ?? '-') ?></td>
                <td><?= e($n['matiere']) ?></td>
                <td><?= e($n['type_eval']) ?></td>
                <td><span class="badge bg-<?= $n['valeur'] >= 10 ? 'success' : 'danger' ?>"><?= e(number_format((float) $n['valeur'], 2, ',', '')) ?></span></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$notes): ?><tr><td colspan="6" class="text-center text-muted py-4">Aucune note.</td></tr><?php endif; ?>
        </tbody>
    </table></div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
