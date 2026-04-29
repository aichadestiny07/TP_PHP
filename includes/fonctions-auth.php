<?php
/**
 * Fonctions d'authentification et gestion des utilisateurs
 */

/**
 * Crée un nouvel utilisateur avec mot de passe haché
 * @param string $identifiant
 * @param string $motdepasse
 * @param string $role
 * @param string $nom_complet
 * @return array Données utilisateur avec mot de passe haché
 */
function creer_utilisateur($identifiant, $motdepasse, $role, $nom_complet) {
    return [
        'identifiant' => $identifiant,
        'mot_de_passe' => password_hash($motdepasse, HASHING_ALGO, HASHING_OPTIONS),
        'role' => $role,
        'nom_complet' => $nom_complet,
        'date_creation' => date('Y-m-d'),
        'actif' => true
    ];
}

/**
 * Charge tous les utilisateurs du fichier JSON
 * @return array Liste des utilisateurs
 */
function charger_utilisateurs() {
    if (!file_exists(UTILISATEURS_FILE)) {
        return [];
    }
    $json = file_get_contents(UTILISATEURS_FILE);
    return json_decode($json, true) ?: [];
}

/**
 * Sauvegarde les utilisateurs dans le fichier JSON
 * @param array $utilisateurs
 * @return bool Succès de l'opération
 */
function sauvegarder_utilisateurs($utilisateurs) {
    return file_put_contents(UTILISATEURS_FILE, json_encode($utilisateurs, JSON_PRETTY_PRINT)) !== false;
}

/**
 * Trouve un utilisateur par identifiant
 * @param string $identifiant
 * @return array|null Données utilisateur ou null
 */
function trouver_utilisateur($identifiant) {
    $utilisateurs = charger_utilisateurs();
    foreach ($utilisateurs as $user) {
        if ($user['identifiant'] === $identifiant) {
            return $user;
        }
    }
    return null;
}

/**
 * Valide les identifiants de connexion
 * @param string $identifiant
 * @param string $motdepasse
 * @return array|false Données utilisateur si succès, false sinon
 */
function valider_connexion($identifiant, $motdepasse) {
    $user = trouver_utilisateur($identifiant);
    if ($user && $user['actif'] && password_verify($motdepasse, $user['mot_de_passe'])) {
        return $user;
    }
    return false;
}

/**
 * Ajoute un nouvel utilisateur à la liste
 * @param array $nouvel_utilisateur
 * @return bool Succès de l'opération
 */
function ajouter_utilisateur($nouvel_utilisateur) {
    $utilisateurs = charger_utilisateurs();
    
    // Vérifier que l'identifiant n'existe pas déjà
    foreach ($utilisateurs as $user) {
        if ($user['identifiant'] === $nouvel_utilisateur['identifiant']) {
            return false;
        }
    }
    
    $utilisateurs[] = $nouvel_utilisateur;
    return sauvegarder_utilisateurs($utilisateurs);
}

/**
 * Supprime un utilisateur par identifiant
 * @param string $identifiant
 * @return bool Succès de l'opération
 */
function supprimer_utilisateur($identifiant) {
    $utilisateurs = charger_utilisateurs();
    $utilisateurs = array_filter($utilisateurs, function($user) use ($identifiant) {
        return $user['identifiant'] !== $identifiant;
    });
    return sauvegarder_utilisateurs(array_values($utilisateurs));
}

/**
 * Désactive/active un compte utilisateur
 * @param string $identifiant
 * @param bool $actif
 * @return bool Succès de l'opération
 */
function definir_statut_utilisateur($identifiant, $actif) {
    $utilisateurs = charger_utilisateurs();
    foreach ($utilisateurs as &$user) {
        if ($user['identifiant'] === $identifiant) {
            $user['actif'] = $actif;
            return sauvegarder_utilisateurs($utilisateurs);
        }
    }
    return false;
}

/**
 * Valide un identifiant (format : prenom.nom)
 * @param string $identifiant
 * @return bool
 */
function valider_format_identifiant($identifiant) {
    return preg_match('/^[a-z]+\.[a-z]+$/i', $identifiant) > 0;
}

/**
 * Valide un mot de passe (minimum 8 caractères)
 * @param string $motdepasse
 * @return bool
 */
function valider_motdepasse($motdepasse) {
    return strlen($motdepasse) >= 8;
}
?>
