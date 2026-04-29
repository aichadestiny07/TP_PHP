<?php
/**
 * Module Facturation - Afficher Facture
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/session.php';

exiger_authentification();

$page_title = "Consulter Factures - Système de Facturation";

require_once INCLUDES_PATH . '/fonctions-factures.php';

$factures = charger_factures();
?>

<?php require_once INCLUDES_PATH . '/header.php'; ?>

    <div class="facture-list-container">
        <h2>Factures</h2>
        
        <?php if (empty($factures)): ?>
            <div class="alert alert-error">
                Aucune facture enregistrée.
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID Facture</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Caissier</th>
                        <th>Nombre d'articles</th>
                        <th>Total HT</th>
                        <th>TVA</th>
                        <th>Net à payer</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_reverse($factures) as $facture): ?>
                        <tr>
                            <td><code><?php echo htmlspecialchars($facture['id_facture']); ?></code></td>
                            <td><?php echo htmlspecialchars($facture['date']); ?></td>
                            <td><?php echo htmlspecialchars($facture['heure']); ?></td>
                            <td><?php echo htmlspecialchars($facture['caissier']); ?></td>
                            <td><?php echo count($facture['articles']); ?></td>
                            <td><?php echo number_format($facture['total_ht'], 2, ',', ' '); ?> <?php echo DEVISE; ?></td>
                            <td><?php echo number_format($facture['tva'], 2, ',', ' '); ?> <?php echo DEVISE; ?></td>
                            <td><strong><?php echo number_format($facture['total_ttc'], 2, ',', ' '); ?> <?php echo DEVISE; ?></strong></td>
                            <td>
                                <button class="btn btn-secondary" onclick="afficherDetailsFacture(<?php echo htmlspecialchars(json_encode($facture)); ?>)">
                                    Détails
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    
    <div id="detail-modal" style="display:none;" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div id="facture-details"></div>
        </div>
    </div>
    
    <script>
    function afficherDetailsFacture(facture) {
        let html = '<h3>Facture ' + facture.id_facture + '</h3>';
        html += '<p><strong>Date/Heure:</strong> ' + facture.date + ' ' + facture.heure + '</p>';
        html += '<p><strong>Caissier:</strong> ' + facture.caissier + '</p>';
        html += '<table><thead><tr><th>Produit</th><th>Prix Unitaire</th><th>Quantité</th><th>Sous-total</th></tr></thead><tbody>';
        
        facture.articles.forEach(article => {
            html += '<tr><td>' + article.nom + '</td><td>' + article.prix_unitaire_ht + ' CDF</td><td>' + article.quantite + '</td><td>' + article.sous_total_ht + ' CDF</td></tr>';
        });
        
        html += '</tbody></table>';
        html += '<p><strong>Total HT:</strong> ' + facture.total_ht + ' CDF</p>';
        html += '<p><strong>TVA (18%):</strong> ' + facture.tva + ' CDF</p>';
        html += '<p><strong>Net à payer:</strong> ' + facture.total_ttc + ' CDF</p>';
        
        document.getElementById('facture-details').innerHTML = html;
        document.getElementById('detail-modal').style.display = 'block';
    }
    
    document.querySelector('.close').onclick = function() {
        document.getElementById('detail-modal').style.display = 'none';
    }
    </script>

<?php require_once INCLUDES_PATH . '/footer.php'; ?>
