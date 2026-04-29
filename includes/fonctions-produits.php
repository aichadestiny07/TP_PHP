<?php
/**
 * Fonctions de gestion des produits
 */

/**
 * Crée un nouveau produit
 * @param string $code_barre
 * @param string $nom
 * @param float $prix_unitaire_ht
 * @param string $date_expiration (format YYYY-MM-DD)
 * @param int $quantite_stock
 * @return array Données du produit
 */
function creer_produit($code_barre, $nom, $prix_unitaire_ht, $date_expiration, $quantite_stock) {
    return [
        'code_barre' => $code_barre,
        'nom' => $nom,
        'prix_unitaire_ht' => (float)$prix_unitaire_ht,
        'date_expiration' => $date_expiration,
        'quantite_stock' => (int)$quantite_stock,
        'date_enregistrement' => date('Y-m-d')
    ];
}

/**
 * Charge tous les produits du fichier JSON
 * @return array Liste des produits
 */
function charger_produits() {
    if (!file_exists(PRODUITS_FILE)) {
        return [];
    }
    $json = file_get_contents(PRODUITS_FILE);
    return json_decode($json, true) ?: [];
}

/**
 * Sauvegarde les produits dans le fichier JSON
 * @param array $produits
 * @return bool Succès de l'opération
 */
function sauvegarder_produits($produits) {
    return file_put_contents(PRODUITS_FILE, json_encode($produits, JSON_PRETTY_PRINT)) !== false;
}

/**
 * Trouve un produit par code-barres
 * @param string $code_barre
 * @return array|null Données du produit ou null
 */
function trouver_produit($code_barre) {
    $produits = charger_produits();
    foreach ($produits as $produit) {
        if ($produit['code_barre'] === $code_barre) {
            return $produit;
        }
    }
    return null;
}

/**
 * Ajoute un nouveau produit à la liste
 * @param array $nouveau_produit
 * @return bool Succès de l'opération
 */
function ajouter_produit($nouveau_produit) {
    $produits = charger_produits();
    
    // Vérifier que le code-barres n'existe pas déjà
    foreach ($produits as $produit) {
        if ($produit['code_barre'] === $nouveau_produit['code_barre']) {
            return false;
        }
    }
    
    $produits[] = $nouveau_produit;
    return sauvegarder_produits($produits);
}

/**
 * Met à jour la quantité en stock d'un produit
 * @param string $code_barre
 * @param int $nouvelle_quantite
 * @return bool Succès de l'opération
 */
function mettre_a_jour_stock($code_barre, $nouvelle_quantite) {
    $produits = charger_produits();
    foreach ($produits as &$produit) {
        if ($produit['code_barre'] === $code_barre) {
            $produit['quantite_stock'] = (int)$nouvelle_quantite;
            return sauvegarder_produits($produits);
        }
    }
    return false;
}

/**
 * Décrémente le stock d'un produit
 * @param string $code_barre
 * @param int $quantite
 * @return bool Succès de l'opération
 */
function decrementer_stock($code_barre, $quantite) {
    $produit = trouver_produit($code_barre);
    if ($produit && $produit['quantite_stock'] >= $quantite) {
        $nouvelle_quantite = $produit['quantite_stock'] - $quantite;
        return mettre_a_jour_stock($code_barre, $nouvelle_quantite);
    }
    return false;
}

/**
 * Valide les données d'un produit
 * @param array $donnees
 * @return array Tableau d'erreurs (vide si valide)
 */
function valider_produit($donnees) {
    $erreurs = [];
    
    // Code-barres
    if (empty($donnees['code_barre'])) {
        $erreurs[] = "Le code-barres est obligatoire.";
    }
    
    // Nom
    if (empty($donnees['nom'])) {
        $erreurs[] = "Le nom du produit est obligatoire.";
    }
    
    // Prix
    if (empty($donnees['prix_unitaire_ht']) || !is_numeric($donnees['prix_unitaire_ht']) || $donnees['prix_unitaire_ht'] <= 0) {
        $erreurs[] = "Le prix unitaire doit être un nombre positif.";
    }
    
    // Date d'expiration
    if (empty($donnees['date_expiration']) || !valider_format_date($donnees['date_expiration'])) {
        $erreurs[] = "La date d'expiration doit être au format YYYY-MM-DD.";
    }
    
    // Quantité
    if (empty($donnees['quantite_stock']) || !is_numeric($donnees['quantite_stock']) || $donnees['quantite_stock'] < 0) {
        $erreurs[] = "La quantité doit être un nombre positif.";
    }
    
    return $erreurs;
}

/**
 * Valide le format d'une date (YYYY-MM-DD)
 * @param string $date
 * @return bool
 */
function valider_format_date($date) {
    $pattern = '/^\d{4}-\d{2}-\d{2}$/';
    if (!preg_match($pattern, $date)) {
        return false;
    }
    
    list($year, $month, $day) = explode('-', $date);
    return checkdate((int)$month, (int)$day, (int)$year);
}

/**
 * Recalcule les statistiques sur les produits
 * @return array Statistiques
 */
function calculer_stats_produits() {
    $produits = charger_produits();
    return [
        'total_produits' => count($produits),
        'quantite_totale' => array_sum(array_column($produits, 'quantite_stock')),
        'valeur_totale' => array_sum(array_map(function($p) { return $p['prix_unitaire_ht'] * $p['quantite_stock']; }, $produits))
    ];
}
?>
