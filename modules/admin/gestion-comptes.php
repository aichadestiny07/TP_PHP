<?php
/**
 * Module Admin - Gestion des Comptes
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/session.php';

exiger_role(ROLE_SUPER_ADMIN);

$page_title = "Gestion des Comptes - Système de Facturation";

require_once INCLUDES_PATH . '/fonctions-auth.php';

$utilisateurs = charger_utilisateurs();
?>

<?php require_once INCLUDES_PATH . '/header.php'; ?>

    <div class="admin-container">
        <div class="page-header">
            <h2>Gestion des Comptes Utilisateurs</h2>
            <a href="<?php echo BASE_PATH; ?>/modules/admin/ajouter-compte.php" class="btn btn-primary">
                + Créer un Compte
            </a>
        </div>
        
        <?php if (empty($utilisateurs)): ?>
            <div class="alert alert-error">
                Aucun utilisateur trouvé.
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Identifiant</th>
                        <th>Nom Complet</th>
                        <th>Rôle</th>
                        <th>Date de création</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($utilisateurs as $user): ?>
                        <tr>
                            <td><code><?php echo htmlspecialchars($user['identifiant']); ?></code></td>
                            <td><?php echo htmlspecialchars($user['nom_complet']); ?></td>
                            <td>
                                <span class="role-badge role-<?php echo strtolower(str_replace(' ', '-', $user['role'])); ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $user['role'])); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($user['date_creation']); ?></td>
                            <td>
                                <?php if ($user['actif']): ?>
                                    <span class="status-active">Actif</span>
                                <?php else: ?>
                                    <span class="status-inactive">Inactif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo BASE_PATH; ?>/modules/admin/supprimer-compte.php?id=<?php echo urlencode($user['identifiant']); ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce compte?');">
                                    Supprimer
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

<?php require_once INCLUDES_PATH . '/footer.php'; ?>
