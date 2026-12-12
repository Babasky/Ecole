<?php
require_once __DIR__ . '/includes/init.php';
deconnecter();
session_start(); // nouvelle session pour pouvoir afficher le message
flash('info', 'Vous êtes déconnecté.');
redirect('login.php');
