<?php
/**
 * Module Rapports - Rapport Mensuel
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/session.php';

exiger_role([ROLE_MANAGER, ROLE_SUPER_ADMIN]);

$page_title = "Rapport Mensuel - Système de Facturation";

require_once INCLUDES_PATH . '/fonctions-factures.php';

$annee = $_GET['annee'] ?? date('Y');
$mois = $_GET['mois'] ?? date('m');

$factures = charger_factures();
$factures_mois = array_filter($factures, function($f) use ($annee, $mois) {
    return substr($f['date'], 0, 7) === $annee . '-' . str_pad($mois, 2, '0', STR_PAD_LEFT);
});

$total_mois = array_sum(array_column($factures_mois, 'total_ttc'));
?>

<?php require_once INCLUDES_PATH . '/header.php'; ?>

    <div class="rapport-container">
        <h2>Rapport Mensuel</h2>
        
        <div class="rapport-filters">
            <form method="GET">
                <div class="form-group">
                    <label for="mois">Mois :</label>
                    <select id="mois" name="mois">
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                            <option value="<?php echo $m; ?>" <?php echo $mois == $m ? 'selected' : ''; ?>>
                                <?php echo strftime('%B', mktime(0, 0, 0, $m, 1)); ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="annee">Année :</label>
                    <select id="annee" name="annee">
                        <?php for ($a = 2024; $a <= date('Y'); $a++): ?>
                            <option value="<?php echo $a; ?>" <?php echo $annee == $a ? 'selected' : ''; ?>>
                                <?php echo $a; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Afficher</button>
            </form>
        </div>
        
        <div class="rapport-summary">
            <h3>Résumé de <?php echo strftime('%B %Y', mktime(0, 0, 0, $mois, 1)); ?></h3>
            <div class="summary-cards">
                <div class="card">
                    <h4>Nombre de transactions</h4>
                    <p class="value"><?php echo count($factures_mois); ?></p>
                </div>
                <div class="card">
                    <h4>Chiffre d'affaires TTC</h4>
                    <p class="value"><?php echo number_format($total_mois, 2, ',', ' '); ?> <?php echo DEVISE; ?></p>
                </div>
                <div class="card">
                    <h4>Moyenne par transaction</h4>
                    <p class="value"><?php echo count($factures_mois) > 0 ? number_format($total_mois / count($factures_mois), 2, ',', ' ') : '0'; ?> <?php echo DEVISE; ?></p>
                </div>
            </div>
        </div>
    </div>

<?php require_once INCLUDES_PATH . '/footer.php'; ?>
