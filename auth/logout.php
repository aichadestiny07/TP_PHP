<?php
/**
 * Page de déconnexion
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/session.php';

// Déconnecter l'utilisateur
deconnecter();

// Redirection
header('Location: ' . BASE_PATH . '/auth/login.php?message=deconnecte');
exit();
?>
