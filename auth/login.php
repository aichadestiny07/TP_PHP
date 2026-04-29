<?php
/**
 * Page de connexion
 */

require_once __DIR__ . '/../config/config.php';
require_once INCLUDES_PATH . '/fonctions-auth.php';

session_start();

$erreurs = [];
$identifiant = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = $_POST['identifiant'] ?? '';
    $motdepasse = $_POST['motdepasse'] ?? '';
    
    // Validation
    if (empty($identifiant)) {
        $erreurs[] = "L'identifiant est obligatoire.";
    }
    if (empty($motdepasse)) {
        $erreurs[] = "Le mot de passe est obligatoire.";
    }
    
    // Tentative de connexion
    if (empty($erreurs)) {
        $utilisateur = valider_connexion($identifiant, $motdepasse);
        
        if ($utilisateur) {
            // Enregistrer dans la session
            $_SESSION['utilisateur'] = [
                'identifiant' => $utilisateur['identifiant'],
                'role' => $utilisateur['role'],
                'nom_complet' => $utilisateur['nom_complet']
            ];
            $_SESSION['dernier_acces'] = time();
            
            // Redirection
            $page_redirection = $_SESSION['page_redirection'] ?? BASE_PATH . '/index.php';
            unset($_SESSION['page_redirection']);
            header('Location: ' . $page_redirection);
            exit();
        } else {
            $erreurs[] = "Identifiant ou mot de passe incorrect.";
        }
    }
}

$page_title = "Connexion - Système de Facturation";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>/assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <h1>Système de Facturation</h1>
            <h2>Connexion</h2>
            
            <?php if (!empty($erreurs)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($erreurs as $erreur): ?>
                            <li><?php echo htmlspecialchars($erreur); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="identifiant">Identifiant :</label>
                    <input type="text" id="identifiant" name="identifiant" 
                           value="<?php echo htmlspecialchars($identifiant); ?>" 
                           placeholder="prenom.nom" required>
                </div>
                
                <div class="form-group">
                    <label for="motdepasse">Mot de passe :</label>
                    <input type="password" id="motdepasse" name="motdepasse" 
                           placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Connexion</button>
            </form>
            
            <p class="login-info">
                <em>Veuillez vous connecter avec vos identifiants fournis par l'administrateur.</em>
            </p>
        </div>
    </div>
</body>
</html>
