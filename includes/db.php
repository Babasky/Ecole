<?php
// Accès à MySQL avec l'API procédurale de mysqli et des requêtes préparées.

function db_connexion()
{
    static $lien = null;
    if ($lien === null) {
        mysqli_report(MYSQLI_REPORT_OFF);
        $lien = @mysqli_connect(DB_HOTE, DB_UTILISATEUR, DB_MOT_DE_PASSE, DB_NOM);
        if (!$lien) {
            http_response_code(500);
            die('Connexion à la base impossible : ' . htmlspecialchars(mysqli_connect_error()));
        }
        mysqli_set_charset($lien, 'utf8mb4');
    }
    return $lien;
}

// Prépare et exécute une requête. Retourne l'objet statement, ou false en cas d'échec.
// $types suit la convention de mysqli : "s" texte, "i" entier, "d" décimal.
function db_executer($sql, $types = '', $params = [])
{
    $lien = db_connexion();
    $GLOBALS['db_errno'] = 0;
    $stmt = mysqli_prepare($lien, $sql);
    if (!$stmt) {
        die('Erreur SQL : ' . htmlspecialchars(mysqli_error($lien)));
    }
    if ($types !== '') {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    if (!mysqli_stmt_execute($stmt)) {
        $GLOBALS['db_errno'] = mysqli_stmt_errno($stmt);
        mysqli_stmt_close($stmt);
        return false;
    }
    return $stmt;
}

// Retourne toutes les lignes sous forme de tableaux associatifs.
function db_select($sql, $types = '', $params = [])
{
    $stmt = db_executer($sql, $types, $params);
    if (!$stmt) {
        return [];
    }
    $resultat = mysqli_stmt_get_result($stmt);
    $lignes = $resultat ? mysqli_fetch_all($resultat, MYSQLI_ASSOC) : [];
    mysqli_stmt_close($stmt);
    return $lignes;
}

// Retourne la première ligne, ou null.
function db_ligne($sql, $types = '', $params = [])
{
    $lignes = db_select($sql, $types, $params);
    return $lignes[0] ?? null;
}

// Retourne la première colonne de la première ligne.
function db_valeur($sql, $types = '', $params = [])
{
    $ligne = db_ligne($sql, $types, $params);
    return $ligne ? reset($ligne) : null;
}

// INSERT / UPDATE / DELETE. Retourne le nombre de lignes touchées, ou false en cas d'échec.
function db_exec($sql, $types = '', $params = [])
{
    $stmt = db_executer($sql, $types, $params);
    if (!$stmt) {
        return false;
    }
    $n = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $n;
}

function db_dernier_id()
{
    return mysqli_insert_id(db_connexion());
}

// Code d'erreur de la dernière requête (1062 = doublon).
function db_errno()
{
    return $GLOBALS['db_errno'] ?? 0;
}
