<?php
// Point d'entrée commun : à inclure en tête de chaque page.
require_once __DIR__ . '/../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/fonctions.php';
require_once __DIR__ . '/auth.php';
