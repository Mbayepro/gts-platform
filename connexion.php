<?php
require_once 'config.php';
require_once 'includes/database.php';

// Redirection si déjà connecté
if (isset($_SESSION['utilisateur_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: dashboard.php');
    }
    exit;
}

$page_title = 'Connexion - ' . SITE_NOM;
$page_description = 'Connectez-vous à votre compte GTS';
$erreur = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $mot_de_passe = isset($_POST['mot_de_passe']) ? $_POST['mot_de_passe'] : '';
    
    if (empty($email) || empty($mot_de_passe)) {
        $erreur = 'Veuillez remplir tous les champs';
    } else {
        // Vérification de l'utilisateur en base de données
        $utilisateur = getUtilisateurByEmail($email);
        
        if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
            // Vérifier si le compte est actif
            if ($utilisateur['statut'] !== 'actif') {
                $erreur = 'Votre compte a été désactivé. Veuillez contacter l\'administrateur.';
            } else {
                // Connexion réussie
                $_SESSION['utilisateur_id'] = $utilisateur['id'];
                $_SESSION['utilisateur_nom'] = $utilisateur['prenom'] . ' ' . $utilisateur['nom'];
                $_SESSION['utilisateur_email'] = $utilisateur['email'];
                $_SESSION['role'] = $utilisateur['role'];
                
                // Mettre à jour la dernière connexion
                $pdo = getDB();
                $stmt = $pdo->prepare("UPDATE utilisateurs SET derniere_connexion = NOW() WHERE id = ?");
                $stmt->execute([$utilisateur['id']]);
                
                // Redirection selon le rôle
                $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '';
                
                if ($utilisateur['role'] === 'admin') {
                    header('Location: admin/dashboard.php');
                } else {
                    header('Location: ' . ($redirect ? $redirect : 'dashboard.php'));
                }
                exit;
            }
        } else {
            $erreur = 'Email ou mot de passe incorrect';
        }
    }
}

include 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-box-arrow-in-right" style="font-size: 3rem; color: var(--couleur-principale);"></i>
                            <h2 class="mt-3 mb-2">Connexion</h2>
                            <p class="text-muted">Accédez à votre compte GTS</p>
                        </div>
                        
                        <?php if ($erreur): ?>
                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($erreur); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" 
                                           class="form-control" 
                                           id="email" 
                                           name="email" 
                                           required 
                                           placeholder="votre@email.com"
                                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="mot_de_passe" class="form-label">Mot de passe</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" 
                                           class="form-control" 
                                           id="mot_de_passe" 
                                           name="mot_de_passe" 
                                           required 
                                           placeholder="••••••••">
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="se_souvenir">
                                    <label class="form-check-label" for="se_souvenir">
                                        Se souvenir de moi
                                    </label>
                                </div>
                                <a href="mot_de_passe_oublie.php" class="text-decoration-none">
                                    Mot de passe oublié ?
                                </a>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 btn-lg mb-3">
                                <i class="bi bi-box-arrow-in-right"></i> Se Connecter
                            </button>
                        </form>
                        
                        <hr>
                        
                        <div class="text-center">
                            <p class="mb-0 text-muted">
                                Pas encore de compte ? 
                                <a href="inscription.php" class="text-decoration-none fw-bold">
                                    Inscrivez-vous ici
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
