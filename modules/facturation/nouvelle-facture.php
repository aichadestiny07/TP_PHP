<?php
/**
 * Module de Facturation - Nouvelle Facture
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/session.php';

exiger_authentification();

$page_title = "Nouvelle Facture - Système de Facturation";

require_once INCLUDES_PATH . '/fonctions-produits.php';
require_once INCLUDES_PATH . '/fonctions-factures.php';

$utilisateur = obtenir_utilisateur_connecte();
$facture = creer_facture($utilisateur['identifiant']);
$message = '';
$erreur = '';
?>

<?php require_once INCLUDES_PATH . '/header.php'; ?>

    <div class="facture-module">
        <h2>Créer une Nouvelle Facture</h2>
        
        <div class="facture-container">
            <div class="scanner-section">
                <h3>1. Scanner les produits</h3>
                <div id="scanner-container"></div>
                <button id="start-scan" class="btn btn-primary">Démarrer Scanner</button>
                <button id="stop-scan" class="btn btn-secondary" style="display:none;">Arrêter Scanner</button>
                
                <div class="barcode-input">
                    <label for="barcode-input">Code-barres (manuel) :</label>
                    <input type="text" id="barcode-input" placeholder="Scannez ou saisissez un code-barres" autofocus>
                </div>
            </div>
            
            <div class="product-section">
                <h3>2. Articles de la facture</h3>
                <form id="product-form" method="POST">
                    <div class="form-group">
                        <label for="product-name">Produit :</label>
                        <input type="text" id="product-name" name="product_name" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="unit-price">Prix unitaire HT :</label>
                        <input type="text" id="unit-price" name="unit_price" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="quantity">Quantité :</label>
                        <input type="number" id="quantity" name="quantity" min="1" value="1">
                    </div>
                    
                    <button type="button" id="add-product" class="btn btn-success">Ajouter l'article</button>
                </form>
                
                <table id="articles-table" style="display:none;">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Prix Unitaire</th>
                            <th>Quantité</th>
                            <th>Sous-total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            
            <div class="summary-section">
                <h3>3. Récapitulatif</h3>
                <div class="summary">
                    <p><strong>Total HT :</strong> <span id="total-ht">0</span> <?php echo DEVISE; ?></p>
                    <p><strong>TVA (18%) :</strong> <span id="total-tva">0</span> <?php echo DEVISE; ?></p>
                    <p><strong>Net à payer :</strong> <span id="total-ttc">0</span> <?php echo DEVISE; ?></p>
                </div>
                
                <button id="validate-facture" class="btn btn-primary" style="width: 100%;">
                    Valider la Facture
                </button>
            </div>
        </div>
    </div>

<?php require_once INCLUDES_PATH . '/footer.php'; ?>
