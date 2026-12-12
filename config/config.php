<?php
// Réglages de l'application : à adapter à votre serveur.
define('DB_HOTE', 'localhost');
define('DB_NOM', 'ecole');
define('DB_UTILISATEUR', 'ecole');
define('DB_MOT_DE_PASSE', '');

define('NOM_ECOLE', 'Mon École');
define('DEVISE', 'FCFA');

// Chemin web de l'application, détecté automatiquement
// (vide si le projet est à la racine du serveur).
$racine_projet = str_replace('\\', '/', dirname(__DIR__));
$racine_web = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? ''), '/');
define('BASE_URL', ($racine_web !== '' && strpos($racine_projet, $racine_web) === 0)
    ? substr($racine_projet, strlen($racine_web))
    : '');
