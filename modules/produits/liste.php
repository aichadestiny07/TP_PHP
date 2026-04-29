<?php
/**
 * Module Produits - Liste des produits
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/session.php';

exiger_role([ROLE_MANAGER, ROLE_SUPER_ADMIN]);

$page_title = "Liste des Produits - Système de Facturation";

require_once INCLUDES_PATH . '/fonctions-produits.php';

$produits = charger_produits();
?>

<?php require_once INCLUDES_PATH . '/header.php'; ?>

    <div class="product-list-container">
        <div class="page-header">
            <h2>Liste des Produits</h2>
            <a href="<?php echo BASE_PATH; ?>/modules/produits/enregistrer.php" class="btn btn-primary">
                + Nouveau Produit
            </a>
        </div>
        
        <?php if (empty($produits)): ?>
            <div class="alert alert-error">
                Aucun produit enregistré pour le moment.
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Code-barres</th>
                        <th>Nom du produit</th>
                        <th>Prix Unitaire HT</th>
                        <th>Date d'expiration</th>
                        <th>Quantité en stock</th>
                        <th>Valeur du stock</th>
                        <th>Enregistré le</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produits as $produit): ?>
                        <tr>
                            <td><code><?php echo htmlspecialchars($produit['code_barre']); ?></code></td>
                            <td><?php echo htmlspecialchars($produit['nom']); ?></td>
                            <td><?php echo number_format($produit['prix_unitaire_ht'], 2, ',', ' '); ?> <?php echo DEVISE; ?></td>
                            <td><?php echo htmlspecialchars($produit['date_expiration']); ?></td>
                            <td><?php echo $produit['quantite_stock']; ?></td>
                            <td><?php echo number_format($produit['prix_unitaire_ht'] * $produit['quantite_stock'], 2, ',', ' '); ?> <?php echo DEVISE; ?></td>
                            <td><?php echo htmlspecialchars($produit['date_enregistrement']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <p class="list-summary">
                <strong>Total:</strong> <?php echo count($produits); ?> produits | 
                <strong>Quantité:</strong> <?php echo array_sum(array_column($produits, 'quantite_stock')); ?> unités | 
                <strong>Valeur:</strong> <?php echo number_format(array_sum(array_map(function($p) { return $p['prix_unitaire_ht'] * $p['quantite_stock']; }, $produits)), 0, ',', ' '); ?> <?php echo DEVISE; ?>
            </p>
        <?php endif; ?>
    </div>

<?php require_once INCLUDES_PATH . '/footer.php'; ?>
