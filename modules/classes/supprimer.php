<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();

if (!est_post()) {
    redirect('modules/classes/index.php');
}
csrf_verifier();
db_exec('DELETE FROM classes WHERE id = ?', 'i', [(int) ($_POST['id'] ?? 0)]);
flash('success', 'Classe supprimée.');
redirect('modules/classes/index.php');
