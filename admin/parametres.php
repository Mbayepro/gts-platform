<?php
require_once '../config.php';
require_once '../includes/database.php';
require_once 'includes/header.php';

$page_title = 'Paramètres - GTS';
$message = '';
$erreur = '';

$pdo = getDB();

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'modifier_profil') {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        
        if (empty($nom) || empty($prenom) || empty($email)) {
            $erreur = 'Veuillez remplir tous les champs obligatoires';
        } else {
            // Vérifier si l'email existe déjà
            $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ? AND id != ?");
            $stmt->execute([$email, $_SESSION['utilisateur_id']]);
            if ($stmt->fetch()) {
                $erreur = 'Cet email est déjà utilisé';
            } else {
                $stmt = $pdo->prepare("UPDATE utilisateurs SET nom = ?, prenom = ?, email = ?, telephone = ? WHERE id = ?");
                if ($stmt->execute([$nom, $prenom, $email, $telephone, $_SESSION['utilisateur_id']])) {
                    $_SESSION['utilisateur_nom'] = $prenom . ' ' . $nom;
                    $_SESSION['utilisateur_email'] = $email;
                    $message = 'Profil modifié avec succès !';
                } else {
                    $erreur = 'Erreur lors de la modification';
                }
            }
        }
    }
    
    if ($action === 'changer_mot_de_passe') {
        $ancien_mot_de_passe = $_POST['ancien_mot_de_passe'] ?? '';
        $nouveau_mot_de_passe = $_POST['nouveau_mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';
        
        // Vérifier l'ancien mot de passe
        $stmt = $pdo->prepare("SELECT mot_de_passe FROM utilisateurs WHERE id = ?");
        $stmt->execute([$_SESSION['utilisateur_id']]);
        $user = $stmt->fetch();
        
        if (!password_verify($ancien_mot_de_passe, $user['mot_de_passe'])) {
            $erreur = 'Ancien mot de passe incorrect';
        } elseif ($nouveau_mot_de_passe !== $confirmation) {
            $erreur = 'Les nouveaux mots de passe ne correspondent pas';
        } elseif (strlen($nouveau_mot_de_passe) < 6) {
            $erreur = 'Le mot de passe doit contenir au moins 6 caractères';
        } else {
            $hash = password_hash($nouveau_mot_de_passe, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?");
            if ($stmt->execute([$hash, $_SESSION['utilisateur_id']])) {
                $message = 'Mot de passe modifié avec succès !';
            } else {
                $erreur = 'Erreur lors de la modification';
            }
        }
    }
}

// Récupérer les informations de l'admin
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$_SESSION['utilisateur_id']]);
$admin = $stmt->fetch();
?>

<?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($erreur): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($erreur); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <!-- Profil -->
    <div class="col-lg-6">
        <div class="card-admin">
            <h5 class="mb-4"><i class="bi bi-person me-2"></i>Mon Profil</h5>
            <form method="POST">
                <input type="hidden" name="action" value="modifier_profil">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nom <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nom" required
                               value="<?php echo htmlspecialchars($admin['nom']); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Prénom <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="prenom" required
                               value="<?php echo htmlspecialchars($admin['prenom']); ?>">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" name="email" required
                           value="<?php echo htmlspecialchars($admin['email']); ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Téléphone</label>
                    <input type="tel" class="form-control" name="telephone"
                           value="<?php echo htmlspecialchars($admin['telephone'] ?? ''); ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Rôle</label>
                    <input type="text" class="form-control" value="<?php echo ucfirst($admin['role']); ?>" disabled>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Date d'inscription</label>
                    <input type="text" class="form-control" value="<?php echo date('d/m/Y H:i', strtotime($admin['date_inscription'])); ?>" disabled>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Enregistrer les modifications
                </button>
            </form>
        </div>
    </div>
    
    <!-- Mot de passe -->
    <div class="col-lg-6">
        <div class="card-admin">
            <h5 class="mb-4"><i class="bi bi-key me-2"></i>Changer le Mot de Passe</h5>
            <form method="POST">
                <input type="hidden" name="action" value="changer_mot_de_passe">
                
                <div class="mb-3">
                    <label class="form-label">Ancien mot de passe <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" name="ancien_mot_de_passe" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Nouveau mot de passe <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" name="nouveau_mot_de_passe" required minlength="6">
                    <small class="text-muted">Minimum 6 caractères</small>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Confirmation <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" name="confirmation" required minlength="6">
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Modifier le mot de passe
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Informations système -->
<div class="card-admin mt-4">
    <h5 class="mb-4"><i class="bi bi-info-circle me-2"></i>Informations Système</h5>
    <div class="row">
        <div class="col-md-6">
            <table class="table table-sm">
                <tr>
                    <td><strong>Version PHP:</strong></td>
                    <td><?php echo phpversion(); ?></td>
                </tr>
                <tr>
                    <td><strong>Serveur:</strong></td>
                    <td><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'N/A'; ?></td>
                </tr>
                <tr>
                    <td><strong>Base de données:</strong></td>
                    <td>MySQL</td>
                </tr>
            </table>
        </div>
        <div class="col-md-6">
            <table class="table table-sm">
                <tr>
                    <td><strong>Nom du site:</strong></td>
                    <td><?php echo SITE_NOM; ?></td>
                </tr>
                <tr>
                    <td><strong>URL:</strong></td>
                    <td><?php echo SITE_URL; ?></td>
                </tr>
                <tr>
                    <td><strong>Dernière connexion:</strong></td>
                    <td><?php echo $admin['derniere_connexion'] ? date('d/m/Y H:i', strtotime($admin['derniere_connexion'])) : 'Jamais'; ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

