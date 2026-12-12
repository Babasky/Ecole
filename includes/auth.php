<?php
// Authentification par session.

function utilisateur_courant()
{
    return $_SESSION['utilisateur'] ?? null;
}

function connecter($utilisateur)
{
    session_regenerate_id(true);
    $_SESSION['utilisateur'] = [
        'id' => (int) $utilisateur['id'],
        'nom' => $utilisateur['nom'],
        'role' => $utilisateur['role'],
    ];
}

function deconnecter()
{
    $_SESSION = [];
    session_destroy();
}

function exiger_connexion()
{
    if (!utilisateur_courant()) {
        redirect('login.php');
    }
}

function est_admin()
{
    $u = utilisateur_courant();
    return $u && $u['role'] === 'admin';
}

function exiger_admin()
{
    exiger_connexion();
    if (!est_admin()) {
        http_response_code(403);
        die('Accès réservé à l\'administrateur.');
    }
}

function nombre_utilisateurs()
{
    return (int) db_valeur('SELECT COUNT(*) FROM utilisateurs');
}
