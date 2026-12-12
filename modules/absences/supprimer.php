<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();

if (!est_post()) {
    redirect('modules/absences/index.php');
}
csrf_verifier();
db_exec('DELETE FROM absences WHERE id = ?', 'i', [(int) ($_POST['id'] ?? 0)]);
flash('success', 'Absence supprimée.');
redirect('modules/absences/index.php');
