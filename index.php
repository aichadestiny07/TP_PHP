<?php
/**
 * Page d'accueil - Tableau de bord
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/auth/session.php';

// Exiger l'authentification
exiger_authentification();

$page_title = "Accueil - Système de Facturation";

// Charger les données pour les statistiques
require_once INCLUDES_PATH . '/fonctions-produits.php';
require_once INCLUDES_PATH . '/fonctions-factures.php';

$stats_produits = calculer_stats_produits();
$utilisateur = obtenir_utilisateur_connecte();
?>

<?php require_once INCLUDES_PATH . '/header.php'; ?>

    <div class="dashboard">
        <h2>Bienvenue, <?php echo htmlspecialchars($utilisateur['nom_complet']); ?>!</h2>
        <p>Vous êtes connecté en tant que <strong><?php echo strtoupper($utilisateur['role']); ?></strong></p>
        
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Produits en stock</h3>
                <p class="stat-value"><?php echo $stats_produits['total_produits']; ?></p>
                <p class="stat-label">produits enregistrés</p>
            </div>
            
            <div class="stat-card">
                <h3>Quantité totale</h3>
                <p class="stat-value"><?php echo number_format($stats_produits['quantite_totale'], 0, ',', ' '); ?></p>
                <p class="stat-label">unités en stock</p>
            </div>
            
            <div class="stat-card">
                <h3>Valeur du stock</h3>
                <p class="stat-value"><?php echo number_format($stats_produits['valeur_totale'], 0, ',', ' '); ?></p>
                <p class="stat-label"><?php echo DEVISE; ?></p>
            </div>
            
            <div class="stat-card">
                <h3>Factures du jour</h3>
                <p class="stat-value"><?php echo count(factures_par_date(date('Y-m-d'))); ?></p>
                <p class="stat-label">transactions</p>
            </div>
        </div>
        
        <div class="quick-actions">
            <h3>Actions rapides</h3>
            <div class="action-buttons">
                <a href="<?php echo BASE_PATH; ?>/modules/facturation/nouvelle-facture.php" class="btn btn-primary">
                    Créer une Facture
                </a>
                <a href="<?php echo BASE_PATH; ?>/modules/facturation/afficher-facture.php" class="btn btn-secondary">
                    Consulter Factures
                </a>
                
                <?php if (a_role([ROLE_MANAGER, ROLE_SUPER_ADMIN])): ?>
                    <a href="<?php echo BASE_PATH; ?>/modules/produits/enregistrer.php" class="btn btn-success">
                        Enregistrer Produit
                    </a>
                    <a href="<?php echo BASE_PATH; ?>/modules/produits/liste.php" class="btn btn-secondary">
                        Liste des Produits
                    </a>
                <?php endif; ?>
                
                <?php if (a_role(ROLE_SUPER_ADMIN)): ?>
                    <a href="<?php echo BASE_PATH; ?>/modules/admin/gestion-comptes.php" class="btn btn-secondary">
                        Gestion des Comptes
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?php require_once INCLUDES_PATH . '/footer.php'; ?>
