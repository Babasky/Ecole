<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_admin();

if (!est_post()) {
    redirect('modules/utilisateurs/index.php');
}
csrf_verifier();
$id = (int) ($_POST['id'] ?? 0);

if ($id === utilisateur_courant()['id']) {
    flash('danger', 'Vous ne pouvez pas supprimer votre propre compte.');
} else {
    db_exec('DELETE FROM utilisateurs WHERE id = ?', 'i', [$id]);
    flash('success', 'Utilisateur supprimé.');
}
redirect('modules/utilisateurs/index.php');
