<?php
/**
 * En-tête HTML
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : "Système de Facturation"; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>/assets/css/modules.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="header-top">
                <h1>Système de Facturation</h1>
                <div class="user-info">
                    <?php if (est_connecte()): ?>
                        <span>Connecté en tant que : <strong><?php echo htmlspecialchars(obtenir_utilisateur_connecte()['nom_complet']); ?></strong></span>
                        <span class="role">[<?php echo strtoupper(obtenir_role_utilisateur()); ?>]</span>
                        <a href="<?php echo BASE_PATH; ?>/auth/logout.php" class="logout-btn">Déconnexion</a>
                    <?php endif; ?>
                </div>
            </div>
            <nav class="navbar">
                <?php if (est_connecte()): ?>
                    <ul>
                        <li><a href="<?php echo BASE_PATH; ?>/index.php">Accueil</a></li>
                        <li><a href="<?php echo BASE_PATH; ?>/modules/facturation/nouvelle-facture.php">Nouvelle Facture</a></li>
                        <li><a href="<?php echo BASE_PATH; ?>/modules/facturation/afficher-facture.php">Consulter Factures</a></li>
                        
                        <?php if (a_role([ROLE_MANAGER, ROLE_SUPER_ADMIN])): ?>
                            <li><a href="<?php echo BASE_PATH; ?>/modules/produits/enregistrer.php">Enregistrer Produit</a></li>
                            <li><a href="<?php echo BASE_PATH; ?>/modules/produits/liste.php">Liste Produits</a></li>
                            <li><a href="<?php echo BASE_PATH; ?>/rapports/rapport-journalier.php">Rapports</a></li>
                        <?php endif; ?>
                        
                        <?php if (a_role(ROLE_SUPER_ADMIN)): ?>
                            <li><a href="<?php echo BASE_PATH; ?>/modules/admin/gestion-comptes.php">Gestion Comptes</a></li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>
            </nav>
        </header>
        
        <main>
            <?php
            // Afficher les messages d'erreur ou de succès
            if (isset($_SESSION['erreur'])):
            ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($_SESSION['erreur']); ?>
                </div>
                <?php unset($_SESSION['erreur']); ?>
            <?php endif; ?>
            
            <?php
            if (isset($_SESSION['succes'])):
            ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_SESSION['succes']); ?>
                </div>
                <?php unset($_SESSION['succes']); ?>
            <?php endif; ?>
