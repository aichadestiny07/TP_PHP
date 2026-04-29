<?php
/**
 * Module Produits - Enregistrer un nouveau produit
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/session.php';

exiger_role([ROLE_MANAGER, ROLE_SUPER_ADMIN]);

$page_title = "Enregistrer un Produit - Système de Facturation";

require_once INCLUDES_PATH . '/fonctions-produits.php';

$erreurs = [];
$succes = false;

// Traiter le formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $donnees = [
        'code_barre' => $_POST['code_barre'] ?? '',
        'nom' => $_POST['nom'] ?? '',
        'prix_unitaire_ht' => $_POST['prix_unitaire_ht'] ?? '',
        'date_expiration' => $_POST['date_expiration'] ?? '',
        'quantite_stock' => $_POST['quantite_stock'] ?? ''
    ];
    
    // Vérifier si le code-barres existe déjà
    if (trouver_produit($donnees['code_barre'])) {
        $erreurs[] = "Ce code-barres existe déjà dans la base de données.";
    }
    
    // Valider
    $erreurs = array_merge($erreurs, valider_produit($donnees));
    
    if (empty($erreurs)) {
        $produit = creer_produit(
            $donnees['code_barre'],
            $donnees['nom'],
            $donnees['prix_unitaire_ht'],
            $donnees['date_expiration'],
            $donnees['quantite_stock']
        );
        
        if (ajouter_produit($produit)) {
            $succes = true;
            $_SESSION['succes'] = "Produit enregistré avec succès!";
            $donnees = array_fill_keys(array_keys($donnees), '');
        } else {
            $erreurs[] = "Erreur lors de l'enregistrement du produit.";
        }
    }
}
?>

<?php require_once INCLUDES_PATH . '/header.php'; ?>

    <div class="product-form-container">
        <h2>Enregistrer un nouveau produit</h2>
        
        <?php if (!empty($erreurs)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?php echo htmlspecialchars($erreur); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="product-form">
            <div class="form-group">
                <label for="code_barre">Code-barres* :</label>
                <input type="text" id="code_barre" name="code_barre" 
                       value="<?php echo htmlspecialchars($donnees['code_barre'] ?? ''); ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="nom">Nom du produit* :</label>
                <input type="text" id="nom" name="nom" 
                       value="<?php echo htmlspecialchars($donnees['nom'] ?? ''); ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="prix_unitaire_ht">Prix unitaire HT (<?php echo DEVISE; ?>)* :</label>
                <input type="number" id="prix_unitaire_ht" name="prix_unitaire_ht" 
                       value="<?php echo htmlspecialchars($donnees['prix_unitaire_ht'] ?? ''); ?>" 
                       step="0.01" min="0" required>
            </div>
            
            <div class="form-group">
                <label for="date_expiration">Date d'expiration (YYYY-MM-DD)* :</label>
                <input type="date" id="date_expiration" name="date_expiration" 
                       value="<?php echo htmlspecialchars($donnees['date_expiration'] ?? ''); ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="quantite_stock">Quantité initiale en stock* :</label>
                <input type="number" id="quantite_stock" name="quantite_stock" 
                       value="<?php echo htmlspecialchars($donnees['quantite_stock'] ?? ''); ?>" 
                       min="0" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Enregistrer le produit</button>
            <a href="<?php echo BASE_PATH; ?>/modules/produits/liste.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>

<?php require_once INCLUDES_PATH . '/footer.php'; ?>
