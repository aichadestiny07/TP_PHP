<?php
/**
 * Module Produits - Lire/rechercher un produit
 * API endpoint pour les recherches de produits
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/session.php';

exiger_authentification();

require_once INCLUDES_PATH . '/fonctions-produits.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'search':
        // Rechercher un produit
        $query = $_GET['q'] ?? '';
        
        if (empty($query)) {
            echo json_encode(['success' => false, 'message' => 'Requête de recherche vide']);
            exit();
        }
        
        $produits = charger_produits();
        $resultats = [];
        
        foreach ($produits as $produit) {
            if (stripos($produit['code_barre'], $query) !== false ||
                stripos($produit['nom'], $query) !== false) {
                $resultats[] = $produit;
            }
        }
        
        echo json_encode([
            'success' => true,
            'resultats' => $resultats,
            'count' => count($resultats)
        ]);
        break;
        
    case 'get_by_barcode':
        // Récupérer par code-barres
        $code_barre = $_GET['code_barre'] ?? '';
        
        if (empty($code_barre)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Code-barres requis']);
            exit();
        }
        
        $produit = trouver_produit($code_barre);
        if ($produit) {
            echo json_encode(['success' => true, 'produit' => $produit]);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Produit non trouvé']);
        }
        break;
        
    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
}
?>
