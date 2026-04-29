<?php
/**
 * Module Admin - Ajouter un Compte
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/session.php';

exiger_role(ROLE_SUPER_ADMIN);

$page_title = "Créer un Compte - Système de Facturation";

require_once INCLUDES_PATH . '/fonctions-auth.php';

$erreurs = [];
$donnees = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $donnees = [
        'identifiant' => $_POST['identifiant'] ?? '',
        'motdepasse' => $_POST['motdepasse'] ?? '',
        'motdepasse_confirm' => $_POST['motdepasse_confirm'] ?? '',
        'nom_complet' => $_POST['nom_complet'] ?? '',
        'role' => $_POST['role'] ?? ROLE_CAISSIER
    ];
    
    // Validation
    if (empty($donnees['identifiant'])) {
        $erreurs[] = "L'identifiant est obligatoire.";
    } elseif (!valider_format_identifiant($donnees['identifiant'])) {
        $erreurs[] = "L'identifiant doit être au format: prenom.nom";
    } elseif (trouver_utilisateur($donnees['identifiant'])) {
        $erreurs[] = "Cet identifiant existe déjà.";
    }
    
    if (empty($donnees['nom_complet'])) {
        $erreurs[] = "Le nom complet est obligatoire.";
    }
    
    if (empty($donnees['motdepasse'])) {
        $erreurs[] = "Le mot de passe est obligatoire.";
    } elseif (!valider_motdepasse($donnees['motdepasse'])) {
        $erreurs[] = "Le mot de passe doit contenir au minimum 8 caractères.";
    }
    
    if ($donnees['motdepasse'] !== $donnees['motdepasse_confirm']) {
        $erreurs[] = "Les mots de passe ne correspondent pas.";
    }
    
    if (empty($erreurs)) {
        $user = creer_utilisateur(
            $donnees['identifiant'],
            $donnees['motdepasse'],
            $donnees['role'],
            $donnees['nom_complet']
        );
        
        if (ajouter_utilisateur($user)) {
            $_SESSION['succes'] = "Compte créé avec succès!";
            header('Location: ' . BASE_PATH . '/modules/admin/gestion-comptes.php');
            exit();
        } else {
            $erreurs[] = "Erreur lors de la création du compte.";
        }
    }
}
?>

<?php require_once INCLUDES_PATH . '/header.php'; ?>

    <div class="admin-form-container">
        <h2>Créer un nouveau compte utilisateur</h2>
        
        <?php if (!empty($erreurs)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?php echo htmlspecialchars($erreur); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="admin-form">
            <div class="form-group">
                <label for="identifiant">Identifiant* :</label>
                <input type="text" id="identifiant" name="identifiant" 
                       value="<?php echo htmlspecialchars($donnees['identifiant'] ?? ''); ?>" 
                       placeholder="prenom.nom" required>
                <small>Format: prenom.nom (ex: jean.dupont)</small>
            </div>
            
            <div class="form-group">
                <label for="nom_complet">Nom complet* :</label>
                <input type="text" id="nom_complet" name="nom_complet" 
                       value="<?php echo htmlspecialchars($donnees['nom_complet'] ?? ''); ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="role">Rôle* :</label>
                <select id="role" name="role" required>
                    <option value="<?php echo ROLE_CAISSIER; ?>" <?php echo ($donnees['role'] ?? ROLE_CAISSIER) === ROLE_CAISSIER ? 'selected' : ''; ?>>Caissier</option>
                    <option value="<?php echo ROLE_MANAGER; ?>" <?php echo ($donnees['role'] ?? '') === ROLE_MANAGER ? 'selected' : ''; ?>>Manager</option>
                    <option value="<?php echo ROLE_SUPER_ADMIN; ?>" <?php echo ($donnees['role'] ?? '') === ROLE_SUPER_ADMIN ? 'selected' : ''; ?>>Super Administrateur</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="motdepasse">Mot de passe* :</label>
                <input type="password" id="motdepasse" name="motdepasse" 
                       placeholder="Minimum 8 caractères" required>
                <small>Minimum 8 caractères</small>
            </div>
            
            <div class="form-group">
                <label for="motdepasse_confirm">Confirmer le mot de passe* :</label>
                <input type="password" id="motdepasse_confirm" name="motdepasse_confirm" 
                       placeholder="Confirmez le mot de passe" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Créer le compte</button>
            <a href="<?php echo BASE_PATH; ?>/modules/admin/gestion-comptes.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>

<?php require_once INCLUDES_PATH . '/footer.php'; ?>
