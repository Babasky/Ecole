<?php
// Petites fonctions utilitaires partagées par toutes les pages.

function e($valeur)
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url($chemin)
{
    return BASE_URL . '/' . ltrim($chemin, '/');
}

function redirect($chemin)
{
    header('Location: ' . url($chemin));
    exit;
}

// --- Messages affichés après une redirection ---
function flash($type, $message)
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flash_afficher()
{
    foreach ($_SESSION['flash'] ?? [] as $f) {
        echo '<div class="alert alert-' . e($f['type']) . ' alert-dismissible fade show" role="alert">'
            . e($f['message'])
            . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    unset($_SESSION['flash']);
}

// --- Protection CSRF ---
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_champ()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verifier()
{
    $envoye = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $envoye)) {
        http_response_code(419);
        die('Session expirée ou formulaire invalide. Revenez en arrière et réessayez.');
    }
}

function est_post()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

// Petit formulaire POST pour supprimer, avec confirmation.
function formulaire_suppression($chemin, $id, $message = 'Supprimer cet élément ?')
{
    return '<form method="post" action="' . e(url($chemin)) . '" class="d-inline" '
        . 'onsubmit="return confirm(' . e(json_encode($message)) . ')">'
        . csrf_champ()
        . '<input type="hidden" name="id" value="' . (int) $id . '">'
        . '<button class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="bi bi-trash"></i></button>'
        . '</form>';
}

// --- Formats d'affichage ---
function montant($n)
{
    return number_format((float) $n, 0, ',', ' ') . ' ' . DEVISE;
}

function date_fr($date)
{
    return $date ? date('d/m/Y', strtotime($date)) : '';
}

function date_valide($date)
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

// --- Listes pour les menus déroulants ---
function classes_tout()
{
    return db_select('SELECT id, nom FROM classes ORDER BY nom');
}

function eleves_tout()
{
    return db_select('SELECT e.id, e.nom, e.prenom, c.nom AS classe
                      FROM eleves e LEFT JOIN classes c ON c.id = e.classe_id
                      ORDER BY e.nom, e.prenom');
}

function matieres_tout()
{
    return db_select('SELECT id, nom FROM matieres ORDER BY nom');
}

function enseignants_tout()
{
    return db_select('SELECT id, nom, prenom FROM enseignants ORDER BY nom, prenom');
}

// Affiche les <option> d'une liste, avec la valeur $choisi présélectionnée.
function options($lignes, $choisi, $libelle)
{
    $html = '';
    foreach ($lignes as $l) {
        $sel = ((string) $l['id'] === (string) $choisi) ? ' selected' : '';
        $html .= '<option value="' . (int) $l['id'] . '"' . $sel . '>' . e($libelle($l)) . '</option>';
    }
    return $html;
}
