<?php
/**
 * Modules de facturation - Calcul et traitement
 * Fichier pour les calculs côté serveur (API endpoints)
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/session.php';

require_once INCLUDES_PATH . '/fonctions-produits.php';
require_once INCLUDES_PATH . '/fonctions-factures.php';

header('Content-Type: application/json');

// Vérifier authentification
if (!est_connecte()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'get_product':
        // Récupérer les informations d'un produit par code-barres
        $code_barre = $_POST['code_barre'] ?? '';
        
        if (empty($code_barre)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Code-barres requis']);
            exit();
        }
        
        $produit = trouver_produit($code_barre);
        if ($produit) {
            echo json_encode([
                'success' => true,
                'produit' => $produit
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Produit non trouvé. Veuillez l\'enregistrer d\'abord.'
            ]);
        }
        break;
        
    case 'validate_facture':
        // Valider et enregistrer une facture
        $facture_data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($facture_data['articles'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Facture vide']);
            exit();
        }
        
        // Vérifier la disponibilité des produits
        foreach ($facture_data['articles'] as $article) {
            $produit = trouver_produit($article['code_barre']);
            if (!$produit) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Produit ' . $article['code_barre'] . ' non trouvé']);
                exit();
            }
            if ($produit['quantite_stock'] < $article['quantite']) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Stock insuffisant pour ' . $article['nom']]);
                exit();
            }
        }
        
        // Créer la facture
        $utilisateur = obtenir_utilisateur_connecte();
        $facture = creer_facture($utilisateur['identifiant'], $facture_data['articles']);
        
        // Décrémente le stock
        foreach ($facture_data['articles'] as $article) {
            decrementer_stock($article['code_barre'], $article['quantite']);
        }
        
        // Enregistrer la facture
        if (enregistrer_facture($facture)) {
            echo json_encode([
                'success' => true,
                'message' => 'Facture enregistrée avec succès',
                'facture' => $facture
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement']);
        }
        break;
        
    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
}
?>
