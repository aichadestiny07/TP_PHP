<?php
/**
 * Gestion des sessions utilisateur
 * Ce fichier doit être inclus en début de chaque page protégée
 */

require_once __DIR__ . '/../config/config.php';
require_once INCLUDES_PATH . '/fonctions-auth.php';

// Démarrer la session si pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Vérifie si un utilisateur est connecté
 * @return bool
 */
function est_connecte() {
    return isset($_SESSION['utilisateur']) && isset($_SESSION['utilisateur']['identifiant']);
}

/**
 * Récupère l'utilisateur connecté
 * @return array|null
 */
function obtenir_utilisateur_connecte() {
    return est_connecte() ? $_SESSION['utilisateur'] : null;
}

/**
 * Récupère le rôle de l'utilisateur connecté
 * @return string|null
 */
function obtenir_role_utilisateur() {
    $user = obtenir_utilisateur_connecte();
    return $user ? $user['role'] : null;
}

/**
 * Vérifie si l'utilisateur a une permission spécifique
 * @param string $permission
 * @return bool
 */
function a_permission($permission) {
    global $PERMISSIONS;
    $role = obtenir_role_utilisateur();
    
    if (!$role || !isset($PERMISSIONS[$role])) {
        return false;
    }
    
    return isset($PERMISSIONS[$role][$permission]) && $PERMISSIONS[$role][$permission];
}

/**
 * Vérifie si l'utilisateur a un rôle parmi une liste
 * @param array|string $roles
 * @return bool
 */
function a_role($roles) {
    if (is_string($roles)) {
        $roles = [$roles];
    }
    
    $role_utilisateur = obtenir_role_utilisateur();
    return in_array($role_utilisateur, $roles);
}

/**
 * Redirige vers la page de connexion si pas authentifié
 * @param string $page_redirection URL de redirection après connexion
 */
function exiger_authentification($page_redirection = null) {
    if (!est_connecte()) {
        $_SESSION['page_redirection'] = $page_redirection;
        header('Location: ' . BASE_PATH . '/auth/login.php');
        exit();
    }
}

/**
 * Redirige vers la page de connexion si l'utilisateur n'a pas les rôles requis
 * @param array|string $roles
 * @param string $page_redirection
 */
function exiger_role($roles, $page_redirection = null) {
    exiger_authentification($page_redirection);
    
    if (!a_role($roles)) {
        $_SESSION['erreur'] = "Vous n'avez pas les permissions requises pour accéder à cette page.";
        header('Location: ' . BASE_PATH . '/index.php');
        exit();
    }
}

/**
 * Enregistre un utilisateur dans la session
 * @param array $utilisateur
 */
function enregistrer_session($utilisateur) {
    $_SESSION['utilisateur'] = [
        'identifiant' => $utilisateur['identifiant'],
        'role' => $utilisateur['role'],
        'nom_complet' => $utilisateur['nom_complet'],
        'date_connexion' => date('Y-m-d H:i:s')
    ];
    $_SESSION['dernier_acces'] = time();
}

/**
 * Détruit la session de l'utilisateur
 */
function deconnecter() {
    session_destroy();
}

/**
 * Vérifie si la session a expiré
 * @return bool
 */
function session_expiree() {
    if (isset($_SESSION['dernier_acces'])) {
        $inactivite = time() - $_SESSION['dernier_acces'];
        if ($inactivite > SESSION_TIMEOUT) {
            return true;
        }
        $_SESSION['dernier_acces'] = time();
    }
    return false;
}

// Vérifier l'expiration de session si l'utilisateur est connecté
if (est_connecte() && session_expiree()) {
    session_destroy();
    $_SESSION['avertissement'] = "Votre session a expiré. Veuillez vous reconnecter.";
    header('Location: ' . BASE_PATH . '/auth/login.php');
    exit();
}
?>
