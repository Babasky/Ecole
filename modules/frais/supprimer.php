<?php
require_once __DIR__ . '/../../includes/init.php';
exiger_connexion();

if (!est_post()) {
    redirect('modules/frais/index.php');
}
csrf_verifier();
db_exec('DELETE FROM frais WHERE id = ?', 'i', [(int) ($_POST['id'] ?? 0)]);
flash('success', 'Frais supprimé.');
redirect('modules/frais/index.php');
