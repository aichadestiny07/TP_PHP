<?php
/**
 * Configuration globale du système de facturation
 * Paramètres constants et chemins vers les fichiers de données
 */

// ===== CHEMIN DE BASE =====
define('BASE_PATH', __DIR__ . '/..');
define('DATA_PATH', BASE_PATH . '/data');
define('INCLUDES_PATH', BASE_PATH . '/includes');

// ===== FICHIERS DE PERSISTANCE =====
define('PRODUITS_FILE', DATA_PATH . '/produits.json');
define('FACTURES_FILE', DATA_PATH . '/factures.json');
define('UTILISATEURS_FILE', DATA_PATH . '/utilisateurs.json');

// ===== PARAMETRES COMMERCIAUX =====
define('TVA_RATE', 0.18); // 18% de TVA
define('DEVISE', 'CDF'); // Devise utilisée

// ===== CONFIGURATION DE SESSION =====
define('SESSION_TIMEOUT', 3600); // Durée de session en secondes (1 heure)

// ===== ROLES ET PERMISSIONS =====
define('ROLE_CAISSIER', 'caissier');
define('ROLE_MANAGER', 'manager');
define('ROLE_SUPER_ADMIN', 'super_administrateur');

// ===== PERMISSIONS PAR ROLE =====
$PERMISSIONS = [
    ROLE_CAISSIER => [
        'scanner_code_barre' => true,
        'creer_facture' => true,
        'consulter_facture' => true,
    ],
    ROLE_MANAGER => [
        'scanner_code_barre' => true,
        'creer_facture' => true,
        'consulter_facture' => true,
        'enregistrer_produit' => true,
        'modifier_stock' => true,
        'consulter_rapports' => true,
    ],
    ROLE_SUPER_ADMIN => [
        'scanner_code_barre' => true,
        'creer_facture' => true,
        'consulter_facture' => true,
        'enregistrer_produit' => true,
        'modifier_stock' => true,
        'consulter_rapports' => true,
        'creer_compte' => true,
        'supprimer_compte' => true,
    ],
];

// ===== CONFIGURATION DE SÉCURITÉ =====
define('HASHING_ALGO', PASSWORD_BCRYPT);
define('HASHING_OPTIONS', ['cost' => 10]);

// Activation de rapport d'erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
