<?php
/**
 * Module Admin - Supprimer un Compte
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/session.php';

exiger_role(ROLE_SUPER_ADMIN);

require_once INCLUDES_PATH . '/fonctions-auth.php';

$identifiant = $_GET['id'] ?? '';

if (empty($identifiant)) {
    $_SESSION['erreur'] = "Identifiant non spécifié.";
    header('Location: ' . BASE_PATH . '/modules/admin/gestion-comptes.php');
    exit();
}

$utilisateur = trouver_utilisateur($identifiant);
if (!$utilisateur) {
    $_SESSION['erreur'] = "Utilisateur non trouvé.";
    header('Location: ' . BASE_PATH . '/modules/admin/gestion-comptes.php');
    exit();
}

// Empêcher la suppression du super administrateur si c'est le dernier compte
$utilisateurs = charger_utilisateurs();
$super_admins = array_filter($utilisateurs, function($u) { return $u['role'] === ROLE_SUPER_ADMIN; });

if ($utilisateur['role'] === ROLE_SUPER_ADMIN && count($super_admins) === 1) {
    $_SESSION['erreur'] = "Impossible de supprimer le dernier super administrateur.";
    header('Location: ' . BASE_PATH . '/modules/admin/gestion-comptes.php');
    exit();
}

if (supprimer_utilisateur($identifiant)) {
    $_SESSION['succes'] = "Compte supprimé avec succès!";
} else {
    $_SESSION['erreur'] = "Erreur lors de la suppression du compte.";
}

header('Location: ' . BASE_PATH . '/modules/admin/gestion-comptes.php');
exit();
?>
