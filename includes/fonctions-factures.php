<?php
/**
 * Fonctions de gestion des factures
 */

/**
 * Génère un identifiant unique pour une facture
 * Format: FAC-YYYYMMDD-XXX (où XXX est un numéro séquentiel)
 * @return string ID de facture
 */
function generer_id_facture() {
    $date = date('Ymd');
    $factures = charger_factures();
    
    // Compter les factures du jour
    $factures_du_jour = array_filter($factures, function($f) use ($date) {
        return strpos($f['id_facture'], $date) !== false;
    });
    
    $numero = str_pad(count($factures_du_jour) + 1, 3, '0', STR_PAD_LEFT);
    return "FAC-" . $date . "-" . $numero;
}

/**
 * Crée une nouvelle facture
 * @param string $caissier Identifiant du caissier
 * @param array $articles Liste des articles
 * @return array Données de la facture
 */
function creer_facture($caissier, $articles = []) {
    $facture = [
        'id_facture' => generer_id_facture(),
        'date' => date('Y-m-d'),
        'heure' => date('H:i:s'),
        'caissier' => $caissier,
        'articles' => $articles,
        'total_ht' => 0.0,
        'tva' => 0.0,
        'total_ttc' => 0.0
    ];
    
    // Calculer les totaux si articles présents
    if (!empty($articles)) {
        $facture = calculer_totaux_facture($facture);
    }
    
    return $facture;
}

/**
 * Ajoute une ligne à une facture
 * @param array &$facture
 * @param string $code_barre
 * @param string $nom
 * @param float $prix_unitaire_ht
 * @param int $quantite
 * @return bool Succès de l'opération
 */
function ajouter_article_facture(&$facture, $code_barre, $nom, $prix_unitaire_ht, $quantite) {
    $article = [
        'code_barre' => $code_barre,
        'nom' => $nom,
        'prix_unitaire_ht' => (float)$prix_unitaire_ht,
        'quantite' => (int)$quantite,
        'sous_total_ht' => (float)$prix_unitaire_ht * (int)$quantite
    ];
    
    $facture['articles'][] = $article;
    $facture = calculer_totaux_facture($facture);
    return true;
}

/**
 * Recalcule les totaux d'une facture
 * @param array $facture
 * @return array Facture avec totaux recalculés
 */
function calculer_totaux_facture($facture) {
    $total_ht = 0.0;
    
    foreach ($facture['articles'] as $article) {
        $total_ht += $article['sous_total_ht'];
    }
    
    $tva = $total_ht * TVA_RATE;
    $total_ttc = $total_ht + $tva;
    
    $facture['total_ht'] = round($total_ht, 2);
    $facture['tva'] = round($tva, 2);
    $facture['total_ttc'] = round($total_ttc, 2);
    
    return $facture;
}

/**
 * Charge toutes les factures du fichier JSON
 * @return array Liste des factures
 */
function charger_factures() {
    if (!file_exists(FACTURES_FILE)) {
        return [];
    }
    $json = file_get_contents(FACTURES_FILE);
    return json_decode($json, true) ?: [];
}

/**
 * Sauvegarde les factures dans le fichier JSON
 * @param array $factures
 * @return bool Succès de l'opération
 */
function sauvegarder_factures($factures) {
    return file_put_contents(FACTURES_FILE, json_encode($factures, JSON_PRETTY_PRINT)) !== false;
}

/**
 * Enregistre une facture
 * @param array $facture
 * @return bool Succès de l'opération
 */
function enregistrer_facture($facture) {
    $factures = charger_factures();
    $factures[] = $facture;
    return sauvegarder_factures($factures);
}

/**
 * Trouve une facture par ID
 * @param string $id_facture
 * @return array|null Données de la facture ou null
 */
function trouver_facture($id_facture) {
    $factures = charger_factures();
    foreach ($factures as $facture) {
        if ($facture['id_facture'] === $id_facture) {
            return $facture;
        }
    }
    return null;
}

/**
 * Récupère les factures d'une certaine date
 * @param string $date (format YYYY-MM-DD)
 * @return array Factures du jour
 */
function factures_par_date($date) {
    $factures = charger_factures();
    return array_filter($factures, function($f) use ($date) {
        return $f['date'] === $date;
    });
}

/**
 * Calcule le total des ventes d'une journée
 * @param string $date
 * @return float Total TTC du jour
 */
function total_ventes_jour($date) {
    $factures = factures_par_date($date);
    $total = 0.0;
    foreach ($factures as $facture) {
        $total += $facture['total_ttc'];
    }
    return $total;
}

/**
 * Valide les données d'une facture
 * @param array $facture
 * @return array Tableau d'erreurs (vide si valide)
 */
function valider_facture($facture) {
    $erreurs = [];
    
    if (empty($facture['articles'])) {
        $erreurs[] = "Une facture doit contenir au moins un article.";
    }
    
    foreach ($facture['articles'] as $article) {
        if ($article['quantite'] <= 0) {
            $erreurs[] = "La quantité de '" . $article['nom'] . "' doit être positive.";
        }
    }
    
    return $erreurs;
}

/**
 * Formate une facture pour affichage
 * @param array $facture
 * @return string HTML formaté
 */
function formater_facture_affichage($facture) {
    $html = "<table class='facture'>\n";
    $html .= "<tr><th>Désignation</th><th>Prix unit. HT</th><th>Qté</th><th>Sous-total HT</th></tr>\n";
    
    foreach ($facture['articles'] as $article) {
        $html .= "<tr>";
        $html .= "<td>" . htmlspecialchars($article['nom']) . "</td>";
        $html .= "<td>" . number_format($article['prix_unitaire_ht'], 2, ',', ' ') . " " . DEVISE . "</td>";
        $html .= "<td>" . $article['quantite'] . "</td>";
        $html .= "<td>" . number_format($article['sous_total_ht'], 2, ',', ' ') . " " . DEVISE . "</td>";
        $html .= "</tr>\n";
    }
    
    $html .= "<tr class='total'><td colspan='3'>Total HT</td><td>" . number_format($facture['total_ht'], 2, ',', ' ') . " " . DEVISE . "</td></tr>\n";
    $html .= "<tr class='tva'><td colspan='3'>TVA (" . (TVA_RATE * 100) . "%)</td><td>" . number_format($facture['tva'], 2, ',', ' ') . " " . DEVISE . "</td></tr>\n";
    $html .= "<tr class='total-ttc'><td colspan='3'><strong>Net à payer</strong></td><td><strong>" . number_format($facture['total_ttc'], 2, ',', ' ') . " " . DEVISE . "</strong></td></tr>\n";
    $html .= "</table>\n";
    
    return $html;
}
?>
