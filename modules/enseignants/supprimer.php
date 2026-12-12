<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();

if (!est_post()) {
    redirect('modules/enseignants/index.php');
}
csrf_verifier();
db_exec('DELETE FROM enseignants WHERE id = ?', 'i', [(int) ($_POST['id'] ?? 0)]);
flash('success', 'Enseignant supprimé. Ses matières n\'ont plus d\'enseignant affecté.');
redirect('modules/enseignants/index.php');
