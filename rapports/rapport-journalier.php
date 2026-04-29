<?php
/**
 * Module Rapports - Rapport Journalier
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/session.php';

exiger_role([ROLE_MANAGER, ROLE_SUPER_ADMIN]);

$page_title = "Rapport Journalier - Système de Facturation";

require_once INCLUDES_PATH . '/fonctions-factures.php';
require_once INCLUDES_PATH . '/fonctions-produits.php';

$date = $_GET['date'] ?? date('Y-m-d');
$factures_jour = factures_par_date($date);
$total_jour = total_ventes_jour($date);
?>

<?php require_once INCLUDES_PATH . '/header.php'; ?>

    <div class="rapport-container">
        <h2>Rapport Journalier</h2>
        
        <div class="rapport-filters">
            <form method="GET">
                <div class="form-group">
                    <label for="date">Sélectionner une date :</label>
                    <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($date); ?>">
                </div>
                <button type="submit" class="btn btn-primary">Afficher</button>
            </form>
        </div>
        
        <div class="rapport-summary">
            <h3>Résumé du <?php echo htmlspecialchars($date); ?></h3>
            <div class="summary-cards">
                <div class="card">
                    <h4>Nombre de transactions</h4>
                    <p class="value"><?php echo count($factures_jour); ?></p>
                </div>
                <div class="card">
                    <h4>Total HT du jour</h4>
                    <p class="value"><?php echo number_format(array_sum(array_column($factures_jour, 'total_ht')), 2, ',', ' '); ?> <?php echo DEVISE; ?></p>
                </div>
                <div class="card">
                    <h4>TVA collectée</h4>
                    <p class="value"><?php echo number_format(array_sum(array_column($factures_jour, 'tva')), 2, ',', ' '); ?> <?php echo DEVISE; ?></p>
                </div>
                <div class="card">
                    <h4>Total TTC</h4>
                    <p class="value"><?php echo number_format($total_jour, 2, ',', ' '); ?> <?php echo DEVISE; ?></p>
                </div>
            </div>
        </div>
        
        <?php if (empty($factures_jour)): ?>
            <div class="alert alert-error">
                Aucune facture pour cette date.
            </div>
        <?php else: ?>
            <div class="rapport-details">
                <h3>Détails des transactions</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID Facture</th>
                            <th>Heure</th>
                            <th>Caissier</th>
                            <th>Articles</th>
                            <th>Total HT</th>
                            <th>TVA</th>
                            <th>TTC</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($factures_jour as $facture): ?>
                            <tr>
                                <td><code><?php echo htmlspecialchars($facture['id_facture']); ?></code></td>
                                <td><?php echo htmlspecialchars($facture['heure']); ?></td>
                                <td><?php echo htmlspecialchars($facture['caissier']); ?></td>
                                <td><?php echo count($facture['articles']); ?></td>
                                <td><?php echo number_format($facture['total_ht'], 2, ',', ' '); ?> <?php echo DEVISE; ?></td>
                                <td><?php echo number_format($facture['tva'], 2, ',', ' '); ?> <?php echo DEVISE; ?></td>
                                <td><?php echo number_format($facture['total_ttc'], 2, ',', ' '); ?> <?php echo DEVISE; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

<?php require_once INCLUDES_PATH . '/footer.php'; ?>
