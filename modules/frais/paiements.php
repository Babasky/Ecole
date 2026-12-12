<?php
// Historique et enregistrement des paiements d'un frais.
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();

$frais_id = (int) ($_GET['frais_id'] ?? $_POST['frais_id'] ?? 0);
$frais = db_ligne('SELECT f.*, e.nom, e.prenom, e.matricule FROM frais f JOIN eleves e ON e.id = f.eleve_id WHERE f.id = ?', 'i', [$frais_id]);
if (!$frais) {
    flash('danger', 'Frais introuvable.');
    redirect('modules/frais/index.php');
}

$modes = ['Espèces', 'Mobile money', 'Virement', 'Chèque'];
$erreurs = [];
$saisie = ['montant' => '', 'date_paiement' => date('Y-m-d'), 'mode' => 'Espèces'];

if (est_post()) {
    csrf_verifier();
    $action = $_POST['action'] ?? '';

    if ($action === 'supprimer') {
        db_exec('DELETE FROM paiements WHERE id = ? AND frais_id = ?', 'ii', [(int) ($_POST['paiement_id'] ?? 0), $frais_id]);
        flash('success', 'Paiement supprimé.');
        redirect('modules/frais/paiements.php?frais_id=' . $frais_id);
    }

    $saisie['montant'] = str_replace([' ', ','], ['', '.'], trim($_POST['montant'] ?? ''));
    $saisie['date_paiement'] = trim($_POST['date_paiement'] ?? '');
    $saisie['mode'] = $_POST['mode'] ?? 'Espèces';

    $deja_paye = (float) db_valeur('SELECT COALESCE(SUM(montant), 0) FROM paiements WHERE frais_id = ?', 'i', [$frais_id]);
    $reste = $frais['montant_du'] - $deja_paye;

    if (!is_numeric($saisie['montant']) || $saisie['montant'] <= 0) $erreurs[] = 'Le montant doit être supérieur à 0.';
    elseif ($saisie['montant'] > $reste) $erreurs[] = 'Le montant dépasse le reste à payer (' . montant($reste) . ').';
    if (!date_valide($saisie['date_paiement'])) $erreurs[] = 'Date invalide.';
    if (!in_array($saisie['mode'], $modes, true)) $erreurs[] = 'Mode de paiement invalide.';

    if (!$erreurs) {
        db_exec('INSERT INTO paiements (frais_id, montant, date_paiement, mode) VALUES (?,?,?,?)',
            'idss', [$frais_id, (float) $saisie['montant'], $saisie['date_paiement'], $saisie['mode']]);
        flash('success', 'Paiement enregistré.');
        redirect('modules/frais/paiements.php?frais_id=' . $frais_id);
    }
}

$paiements = db_select('SELECT * FROM paiements WHERE frais_id = ? ORDER BY date_paiement DESC, id DESC', 'i', [$frais_id]);
$paye = array_sum(array_column($paiements, 'montant'));
$reste = max(0, $frais['montant_du'] - $paye);

$titre = 'Paiements';
include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Paiements : <?= e($frais['libelle']) ?></h1>
    <a href="index.php" class="btn btn-light">Retour aux frais</a>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-3"><div class="card-body">
            <div class="mb-2"><strong><?= e($frais['prenom'] . ' ' . $frais['nom']) ?></strong> <span class="text-muted">(<?= e($frais['matricule']) ?>)</span></div>
            <div class="d-flex justify-content-between"><span>Montant dû</span><strong><?= e(montant($frais['montant_du'])) ?></strong></div>
            <div class="d-flex justify-content-between"><span>Payé</span><strong class="text-success"><?= e(montant($paye)) ?></strong></div>
            <div class="d-flex justify-content-between"><span>Reste</span><strong class="text-danger"><?= e(montant($reste)) ?></strong></div>
        </div></div>

        <?php if ($reste > 0): ?>
            <?php foreach ($erreurs as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>
            <form method="post" class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Nouveau paiement</div>
                <div class="card-body">
                    <?= csrf_champ() ?>
                    <input type="hidden" name="frais_id" value="<?= $frais_id ?>">
                    <div class="mb-3"><label class="form-label">Montant (<?= e(DEVISE) ?>)</label>
                        <input class="form-control" name="montant" value="<?= e($saisie['montant']) ?>" required></div>
                    <div class="mb-3"><label class="form-label">Date</label>
                        <input type="date" class="form-control" name="date_paiement" value="<?= e($saisie['date_paiement']) ?>" required></div>
                    <div class="mb-3"><label class="form-label">Mode</label>
                        <select class="form-select" name="mode">
                            <?php foreach ($modes as $m): ?><option<?= $saisie['mode'] === $m ? ' selected' : '' ?>><?= e($m) ?></option><?php endforeach; ?>
                        </select></div>
                    <button class="btn btn-success w-100">Enregistrer</button>
                </div>
            </form>
        <?php else: ?>
            <div class="alert alert-success">Ce frais est entièrement soldé.</div>
        <?php endif; ?>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm"><div class="card-header bg-white fw-semibold">Historique</div>
            <div class="table-responsive"><table class="table align-middle mb-0">
                <thead class="table-light"><tr><th>Date</th><th>Montant</th><th>Mode</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($paiements as $p): ?>
                    <tr>
                        <td><?= e(date_fr($p['date_paiement'])) ?></td>
                        <td><?= e(montant($p['montant'])) ?></td>
                        <td><?= e($p['mode']) ?></td>
                        <td class="text-end">
                            <form method="post" class="d-inline" onsubmit="return confirm('Supprimer ce paiement ?')">
                                <?= csrf_champ() ?>
                                <input type="hidden" name="frais_id" value="<?= $frais_id ?>">
                                <input type="hidden" name="paiement_id" value="<?= (int) $p['id'] ?>">
                                <input type="hidden" name="action" value="supprimer">
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$paiements): ?><tr><td colspan="4" class="text-center text-muted py-4">Aucun paiement.</td></tr><?php endif; ?>
                </tbody></table></div></div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
