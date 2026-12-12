<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();

if (!est_post()) {
    redirect('modules/matieres/index.php');
}
csrf_verifier();
db_exec('DELETE FROM matieres WHERE id = ?', 'i', [(int) ($_POST['id'] ?? 0)]);
flash('success', 'Matière supprimée.');
redirect('modules/matieres/index.php');
