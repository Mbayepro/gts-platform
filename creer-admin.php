<?php
/**
 * Script pour créer le compte admin test
 * À exécuter une seule fois après la création de la base de données
 * 
 * Usage: Ouvrir http://localhost/gts/creer-admin.php dans le navigateur
 */

require_once 'includes/database.php';

$message = '';
$erreur = '';

try {
    $pdo = getDB();
    
    // Vérifier si l'admin existe déjà
    $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ? AND role = 'admin'");
    $stmt->execute(['admin@gts.sn']);
    $admin_existe = $stmt->fetch();
    
    if ($admin_existe) {
        $message = "Le compte admin existe déjà !";
    } else {
        // Créer le compte admin
        $nom = 'Admin';
        $prenom = 'GTS';
        $email = 'admin@gts.sn';
        $mot_de_passe = password_hash('Admin123!', PASSWORD_DEFAULT);
        $role = 'admin';
        
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role, statut) VALUES (?, ?, ?, ?, ?, 'actif')");
        $stmt->execute([$nom, $prenom, $email, $mot_de_passe, $role]);
        
        $message = "Compte admin créé avec succès !<br><br>";
        $message .= "<strong>Email:</strong> admin@gts.sn<br>";
        $message .= "<strong>Mot de passe:</strong> Admin123!<br><br>";
        $message .= "<a href='connexion.php' class='btn btn-primary'>Se connecter</a>";
    }
} catch (Exception $e) {
    $erreur = "Erreur: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création Compte Admin - GTS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-5 text-center">
                        <i class="bi bi-person-check-fill text-primary" style="font-size: 4rem;"></i>
                        <h2 class="mt-3 mb-4">Création Compte Admin</h2>
                        
                        <?php if ($message): ?>
                            <div class="alert alert-success">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($erreur): ?>
                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($erreur); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-4">
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="bi bi-house"></i> Retour à l'accueil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

