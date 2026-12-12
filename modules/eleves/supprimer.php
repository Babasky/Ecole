<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();

if (!est_post()) {
    redirect('modules/eleves/index.php');
}
csrf_verifier();
db_exec('DELETE FROM eleves WHERE id = ?', 'i', [(int) ($_POST['id'] ?? 0)]);
flash('success', 'Élève supprimé.');
redirect('modules/eleves/index.php');
