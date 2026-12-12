<?php
// En-tête des pages protégées : <head>, barre de navigation, messages.
include __DIR__ . '/head.php';

$menu = [
    'index.php' => ['Accueil', 'bi-speedometer2'],
    'modules/eleves/index.php' => ['Élèves', 'bi-mortarboard'],
    'modules/enseignants/index.php' => ['Enseignants', 'bi-person-workspace'],
    'modules/classes/index.php' => ['Classes', 'bi-building'],
    'modules/matieres/index.php' => ['Matières', 'bi-book'],
    'modules/notes/index.php' => ['Notes', 'bi-journal-check'],
    'modules/frais/index.php' => ['Frais', 'bi-cash-coin'],
    'modules/absences/index.php' => ['Absences', 'bi-calendar-x'],
];
// Chemin de la page courante, sans le préfixe de l'application (ex. /modules/eleves/index.php)
$page_courante = substr($_SERVER['SCRIPT_NAME'], strlen(BASE_URL));
$u = utilisateur_courant();
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= e(url('index.php')) ?>"><i class="bi bi-bank"></i> <?= e(NOM_ECOLE) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav me-auto">
                <?php foreach ($menu as $chemin => $infos):
                    $actif = ($chemin === 'index.php')
                        ? $page_courante === '/index.php'
                        : strpos($page_courante, '/' . dirname($chemin) . '/') === 0;
                    ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $actif ? ' active' : '' ?>" href="<?= e(url($chemin)) ?>">
                            <i class="bi <?= e($infos[1]) ?>"></i> <?= e($infos[0]) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
                <?php if (est_admin()): ?>
                    <li class="nav-item">
                        <a class="nav-link<?= strpos($page_courante, '/modules/utilisateurs/') === 0 ? ' active' : '' ?>"
                           href="<?= e(url('modules/utilisateurs/index.php')) ?>"><i class="bi bi-people"></i> Utilisateurs</a>
                    </li>
                <?php endif; ?>
            </ul>
            <span class="navbar-text me-3"><i class="bi bi-person-circle"></i> <?= e($u['nom'] ?? '') ?></span>
            <a class="btn btn-outline-light btn-sm" href="<?= e(url('logout.php')) ?>">Déconnexion</a>
        </div>
    </div>
</nav>
<main class="container py-4">
    <?php flash_afficher(); ?>
